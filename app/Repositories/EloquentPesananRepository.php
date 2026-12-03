<?php

namespace App\Repositories;

use App\Models\Pesanan;
use App\Repositories\Contracts\PesananRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentPesananRepository implements PesananRepositoryInterface
{
    public function getAll(): Collection
    {
        return Pesanan::with('detailPesanans.menu')->get();
    }

    public function findById(int $id): ?Pesanan
    {
        return Pesanan::with('detailPesanans.menu')->find($id);
    }

    public function create(array $data): Pesanan
    {
        return Pesanan::create($data);
    }

    public function update(Pesanan $pesanan, array $data): bool
    {
        return $pesanan->update($data);
    }
}