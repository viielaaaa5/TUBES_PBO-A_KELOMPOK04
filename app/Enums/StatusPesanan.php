<?php

namespace App\Enums;

enum StatusPesanan: string
{
    case MENUNGGU = 'MENUNGGU';
    case DIPROSES = 'DIPROSES';
    case SIAP_DIAMBIL = 'SIAP_DIAMBIL';
    case SELESAI = 'SELESAI';
    case DIBATALKAN = 'DIBATALKAN';

    public function getLabel(): string
    {
        return match ($this) {
            self::MENUNGGU => 'Pesanan Menunggu',
            self::DIPROSES => 'Pesanan Sedang Diproses',
            self::SIAP_DIAMBIL => 'Pesanan Siap Diambil',
            self::SELESAI => 'Pesanan Selesai',
            self::DIBATALKAN => 'Pesanan Dibatalkan',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [
            self::SELESAI,
            self::DIBATALKAN
        ], true);
    }
}