# Fried Chicken API

REST API sederhana untuk sistem pemesanan dan pembayaran **Fried Chicken** yang dibangun menggunakan Laravel 12.

## Fitur & Arsitektur

- **Repository Pattern** (`MenuRepositoryInterface` & `PesananRepositoryInterface` dengan implementasi Eloquent)
- **Service Layer** (`MenuService`, `PesananService`, dan `PembayaranService`)
- **Enum `StatusPesanan`**: `MENUNGGU`, `DIPROSES`, `SIAP_DIAMBIL`, `SELESAI`, `DIBATALKAN`
- **Metode Pembayaran**: `TUNAI` (`PembayaranTunai`) dan `QRIS` (`PembayaranQRIS`) melalui kontrak `MetodePembayaran`
- **Custom Exceptions**: `MenuTidakTersediaException`, `PembayaranGagalException`, dan `PesananTidakDitemukanException`

## Instalasi & Menjalankan Proyek

1. Install dependensi:
   ```bash
   composer install
   ```
2. Salin konfigurasi environment dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Jalankan migrasi dan seeder menu:
   ```bash
   php artisan migrate
   php artisan db:seed --class=MenuSeeder
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Daftar Endpoint API

| Method | Endpoint | Deskripsi | Body |
| --- | --- | --- | --- |
| GET | `/api/menu` | Melihat seluruh daftar menu | - |
| GET | `/api/menu/{id}` | Melihat detail menu berdasarkan ID | - |
| POST | `/api/pesanan` | Membuat pesanan baru | `{"nama_pelanggan": "Nevilla", "items": [{"menu_id": 1, "jumlah": 2}]}` |
| GET | `/api/pesanan` | Melihat seluruh daftar pesanan | - |
| GET | `/api/pesanan/{id}` | Melihat detail pesanan berdasarkan ID | - |
| PUT | `/api/pesanan/{id}/status` | Mengubah status pesanan (`MENUNGGU`, `DIPROSES`, `SIAP_DIAMBIL`, `SELESAI`, `DIBATALKAN`) berdasarkan ID | `{"status": "DIPROSES"}` |
| POST | `/api/pesanan/{id}/bayar` | Memproses pembayaran pesanan (`TUNAI` atau `QRIS`) berdasarkan ID | `{"metode": "TUNAI"}` |

## Menjalankan Testing

Untuk menjalankan pengujian fitur (`MenuTest` dan `PesananTest`):

```bash
php artisan test
```
