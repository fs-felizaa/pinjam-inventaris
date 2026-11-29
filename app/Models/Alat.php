<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Peminjaman;

class Alat extends Model
{
    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'konteks',
        'lokasi',
        'stok_total',
        'stok_tersedia',
        'kondisi',
    ];

    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}