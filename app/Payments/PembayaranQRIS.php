<?php

namespace App\Payments;

use App\Models\Pembayaran;
use App\Contracts\MetodePembayaran;

class PembayaranQRIS extends Pembayaran implements MetodePembayaran
{
    public function proses(): array
    {
        return [
            'metode' => $this->getNamaMetode(),
            'jumlah' => $this->getJumlah(),
            'status' => 'MENUNGGU_PEMBAYARAN',
            'kode_qris' => 'QR-' . strtoupper(uniqid())
        ];
    }

    public function getNamaMetode(): string
    {
        return 'QRIS';
    }
}