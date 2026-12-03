<?php

namespace App\Contracts;

interface MetodePembayaran
{
    public function proses(): array;

    public function getNamaMetode(): string;
}