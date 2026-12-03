<?php

namespace App\Exceptions\Custom;

use Exception;

class PembayaranGagalException extends Exception
{
    public function __construct(
        public float $jumlah,
        public string $metodePembayaran
    ) {
        parent::__construct(
            "Pembayaran sebesar Rp{$jumlah} menggunakan {$metodePembayaran} gagal."
        );
    }
}