<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembimbingKemasyarakatan extends Model
{
    protected $table = 'pembimbing_kemasyarakatan';

    protected $fillable = [
        'nama_pk',
        'nomor_whatsapp',
    ];

    public function klien(): HasMany
    {
        return $this->hasMany(Klien::class, 'pk_id');
    }
}
