<?php

namespace App\Services;

use App\Models\Menu;
use App\Repositories\Contracts\MenuRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MenuService
{
    public function __construct(
        private MenuRepositoryInterface $menuRepository
    ) {}

    public function getAllMenus(): Collection
    {
        return $this->menuRepository->getAll();
    }

    public function getMenuById(int $id): ?Menu
    {
        return $this->menuRepository->findById($id);
    }
}