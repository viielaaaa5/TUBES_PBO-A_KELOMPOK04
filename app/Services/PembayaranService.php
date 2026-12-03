<?php

namespace App\Services;

use App\Contracts\MetodePembayaran;
use App\Exceptions\Custom\PembayaranGagalException;
use App\Models\Pesanan;
use App\Payments\PembayaranQRIS;
use App\Payments\PembayaranTunai;

class PembayaranService
{
    public function prosesPembayaran(Pesanan $pesanan, string $metode): array
    {
        $jumlah = (float) $pesanan->total_harga;

        if ($jumlah <= 0) {
            throw new PembayaranGagalException($jumlah, $metode);
        }

        $pembayaran = $this->buatMetodePembayaran($metode, $jumlah);

        return $pembayaran->proses();
    }

    private function buatMetodePembayaran(string $metode, float $jumlah): MetodePembayaran
    {
        return match (strtoupper($metode)) {
            'TUNAI' => new PembayaranTunai($jumlah),
            'QRIS' => new PembayaranQRIS($jumlah),
            default => throw new PembayaranGagalException($jumlah, $metode),
        };
    }
}
