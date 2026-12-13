<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalWajibLapor extends Model
{
    protected $table = 'jadwal_wajib_lapor';

    protected $fillable = [
        'klien_id',
        'jadwal_sebelumnya_id',
        'tanggal_wajib_lapor',
        'jam_wajib_lapor',
        'keterangan',
        'status_jadwal',
        'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal_wajib_lapor' => 'date',
    ];

    public function klien(): BelongsTo
    {
        return $this->belongsTo(Klien::class, 'klien_id');
    }

    public function jadwalSebelumnya(): BelongsTo
    {
        return $this->belongsTo(
            JadwalWajibLapor::class,
            'jadwal_sebelumnya_id'
        );
    }

    public function jadwalPengganti(): HasMany
    {
        return $this->hasMany(
            JadwalWajibLapor::class,
            'jadwal_sebelumnya_id'
        );
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function riwayatPelaporan(): HasMany
    {
        return $this->hasMany(RiwayatPelaporan::class, 'jadwal_id');
    }

    public function riwayatPengingat(): HasMany
    {
        return $this->hasMany(RiwayatPengingat::class, 'jadwal_id');
    }
}
