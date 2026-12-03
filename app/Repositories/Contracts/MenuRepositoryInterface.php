<?php

namespace App\Repositories\Contracts;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;

interface MenuRepositoryInterface
{
    public function getAll(): Collection;

    public function findById(int $id): ?Menu;
}