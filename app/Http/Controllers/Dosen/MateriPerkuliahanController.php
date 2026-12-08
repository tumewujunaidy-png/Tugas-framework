<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\MateriPerkuliahan;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MateriPerkuliahanController extends Controller
{
    // Menampilkan daftar materi
    public function index()
    {
        $materi = MateriPerkuliahan::with('mataKuliah', 'dosen')
            ->where('dosen_id', Auth::id())
            ->latest()
            ->get();

        return view('dosen.materi.index', compact('materi'));
    }

    // Menampilkan form tambah materi
    public function create()
    {
        $mataKuliahs = MataKuliah::where('dosen_id', Auth::id())
            ->orderBy('nama_mk')
            ->get();

        return view('dosen.materi.create', compact('mataKuliahs'));
    }

    // Menyimpan materi
    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        $mataKuliah = MataKuliah::where('id', $request->mata_kuliah_id)
            ->where('dosen_id', Auth::id())
            ->firstOrFail();

        $path = $request->file('file_materi')
            ->store('materi-perkuliahan', 'public');

        MateriPerkuliahan::create([
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_materi' => $path,
        ]);

        return redirect()
            ->route('dosen.materi.index')
            ->with('success', 'Materi perkuliahan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $materi = MateriPerkuliahan::where('dosen_id', Auth::id())
            ->findOrFail($id);

        $mataKuliahs = MataKuliah::where('dosen_id', Auth::id())
            ->orderBy('nama_mk')
            ->get();

        return view('dosen.materi.edit', compact('materi', 'mataKuliahs'));
    }

    // Memperbarui materi
    public function update(Request $request, $id)
    {
        $materi = MateriPerkuliahan::where('dosen_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        $mataKuliah = MataKuliah::where('id', $request->mata_kuliah_id)
            ->where('dosen_id', Auth::id())
            ->firstOrFail();

        $data = [
            'mata_kuliah_id' => $mataKuliah->id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('file_materi')) {
            if ($materi->file_materi) {
                Storage::disk('public')->delete($materi->file_materi);
            }

            $data['file_materi'] = $request->file('file_materi')
                ->store('materi-perkuliahan', 'public');
        }

        $materi->update($data);

        return redirect()
            ->route('dosen.materi.index')
            ->with('success', 'Materi perkuliahan berhasil diperbarui.');
    }

    // Menghapus materi
    public function destroy($id)
    {
        $materi = MateriPerkuliahan::where('dosen_id', Auth::id())
            ->findOrFail($id);

        Storage::disk('public')->delete($materi->file_materi);

        $materi->delete();

        return redirect()
            ->route('dosen.materi.index')
            ->with('success', 'Materi perkuliahan berhasil dihapus.');
    }
}
