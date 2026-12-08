<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MateriPerkuliahan;
use App\Models\Tugas;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Dashboard Administrator
        if ($user->role === 'admin') {
            return view('admin.dashboard');
        }

        // Dashboard Dosen
        if ($user->role === 'dosen') {

            $jumlahMataKuliah = $user->mataKuliahs()->count();

            $jumlahMateri = MateriPerkuliahan::where(
                'dosen_id',
                $user->id
            )->count();

            $jumlahTugas = $user->tugasDibuat()->count();

            return view('dosen.dashboard', compact(
                'jumlahMataKuliah',
                'jumlahMateri',
                'jumlahTugas'
            ));
        }

        // Dashboard Mahasiswa
        if ($user->role === 'mahasiswa') {

            // Mata kuliah yang diikuti mahasiswa
            $mataKuliahIds = $user->mataKuliahsDiikuti()
                ->pluck('mata_kuliahs.id');

            $jumlahMataKuliah = $mataKuliahIds->count();

            // Materi dari mata kuliah yang diikuti
            $jumlahMateri = MateriPerkuliahan::whereIn(
                'mata_kuliah_id',
                $mataKuliahIds
            )->count();

            // Mengambil tugas beserta pengumpulan milik mahasiswa
            $tugas = Tugas::with([
                'mataKuliah',
                'pengumpulanTugas' => function ($query) use ($user) {
                    $query->where('mahasiswa_id', $user->id);
                }
            ])
            ->whereIn('mata_kuliah_id', $mataKuliahIds)
            ->orderBy('deadline')
            ->get();

            // Total tugas
            $jumlahTugas = $tugas->count();

            return view('mahasiswa.dashboard', compact(
                'jumlahMataKuliah',
                'jumlahMateri',
                'jumlahTugas',
                'tugas'
            ));
        }

        abort(403, 'Role pengguna tidak dikenali.');
    }
}
