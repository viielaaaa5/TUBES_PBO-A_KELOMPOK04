<?php

namespace App\Repositories\Contracts;

use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Collection;

interface PesananRepositoryInterface
{
    public function getAll(): Collection;

    public function findById(int $id): ?Pesanan;

    public function create(array $data): Pesanan;

    public function update(Pesanan $pesanan, array $data): bool;
}