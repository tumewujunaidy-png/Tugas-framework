<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\MateriPerkuliahan;
use Illuminate\Http\Request;

class MateriPerkuliahanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $mataKuliahIds = $user->mataKuliahsDiikuti()
            ->pluck('mata_kuliahs.id');

        $materi = MateriPerkuliahan::with('mataKuliah')
            ->whereIn('mata_kuliah_id', $mataKuliahIds)
            ->latest()
            ->get();

        return view('mahasiswa.materi.index', compact('materi'));
    }
}
