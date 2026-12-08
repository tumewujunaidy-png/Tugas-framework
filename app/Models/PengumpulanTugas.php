<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';

    protected $fillable = [
        'tugas_id',
        'mahasiswa_id',
        'file_jawaban',
        'catatan',
        'dikumpulkan_pada',
        'nilai',
        'feedback',
    ];

    protected function casts(): array
    {
        return [
            'dikumpulkan_pada' => 'datetime',
            'nilai' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke tabel tugas.
     */
    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    /**
     * Relasi ke pengguna yang mengumpulkan tugas.
     */
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
}
