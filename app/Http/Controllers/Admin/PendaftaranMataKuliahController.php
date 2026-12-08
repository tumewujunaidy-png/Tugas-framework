<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class PendaftaranMataKuliahController extends Controller
{
    // Menampilkan daftar pendaftaran mahasiswa
    public function index()
    {
        $mataKuliahs = MataKuliah::with([
            'dosen',
            'mahasiswas'
        ])->orderBy('nama_mk')->get();

        return view(
            'admin.pendaftaran-mata-kuliah.index',
            compact('mataKuliahs')
        );
    }

    // Menampilkan form pendaftaran
    public function create()
    {
        $mahasiswas = User::where('role', 'mahasiswa')
            ->orderBy('name')
            ->get();

        $mataKuliahs = MataKuliah::with('dosen')
            ->orderBy('nama_mk')
            ->get();

        return view(
            'admin.pendaftaran-mata-kuliah.create',
            compact('mahasiswas', 'mataKuliahs')
        );
    }

    // Menyimpan pendaftaran mahasiswa
    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
        ]);

        $mahasiswa = User::where('id', $request->mahasiswa_id)
            ->where('role', 'mahasiswa')
            ->firstOrFail();

        $mataKuliah = MataKuliah::findOrFail(
            $request->mata_kuliah_id
        );

        // Periksa apakah mahasiswa sudah terdaftar
        $sudahTerdaftar = $mahasiswa->mataKuliahsDiikuti()
            ->where('mata_kuliahs.id', $mataKuliah->id)
            ->exists();

        if ($sudahTerdaftar) {
            return back()
                ->withInput()
                ->with('error', 'Mahasiswa sudah terdaftar pada mata kuliah ini.');
        }

        // Simpan pendaftaran
        $mahasiswa->mataKuliahsDiikuti()->attach($mataKuliah->id);

        return redirect()
            ->route('admin.pendaftaran-mata-kuliah.index')
            ->with('success', 'Mahasiswa berhasil didaftarkan ke mata kuliah.');
    }

    // Menghapus pendaftaran mahasiswa
    public function destroy($mataKuliahId, $mahasiswaId)
    {
        $mataKuliah = MataKuliah::findOrFail($mataKuliahId);

        $mahasiswa = User::where('role', 'mahasiswa')
            ->findOrFail($mahasiswaId);

        // Periksa apakah pendaftaran tersedia
        $sudahTerdaftar = $mahasiswa->mataKuliahsDiikuti()
            ->where('mata_kuliahs.id', $mataKuliah->id)
            ->exists();

        if (!$sudahTerdaftar) {
            return redirect()
                ->route('admin.pendaftaran-mata-kuliah.index')
                ->with('error', 'Pendaftaran mahasiswa tidak ditemukan.');
        }

        // Hapus pendaftaran
        $mahasiswa->mataKuliahsDiikuti()
            ->detach($mataKuliah->id);

        return redirect()
            ->route('admin.pendaftaran-mata-kuliah.index')
            ->with('success', 'Pendaftaran mahasiswa berhasil dihapus.');
    }
}
