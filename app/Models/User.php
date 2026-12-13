<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Memeriksa apakah pengguna adalah administrator.
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Memeriksa apakah pengguna adalah petugas.
    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function jadwalDibuat(): HasMany
    {
        return $this->hasMany(
            JadwalWajibLapor::class,
            'dibuat_oleh'
        );
    }

    public function riwayatPelaporan(): HasMany
    {
        return $this->hasMany(
            RiwayatPelaporan::class,
            'petugas_id'
        );
    }

    public function riwayatPengingat(): HasMany
    {
        return $this->hasMany(
            RiwayatPengingat::class,
            'petugas_id'
        );
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(
            Notifikasi::class,
            'petugas_id'
        );
    }
}
