<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $fillable = [
        'kode_pesanan',
        'nama_pelanggan',
        'status',
        'total_harga',
        'status_pembayaran',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
    ];

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
