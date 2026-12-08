<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan semua pengguna
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nomor_induk', 'like', "%{$search}%");
            });
        }

        if (in_array($request->role, ['dosen', 'mahasiswa'])) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('created_at', 'desc')
                       ->paginate(10)
                       ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        return view('admin.users.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nomor_induk' => ['nullable', 'string', 'max:50', 'unique:users,nomor_induk'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['dosen', 'mahasiswa'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create($validated);

            $user->syncRoles([$validated['role']]);
        });

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(User $pengguna)
    {
        abort_if($pengguna->role === 'admin', 403);

        return view('admin.users.edit', compact('pengguna'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $pengguna)
    {
        abort_if($pengguna->role === 'admin', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nomor_induk' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'nomor_induk')->ignore($pengguna->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],
            'role' => ['required', Rule::in(['dosen', 'mahasiswa'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated, $pengguna) {
            if (!empty($validated['password'])) {
                $pengguna->password = $validated['password'];
            }

            $pengguna->fill([
                'name' => $validated['name'],
                'nomor_induk' => $validated['nomor_induk'] ?? null,
                'email' => $validated['email'],
                'role' => $validated['role'],
            ]);

            $pengguna->save();

            $pengguna->syncRoles([$validated['role']]);
        });

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function destroy(User $pengguna)
    {
        if ($pengguna->role === 'admin') {
            return back()->with('error', 'Akun Admin tidak boleh dihapus.');
        }

        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menghapus akun sendiri.');
        }

        DB::transaction(function () use ($pengguna) {
            $pengguna->syncRoles([]);
            $pengguna->delete();
        });

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
