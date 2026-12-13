<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\PembimbingKemasyarakatan;

class Klien extends Model
{
    protected $table = 'klien';

    protected $fillable = [
        'pk_id',
        'nomor_registrasi',
        'nomor_sk',
        'asal_upt',
        'tindak_pidana',
        'lama_pidana',
        'nama_lengkap',
        'umur',
        'pendidikan',
        'pekerjaan',
        'jenis_bimbingan',
        'jenis_kelamin',
        'alamat',
        'nomor_whatsapp',
        'kabupaten_kota',
        'kecamatan',
        'kelurahan',
        'tanggal_penerimaan',
        'tanggal_mulai_pembimbingan',
        'tanggal_berakhir',
        'status_klien',
        'foto',
        'link_foto',
        'keterangan',
    ];

    protected $casts = [
        'umur' => 'integer',
        'tanggal_penerimaan' => 'date',
        'tanggal_mulai_pembimbingan' => 'date',
        'tanggal_berakhir' => 'date',
    ];

    public function pembimbingKemasyarakatan(): BelongsTo
    {
        return $this->belongsTo(
            PembimbingKemasyarakatan::class,
            'pk_id'
        );
    }

    public function jadwalWajibLapor(): HasMany
    {
        return $this->hasMany(
            JadwalWajibLapor::class,
            'klien_id'
        );
    }
}
