<?php
namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    // Menampilkan daftar mata kuliah
    public function index()
    {
        $user = auth()->user();

        $query = MataKuliah::with('dosen');

        // Admin dapat melihat semua mata kuliah
        if ($user->role === 'admin') {
            // Tidak perlu filter
        }

        // Dosen hanya melihat mata kuliah miliknya
        elseif ($user->role === 'dosen') {
            $query->where('dosen_id', $user->id);
        }

        // Mahasiswa hanya melihat mata kuliah yang diikuti
        elseif ($user->role === 'mahasiswa') {
            $query->whereHas('mahasiswas', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            });
        }

        // Role lainnya ditolak
        else {
            abort(403, 'Anda tidak memiliki akses ke halaman mata kuliah.');
        }

        $mataKuliahs = $query->latest()->paginate(10);

        return view('mata-kuliah.index', compact('mataKuliahs'));
    }

    // Menampilkan form tambah mata kuliah
    public function create()
    {
        $this->cekHakKelola();

        $dosens = User::where('role', 'dosen')
            ->orderBy('name')
            ->get();

        return view('mata-kuliah.create', compact('dosens'));
    }

    // Menyimpan mata kuliah baru
    public function store(Request $request)
    {
        $this->cekHakKelola();

        $data = $request->validate([
            'kode_mk' => 'required|string|max:30|unique:mata_kuliahs,kode_mk',
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:14',
            'dosen_id' => 'nullable|exists:users,id',
            'deskripsi' => 'nullable|string',
        ]);

        if (auth()->user()->role === 'dosen') {
            $data['dosen_id'] = auth()->id();
        } else {
            $this->validasiDosen($data['dosen_id'] ?? null);
        }

        MataKuliah::create($data);

        return redirect()
            ->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(MataKuliah $mataKuliah)
    {
        $this->cekHakKelola();
        $this->cekKepemilikan($mataKuliah);

        $dosens = User::where('role', 'dosen')
            ->orderBy('name')
            ->get();

        return view('mata-kuliah.edit', compact('mataKuliah', 'dosens'));
    }

    // Memperbarui mata kuliah
    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $this->cekHakKelola();
        $this->cekKepemilikan($mataKuliah);

        $data = $request->validate([
            'kode_mk' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mata_kuliahs', 'kode_mk')
                    ->ignore($mataKuliah->id),
            ],
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:14',
            'dosen_id' => 'nullable|exists:users,id',
            'deskripsi' => 'nullable|string',
        ]);

        if (auth()->user()->role === 'dosen') {
            $data['dosen_id'] = auth()->id();
        } else {
            $this->validasiDosen($data['dosen_id'] ?? null);
        }

        $mataKuliah->update($data);

        return redirect()
            ->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    // Menghapus mata kuliah
    public function destroy(MataKuliah $mataKuliah)
    {
        $this->cekHakKelola();
        $this->cekKepemilikan($mataKuliah);

        $mataKuliah->delete();

        return redirect()
            ->route('mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }

    // Memeriksa hak pengelolaan
    private function cekHakKelola(): void
    {
        if (!in_array(auth()->user()->role, ['admin', 'dosen'])) {
            abort(403, 'Anda tidak memiliki hak untuk mengelola mata kuliah.');
        }
    }

    // Dosen hanya boleh mengelola mata kuliah miliknya
    private function cekKepemilikan(MataKuliah $mataKuliah): void
    {
        $user = auth()->user();

        if (
            $user->role === 'dosen' &&
            $mataKuliah->dosen_id != $user->id
        ) {
            abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
        }
    }

    // Memastikan dosen pengampu benar-benar akun dosen
    private function validasiDosen(?int $dosenId): void
    {
        if ($dosenId === null) {
            return;
        }

        $valid = User::where('id', $dosenId)
            ->where('role', 'dosen')
            ->exists();

        if (!$valid) {
            abort(422, 'Pengampu harus menggunakan akun Dosen.');
        }
    }
}