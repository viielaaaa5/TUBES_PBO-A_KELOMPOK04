<?php

namespace App\Http\Controllers;

use App\Services\PesananService;
use App\Services\PembayaranService;
use App\Enums\StatusPesanan;
use App\Exceptions\Custom\MenuTidakTersediaException;
use App\Exceptions\Custom\PesananTidakDitemukanException;
use App\Exceptions\Custom\PembayaranGagalException;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function __construct(
        private PesananService $pesananService,
        private PembayaranService $pembayaranService
    ) {}

    // Menampilkan semua pesanan
    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Daftar pesanan berhasil ditemukan',
            'data' => $this->pesananService->getAllPesanan()
        ]);
    }

    // Menampilkan detail pesanan
    public function show(int $id): JsonResponse
    {
        try {
            $pesanan = $this->pesananService->getPesananById($id);

            return response()->json([
                'message' => 'Detail pesanan berhasil ditemukan',
                'data' => $pesanan
            ]);

        } catch (PesananTidakDitemukanException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'pesanan_id' => $e->pesananId
            ], 404);
        }
    }

    // Membuat pesanan
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            $pesanan = $this->pesananService->buatPesanan(
                $validated['nama_pelanggan'],
                $validated['items']
            );

            return response()->json([
                'message' => 'Pesanan berhasil dibuat',
                'data' => $pesanan
            ], 201);

        } catch (MenuTidakTersediaException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'nama_menu' => $e->namaMenu
            ], 422);
        }
    }

    // Mengubah status pesanan
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(array_column(StatusPesanan::cases(), 'value'))
            ]
        ]);

        try {
            $pesanan = $this->pesananService->getPesananById($id);

            $status = StatusPesanan::from($validated['status']);

            $this->pesananService->updateStatus($pesanan, $status);

            return response()->json([
                'message' => 'Status pesanan berhasil diperbarui',
                'data' => $this->pesananService->getPesananById($id)
            ]);

        } catch (PesananTidakDitemukanException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'pesanan_id' => $e->pesananId
            ], 404);
        }
    }

    // Memproses pembayaran
    public function bayar(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'metode' => 'required|in:TUNAI,QRIS'
        ]);

        try {
            $pesanan = $this->pesananService->getPesananById($id);

            if ($pesanan->status_pembayaran === 'LUNAS') {
                return response()->json([
                    'message' => 'Pesanan sudah dibayar'
                ], 422);
            }

            $hasilPembayaran = $this->pembayaranService->prosesPembayaran(
                $pesanan,
                $validated['metode']
            );

            if ($validated['metode'] === 'TUNAI') {
                $this->pesananService->updateStatusPembayaran(
                    $pesanan,
                    'LUNAS'
                );
            }

            return response()->json([
                'message' => 'Proses pembayaran berhasil',
                'data' => [
                    'pesanan' => $pesanan->fresh(),
                    'pembayaran' => $hasilPembayaran
                ]
            ]);

        } catch (PesananTidakDitemukanException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'pesanan_id' => $e->pesananId
            ], 404);

        } catch (PembayaranGagalException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'jumlah' => $e->jumlah,
                'metode' => $e->metodePembayaran
            ], 422);
        }
    }

    // Menghapus pesanan
    public function destroy(int $id): JsonResponse
    {
        $pesanan = Pesanan::find($id);

        if (!$pesanan) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan'
            ], 404);
        }

        $pesanan->detailPesanans()->delete();
        $pesanan->delete();

        return response()->json([
            'message' => 'Pesanan berhasil dihapus'
        ]);
    }
}