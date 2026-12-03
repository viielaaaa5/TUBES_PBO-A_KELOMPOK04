<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\Pesanan;
use App\Enums\StatusPesanan;
use App\Repositories\Contracts\PesananRepositoryInterface;
use App\Exceptions\Custom\MenuTidakTersediaException;
use App\Exceptions\Custom\PesananTidakDitemukanException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PesananService
{
    public function __construct(
        private PesananRepositoryInterface $pesananRepository
    ) {}

    public function getAllPesanan(): Collection
    {
        return $this->pesananRepository->getAll();
    }

    public function getPesananById(int $id): Pesanan
    {
        $pesanan = $this->pesananRepository->findById($id);

        if (!$pesanan) {
            throw new PesananTidakDitemukanException($id);
        }

        return $pesanan;
    }

    public function buatPesanan(
        string $namaPelanggan,
        array $items
    ): Pesanan {
        return DB::transaction(function () use ($namaPelanggan, $items) {
            $totalHarga = 0;
            $detailPesanan = [];

            foreach ($items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                if (!$menu->tersedia) {
                    throw new MenuTidakTersediaException($menu->nama);
                }

                $subtotal = (float) $menu->harga * $item['jumlah'];
                $totalHarga += $subtotal;

                $detailPesanan[] = [
                    'menu_id' => $menu->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                ];
            }

            $pesanan = $this->pesananRepository->create([
                'kode_pesanan' => 'FC-' . strtoupper(Str::random(8)),
                'nama_pelanggan' => $namaPelanggan,
                'status' => StatusPesanan::MENUNGGU->value,
                'total_harga' => $totalHarga,
                'status_pembayaran' => 'BELUM_DIBAYAR',
            ]);

            $pesanan->detailPesanans()->createMany($detailPesanan);

            return $pesanan->load('detailPesanans.menu');
        });
    }

    public function updateStatus(
        Pesanan $pesanan,
        StatusPesanan $status
    ): bool {
        return $this->pesananRepository->update($pesanan, [
            'status' => $status->value
        ]);
    }

    public function updateStatusPembayaran(
        Pesanan $pesanan,
        string $status
    ): bool {
        return $this->pesananRepository->update($pesanan, [
            'status_pembayaran' => $status
        ]);
    }
}
