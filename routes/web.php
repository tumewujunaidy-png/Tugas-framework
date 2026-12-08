
<?php

use Illuminate\Support\Facades\Route;

// Dashboard
use App\Http\Controllers\DashboardController;

// Admin
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PendaftaranMataKuliahController;

// Mata Kuliah
use App\Http\Controllers\MataKuliahController;

// Dosen
use App\Http\Controllers\Dosen\MateriPerkuliahanController;
use App\Http\Controllers\Dosen\TugasController;
use App\Http\Controllers\Dosen\PenilaianTugasController;

// Mahasiswa
use App\Http\Controllers\Mahasiswa\PengumpulanTugasController;
use App\Http\Controllers\Mahasiswa\MateriPerkuliahanController as MahasiswaMateriPerkuliahanController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| Route Pengguna Login
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Mata Kuliah
    |--------------------------------------------------------------------------
    */

    Route::resource('mata-kuliah', MataKuliahController::class)
        ->parameters([
            'mata-kuliah' => 'mataKuliah'
        ])
        ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | Administrator
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::resource('pengguna', UserController::class)
                ->except(['show']);

            Route::get(
                '/pendaftaran-mata-kuliah',
                [PendaftaranMataKuliahController::class, 'index']
            )->name('pendaftaran-mata-kuliah.index');

            Route::get(
                '/pendaftaran-mata-kuliah/create',
                [PendaftaranMataKuliahController::class, 'create']
            )->name('pendaftaran-mata-kuliah.create');

            Route::post(
                '/pendaftaran-mata-kuliah',
                [PendaftaranMataKuliahController::class, 'store']
            )->name('pendaftaran-mata-kuliah.store');

            Route::delete(
                '/pendaftaran-mata-kuliah/{mataKuliahId}/{mahasiswaId}',
                [PendaftaranMataKuliahController::class, 'destroy']
            )->name('pendaftaran-mata-kuliah.destroy');
        });

    /*
    |--------------------------------------------------------------------------
    | Dosen
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:dosen'])
        ->prefix('dosen')
        ->name('dosen.')
        ->group(function () {

            // Manajemen materi dosen
            Route::resource('materi', MateriPerkuliahanController::class)
                ->except(['show']);

            // Manajemen tugas dosen
            Route::resource('tugas', TugasController::class)
                ->parameters([
                    'tugas' => 'tugas'
                ]);

            /*
            |--------------------------------------------------------------------------
            | Pengumpulan Tugas Mahasiswa
            |--------------------------------------------------------------------------
            */

            // Melihat pengumpulan mahasiswa berdasarkan tugas
            Route::get(
                '/tugas/{tugas}/pengumpulan',
                [PenilaianTugasController::class, 'index']
            )->name('tugas.pengumpulan');

            // Edit pengumpulan mahasiswa
            Route::get(
                '/pengumpulan/{pengumpulanTugas}/edit',
                [PenilaianTugasController::class, 'editPengumpulan']
            )->name('tugas.pengumpulan.edit');

            // Simpan perubahan pengumpulan mahasiswa
            Route::put(
                '/pengumpulan/{pengumpulanTugas}',
                [PenilaianTugasController::class, 'updatePengumpulan']
            )->name('tugas.pengumpulan.update');

            // Memberikan atau memperbarui nilai
            Route::put(
                '/pengumpulan/{pengumpulanTugas}/nilai',
                [PenilaianTugasController::class, 'update']
            )->name('tugas.nilai.update');
        });

    /*
    |--------------------------------------------------------------------------
    | Mahasiswa
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:mahasiswa'])
        ->prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {

            // Melihat materi perkuliahan
            Route::get(
                '/materi',
                [MahasiswaMateriPerkuliahanController::class, 'index']
            )->name('materi.index');

            // Melihat daftar tugas
            Route::get(
                '/tugas',
                [PengumpulanTugasController::class, 'index']
            )->name('tugas.index');

            // Mengumpulkan tugas
            Route::post(
                '/tugas/{tugas}/pengumpulan',
                [PengumpulanTugasController::class, 'store']
            )->name('tugas.store');

            // Melihat nilai mahasiswa
            Route::get(
                '/nilai',
                [PengumpulanTugasController::class, 'nilaiSaya']
            )->name('nilai.index');
        });

});
