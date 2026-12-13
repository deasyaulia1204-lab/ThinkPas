<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPengingat extends Model
{
    protected $table = 'riwayat_pengingat';

   protected $fillable = [
    'jadwal_id',
    'jenis_penerima',
    'nomor_tujuan',
    'isi_pesan',
    'waktu_disiapkan',
    'waktu_dibuka',
    'waktu_dikonfirmasi',
    'status_aktivitas',
    'petugas_id',
];
    protected $casts = [
        'waktu_disiapkan' => 'datetime',
        'waktu_dibuka' => 'datetime',
        'waktu_dikonfirmasi' => 'datetime',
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
