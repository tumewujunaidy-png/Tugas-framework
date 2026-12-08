<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menampilkan Daftar Tugas Dosen
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $dosen = $request->user();

        $tugas = $dosen->tugasDibuat()
            ->with('mataKuliah')
            ->latest()
            ->get();

        return view('dosen.tugas.index', compact('tugas'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Tugas
    |--------------------------------------------------------------------------
    */
    public function create(Request $request)
    {
        $mataKuliahs = $request->user()
            ->mataKuliahs()
            ->orderBy('nama_mk')
            ->get();

        return view('dosen.tugas.create', compact('mataKuliahs'));
    }

    /*
    |--------------------------------------------------------------------------
    | Menyimpan Tugas Baru
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => [
                'required',
                'integer',
                'exists:mata_kuliahs,id'
            ],
            'judul' => [
                'required',
                'string',
                'max:255'
            ],
            'deskripsi' => [
                'nullable',
                'string'
            ],
            'file_tugas' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,zip',
                'max:10240'
            ],
            'deadline' => [
                'required',
                'date'
            ],
        ]);

        $dosen = $request->user();

        $dosen->mataKuliahs()
            ->findOrFail($validated['mata_kuliah_id']);

        if ($request->hasFile('file_tugas')) {
            $validated['file_tugas'] = $request->file('file_tugas')
                ->store('file-tugas', 'public');
        }

        $validated['dosen_id'] = $dosen->id;

        Tugas::create($validated);

        return redirect()
            ->route('dosen.tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Tugas
    |--------------------------------------------------------------------------
    */
    public function show(Request $request, Tugas $tugas)
    {
        $tugas = $request->user()
            ->tugasDibuat()
            ->with([
                'mataKuliah',
                'pengumpulanTugas.mahasiswa'
            ])
            ->findOrFail($tugas->id);

        return view('dosen.tugas.show', compact('tugas'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit Tugas
    |--------------------------------------------------------------------------
    */
    public function edit(Request $request, Tugas $tugas)
    {
        $tugas = $request->user()
            ->tugasDibuat()
            ->with('mataKuliah')
            ->findOrFail($tugas->id);

        $mataKuliahs = $request->user()
            ->mataKuliahs()
            ->orderBy('nama_mk')
            ->get();

        return view('dosen.tugas.edit', compact(
            'tugas',
            'mataKuliahs'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Memperbarui Tugas
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Tugas $tugas)
    {
        $tugas = $request->user()
            ->tugasDibuat()
            ->findOrFail($tugas->id);

        $validated = $request->validate([
            'mata_kuliah_id' => [
                'required',
                'integer',
                'exists:mata_kuliahs,id'
            ],
            'judul' => [
                'required',
                'string',
                'max:255'
            ],
            'deskripsi' => [
                'nullable',
                'string'
            ],
            'file_tugas' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,zip',
                'max:10240'
            ],
            'deadline' => [
                'required',
                'date'
            ],
        ]);

        $request->user()
            ->mataKuliahs()
            ->findOrFail($validated['mata_kuliah_id']);

        if ($request->hasFile('file_tugas')) {
            if ($tugas->file_tugas) {
                Storage::disk('public')
                    ->delete($tugas->file_tugas);
            }

            $validated['file_tugas'] = $request->file('file_tugas')
                ->store('file-tugas', 'public');
        }

        $tugas->update($validated);

        return redirect()
            ->route('dosen.tugas.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | Menghapus Tugas
    |--------------------------------------------------------------------------
    */
    public function destroy(Request $request, $id)
    {
        // Cari tugas berdasarkan ID dan pastikan milik dosen login
        $tugas = $request->user()
            ->tugasDibuat()
            ->where('id', $id)
            ->firstOrFail();

        // Hapus file tugas jika tersedia
        if ($tugas->file_tugas) {
            Storage::disk('public')
                ->delete($tugas->file_tugas);
        }

        // Hapus data tugas
        $tugas->delete();

        return redirect()
            ->route('dosen.tugas.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
