<?php
namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenilaianTugasController extends Controller
{
    // Menampilkan pengumpulan mahasiswa.
    public function index(Request $request, Tugas $tugas)
    {
        $tugas = $request->user()
            ->tugasDibuat()
            ->with('mataKuliah')
            ->findOrFail($tugas->id);

        $pengumpulan = PengumpulanTugas::with([
            'mahasiswa',
            'tugas'
        ])
            ->where('tugas_id', $tugas->id)
            ->orderByDesc('dikumpulkan_pada')
            ->get();

        return view(
            'dosen.tugas.pengumpulan',
            compact('tugas', 'pengumpulan')
        );
    }

    // Menampilkan halaman edit pengumpulan.
    public function editPengumpulan(
        Request $request,
        PengumpulanTugas $pengumpulanTugas
    ) {
        $tugas = $request->user()
            ->tugasDibuat()
            ->findOrFail($pengumpulanTugas->tugas_id);

        $pengumpulanTugas->load('mahasiswa', 'tugas');

        return view(
            'dosen.tugas.edit-pengumpulan',
            compact('tugas', 'pengumpulanTugas')
        );
    }

    // Memperbarui pengumpulan mahasiswa.
    public function updatePengumpulan(
        Request $request,
        PengumpulanTugas $pengumpulanTugas
    ) {
        $tugas = $request->user()
            ->tugasDibuat()
            ->findOrFail($pengumpulanTugas->tugas_id);

        $validated = $request->validate([
            'file_jawaban' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,jpg,jpeg,png',
                'max:10240'
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:2000'
            ],
            'nilai' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100'
            ],
            'feedback' => [
                'nullable',
                'string',
                'max:2000'
            ],
        ]);

        $data = [
            'catatan' => $validated['catatan'] ?? null,
            'nilai' => $validated['nilai'] ?? null,
            'feedback' => $validated['feedback'] ?? null,
        ];

        if ($request->hasFile('file_jawaban')) {
            $fileLama = $pengumpulanTugas->file_jawaban;

            $data['file_jawaban'] = $request
                ->file('file_jawaban')
                ->store('pengumpulan', 'public');

            if ($fileLama) {
                Storage::disk('public')->delete($fileLama);
            }
        }

        $pengumpulanTugas->update($data);

        return redirect()
            ->route('dosen.tugas.pengumpulan', $tugas->id)
            ->with('success', 'Pengumpulan tugas berhasil diperbarui.');
    }

    // Menyimpan nilai dan feedback.
    public function update(
        Request $request,
        PengumpulanTugas $pengumpulanTugas
    ) {
        $tugas = $request->user()
            ->tugasDibuat()
            ->findOrFail($pengumpulanTugas->tugas_id);

        $validated = $request->validate([
            'nilai' => [
                'required',
                'numeric',
                'min:0',
                'max:100'
            ],
            'feedback' => [
                'nullable',
                'string',
                'max:2000'
            ],
        ]);

        $pengumpulanTugas->update([
            'nilai' => $validated['nilai'],
            'feedback' => $validated['feedback'] ?? null,
        ]);

        return redirect()
            ->route('dosen.tugas.pengumpulan', $tugas->id)
            ->with('success', 'Nilai tugas berhasil disimpan.');
    }
}
