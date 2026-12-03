<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PesananTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_pesanan_berhasil_ditampilkan(): void
    {
        $this->getJson('/api/pesanan')
            ->assertStatus(200)
            ->assertJsonStructure(['message', 'data']);
    }

    public function test_membuat_pesanan_berhasil(): void
    {
        $menu = $this->buatMenu();

        $this->postJson('/api/pesanan', [
            'nama_pelanggan' => 'Nevilla',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'jumlah' => 2
                ]
            ]
        ])
        ->assertStatus(201)
        ->assertJsonPath('data.nama_pelanggan', 'Nevilla')
        ->assertJsonPath('data.total_harga', '24000.00');
    }

    public function test_detail_pesanan_tidak_ditemukan(): void
    {
        $this->getJson('/api/pesanan/999')
            ->assertStatus(404);
    }

    public function test_pesanan_tidak_bisa_dibuat_tanpa_item(): void
    {
        $this->postJson('/api/pesanan', [
            'nama_pelanggan' => 'Nevilla',
            'items' => []
        ])->assertStatus(422);
    }

    public function test_pembayaran_tunai_berhasil(): void
    {
        $pesanan = $this->buatPesanan();

        $this->postJson('/api/pesanan/' . $pesanan->id . '/bayar', [
            'metode' => 'TUNAI'
        ])
        ->assertStatus(200)
        ->assertJsonPath('data.pembayaran.status', 'BERHASIL');

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pembayaran' => 'LUNAS'
        ]);
    }

    public function test_pembayaran_qris_menunggu_pembayaran(): void
    {
        $pesanan = $this->buatPesanan();

        $this->postJson('/api/pesanan/' . $pesanan->id . '/bayar', [
            'metode' => 'QRIS'
        ])
        ->assertStatus(200)
        ->assertJsonPath(
            'data.pembayaran.status',
            'MENUNGGU_PEMBAYARAN'
        );

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pembayaran' => 'BELUM_DIBAYAR'
        ]);
    }

    public function test_metode_pembayaran_tidak_valid(): void
    {
        $pesanan = $this->buatPesanan();

        $this->postJson('/api/pesanan/' . $pesanan->id . '/bayar', [
            'metode' => 'TRANSFER'
        ])->assertStatus(422);
    }

    public function test_status_pesanan_dapat_diubah(): void
    {
        $pesanan = $this->buatPesanan();

        $this->putJson('/api/pesanan/' . $pesanan->id . '/status', [
            'status' => 'DIPROSES'
        ])
        ->assertStatus(200)
        ->assertJsonPath('data.status', 'DIPROSES');

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status' => 'DIPROSES'
        ]);
    }

    private function buatMenu(): Menu
    {
        return Menu::create([
            'nama' => 'Ayam Original',
            'deskripsi' => 'Ayam goreng original',
            'harga' => 12000,
            'tersedia' => true
        ]);
    }

    private function buatPesanan(): Pesanan
    {
        $menu = $this->buatMenu();

        $response = $this->postJson('/api/pesanan', [
            'nama_pelanggan' => 'Nevilla',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'jumlah' => 1
                ]
            ]
        ]);

        return Pesanan::findOrFail(
            $response->json('data.id')
        );
    }
}
