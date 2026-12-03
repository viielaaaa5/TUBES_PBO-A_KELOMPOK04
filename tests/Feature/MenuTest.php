<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_menu_berhasil_ditampilkan(): void
    {
        Menu::create([
            'nama' => 'Ayam Original',
            'deskripsi' => 'Ayam goreng original',
            'harga' => 12000,
            'tersedia' => true,
        ]);

        $response = $this->getJson('/api/menu');

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Daftar menu fried chicken')
            ->assertJsonCount(1, 'data');
    }

    public function test_detail_menu_berhasil_ditampilkan(): void
    {
        $menu = Menu::create([
            'nama' => 'Ayam Crispy',
            'deskripsi' => 'Ayam crispy',
            'harga' => 15000,
            'tersedia' => true,
        ]);

        $this->getJson('/api/menu/' . $menu->id)
            ->assertStatus(200)
            ->assertJsonPath('data.nama', 'Ayam Crispy');
    }

    public function test_detail_menu_tidak_ditemukan(): void
    {
        $this->getJson('/api/menu/999')
            ->assertStatus(404)
            ->assertJsonPath('message', 'Menu tidak ditemukan');
    }

    public function test_daftar_menu_kosong(): void
    {
        $this->getJson('/api/menu')
            ->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }

    public function test_menu_memiliki_harga_yang_benar(): void
    {
        $menu = Menu::create([
            'nama' => 'Kentang Goreng',
            'deskripsi' => 'Kentang goreng renyah',
            'harga' => 10000,
            'tersedia' => true,
        ]);

        $this->getJson('/api/menu/' . $menu->id)
            ->assertStatus(200)
            ->assertJsonPath('data.harga', '10000.00');
    }

    public function test_menu_tidak_tersedia_tetap_dapat_dilihat(): void
    {
        $menu = Menu::create([
            'nama' => 'Ayam Spicy',
            'deskripsi' => 'Ayam pedas',
            'harga' => 16000,
            'tersedia' => false,
        ]);

        $this->getJson('/api/menu/' . $menu->id)
            ->assertStatus(200)
            ->assertJsonPath('data.tersedia', false);
    }

    public function test_daftar_menu_memiliki_format_json(): void
    {
        $this->getJson('/api/menu')
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data'
            ]);
    }

    public function test_menu_baru_dapat_dibuat_di_database(): void
    {
        Menu::create([
            'nama' => 'Chicken Burger',
            'deskripsi' => 'Burger ayam',
            'harga' => 20000,
            'tersedia' => true,
        ]);

        $this->assertDatabaseHas('menus', [
            'nama' => 'Chicken Burger',
            'harga' => 20000,
        ]);
    }
}
