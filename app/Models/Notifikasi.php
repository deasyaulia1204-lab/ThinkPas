<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = [
        'petugas_id',
        'jadwal_id',
        'jenis',
        'judul',
        'pesan',
        'dibaca_pada',
    ];

    protected $casts = [
        'dibaca_pada' => 'datetime',
    ];

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(
            JadwalWajibLapor::class,
            'jadwal_id'
        );
    }

    public function sudahDibaca(): bool
    {
        return $this->dibaca_pada !== null;
    }
}
