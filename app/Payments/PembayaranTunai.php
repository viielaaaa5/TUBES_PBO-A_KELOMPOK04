<?php

namespace App\Payments;

use App\Models\Pembayaran;
use App\Contracts\MetodePembayaran;

class PembayaranTunai extends Pembayaran implements MetodePembayaran
{
    public function proses(): array
    {
        return [
            'metode' => $this->getNamaMetode(),
            'jumlah' => $this->getJumlah(),
            'status' => 'BERHASIL'
        ];
    }

    public function getNamaMetode(): string
    {
        return 'Tunai';
    }
}