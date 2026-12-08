<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasRoles;

    protected $fillable = [
        'name',
        'nomor_induk',
        'email',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi pengguna dengan mata kuliah sebagai dosen pengampu
    public function mataKuliahs(): HasMany
    {
        return $this->hasMany(MataKuliah::class, 'dosen_id');
    }

    // Relasi pengguna dengan mata kuliah sebagai mahasiswa
    public function mataKuliahsDiikuti(): BelongsToMany
    {
        return $this->belongsToMany(
            MataKuliah::class,
            'mata_kuliah_mahasiswa',
            'mahasiswa_id',
            'mata_kuliah_id'
        )->withTimestamps();
    }

    // Relasi dosen dengan tugas yang dibuat
    public function tugasDibuat(): HasMany
    {
        return $this->hasMany(Tugas::class, 'dosen_id');
    }

    // Relasi mahasiswa dengan pengumpulan tugas
    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(
            PengumpulanTugas::class,
            'mahasiswa_id'
        );
    }
}
