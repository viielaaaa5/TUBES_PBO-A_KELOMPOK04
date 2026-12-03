<?php

namespace App\Http\Controllers;

use App\Services\MenuService;
use Illuminate\Http\JsonResponse;

class MenuController extends Controller
{
    public function __construct(
        private MenuService $menuService
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Daftar menu fried chicken',
            'data' => $this->menuService->getAllMenus()
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $menu = $this->menuService->getMenuById($id);

        if (!$menu) {
            return response()->json([
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail menu berhasil ditemukan',
            'data' => $menu
        ]);
    }
}