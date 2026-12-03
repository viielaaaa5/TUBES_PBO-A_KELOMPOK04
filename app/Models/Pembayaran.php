<?php

namespace App\Models;

abstract class Pembayaran
{
    protected float $jumlah;

    public function __construct(float $jumlah)
    {
        $this->jumlah = $jumlah;
    }

    abstract public function proses(): array;

    public function getJumlah(): float
    {
        return $this->jumlah;
    }
}