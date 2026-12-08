<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliahs';

    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'semester',
        'dosen_id',
        'deskripsi',
    ];

    // Relasi ke dosen pengampu
    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    // Relasi ke materi perkuliahan
    public function materiPerkuliahans(): HasMany
    {
        return $this->hasMany(
            MateriPerkuliahan::class,
            'mata_kuliah_id'
        );
    }

    // Relasi ke mahasiswa yang mengikuti mata kuliah
    public function mahasiswas(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'mata_kuliah_mahasiswa',
            'mata_kuliah_id',
            'mahasiswa_id'
        )->withTimestamps();
    }

    // Relasi ke tugas mata kuliah
    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'mata_kuliah_id');
    }
}
