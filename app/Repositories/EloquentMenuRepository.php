<?php

namespace App\Repositories;

use App\Models\Menu;
use App\Repositories\Contracts\MenuRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentMenuRepository implements MenuRepositoryInterface
{
    public function getAll(): Collection
    {
        return Menu::all();
    }

    public function findById(int $id): ?Menu
    {
        return Menu::find($id);
    }
}