<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PengumpulanTugasController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menampilkan Daftar Tugas Mahasiswa
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $mahasiswa = $request->user();

        $mataKuliahs = $mahasiswa->mataKuliahsDiikuti()
            ->pluck('mata_kuliahs.id');

        $tugas = Tugas::with([
            'mataKuliah',
            'pengumpulanTugas' => function ($query) use ($mahasiswa) {
                $query->where('mahasiswa_id', $mahasiswa->id);
            }
        ])
        ->whereIn('mata_kuliah_id', $mataKuliahs)
        ->orderBy('deadline')
        ->get();

        return view('mahasiswa.tugas.index', compact('tugas'));
    }


    /*
    |--------------------------------------------------------------------------
    | Mengumpulkan atau Mengirim Ulang Tugas
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, Tugas $tugas)
    {
        $mahasiswa = $request->user();

        // Memastikan mahasiswa terdaftar pada mata kuliah
        $terdaftar = $mahasiswa->mataKuliahsDiikuti()
            ->where('mata_kuliahs.id', $tugas->mata_kuliah_id)
            ->exists();

        if (!$terdaftar) {
            abort(403, 'Kamu tidak terdaftar pada mata kuliah ini.');
        }

        // Memeriksa deadline
        if (!$tugas->deadline || now()->greaterThan($tugas->deadline)) {
            return back()->with(
                'error',
                'Deadline pengumpulan tugas sudah berakhir.'
            );
        }

        // Validasi file
        $validated = $request->validate([
            'file_jawaban' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,zip,rar',
                'max:10240',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $fileLama = null;
        $fileBaru = null;

        try {

            // Menyimpan file baru
            $fileBaru = $request->file('file_jawaban')
                ->store('pengumpulan-tugas', 'public');

            if (!$fileBaru) {
                return back()->with(
                    'error',
                    'Gagal menyimpan file tugas.'
                );
            }

            DB::transaction(function () use (
                $tugas,
                $mahasiswa,
                $validated,
                $fileBaru,
                &$fileLama
            ) {

                $pengumpulan = PengumpulanTugas::where(
                    'tugas_id',
                    $tugas->id
                )
                ->where('mahasiswa_id', $mahasiswa->id)
                ->lockForUpdate()
                ->first();

                if ($pengumpulan) {

                    $fileLama = $pengumpulan->file_jawaban;

                    // Memperbarui pengumpulan tugas
                    $pengumpulan->update([
                        'file_jawaban' => $fileBaru,
                        'catatan' => $validated['catatan'] ?? null,
                        'dikumpulkan_pada' => now(),

                        // Penilaian lama direset saat mengirim ulang
                        'nilai' => null,
                        'feedback' => null,
                    ]);

                } else {

                    PengumpulanTugas::create([
                        'tugas_id' => $tugas->id,
                        'mahasiswa_id' => $mahasiswa->id,
                        'file_jawaban' => $fileBaru,
                        'catatan' => $validated['catatan'] ?? null,
                        'dikumpulkan_pada' => now(),
                    ]);

                }
            });

            // Menghapus file lama setelah transaksi berhasil
            if ($fileLama && $fileLama !== $fileBaru) {
                Storage::disk('public')->delete($fileLama);
            }

            return redirect()
                ->route('mahasiswa.tugas.index')
                ->with(
                    'success',
                    'Tugas berhasil diupload!'
                );

        } catch (Throwable $e) {

            // Menghapus file baru jika database gagal
            if ($fileBaru) {
                Storage::disk('public')->delete($fileBaru);
            }

            report($e);

            return back()->with(
                'error',
                'Pengumpulan tugas gagal disimpan. Silakan coba kembali.'
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Menampilkan Nilai Saya
    |--------------------------------------------------------------------------
    */

    public function nilaiSaya(Request $request)
    {
        $mahasiswa = $request->user();

        // Mengambil nilai berdasarkan mahasiswa yang sedang login
        $pengumpulanTugas = PengumpulanTugas::with([
            'tugas.mataKuliah'
        ])
        ->where('mahasiswa_id', $mahasiswa->id)
        ->whereNotNull('nilai')
        ->orderByDesc('updated_at')
        ->paginate(10);

        return view(
            'mahasiswa.nilai.index',
            compact('pengumpulanTugas')
        );
    }
}
