<?php

namespace App\Exceptions\Custom;

use Exception;

class PesananTidakDitemukanException extends Exception
{
    public function __construct(
        public int $pesananId
    ) {
        parent::__construct(
            "Pesanan dengan ID {$pesananId} tidak ditemukan."
        );
    }
}