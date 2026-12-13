<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPelaporan extends Model
{
    protected $table = 'riwayat_pelaporan';

    protected $fillable = [
        'jadwal_id',
        'tanggal_pelaporan_aktual',
        'status_pelaporan',
        'keterangan',
        'petugas_id',
        'status_catatan',
    ];

    protected $casts = [
        'tanggal_pelaporan_aktual' => 'datetime',
    ];

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(
            JadwalWajibLapor::class,
            'jadwal_id'
        );
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
