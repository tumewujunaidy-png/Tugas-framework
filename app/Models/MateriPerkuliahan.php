<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MataKuliah;
use App\Models\User;

class MateriPerkuliahan extends Model
{
    protected $table = 'materi_perkuliahans';

    protected $fillable = [
        'mata_kuliah_id',
        'dosen_id',
        'judul',
        'deskripsi',
        'file_materi',
    ];

    // Relasi ke tabel Mata Kuliah
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    // Relasi ke tabel User (Dosen)
    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }
}
