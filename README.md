# Fried Chicken API — Sistem Pemesanan dan Pembayaran

> **Tugas Besar Pemrograman Berorientasi Objek (PBO) — Kelas A, Kelompok 04**  
> REST API sistem pemesanan dan pembayaran **Fried Chicken** berbasis **Laravel 12** yang menerapkan prinsip-prinsip Pemrograman Berorientasi Objek (Enkapsulasi, Abstraksi, Pewarisan, Polimorfisme), Repository Pattern, Service Layer, Backed Enum, dan Custom Exception Handling.

---

## Daftar Anggota Kelompok

| No | NIM | Nama | Peran / Kontribusi |
| :-: | --- | --- | --- |
| 1 | *(Isi NIM)* | *(Isi Nama Anggota 1)* | *(Contoh: Arsitektur, Service & Repository)* |
| 2 | *(Isi NIM)* | *(Isi Nama Anggota 2)* | *(Contoh: Model, Migrasi & Seeder)* |
| 3 | *(Isi NIM)* | *(Isi Nama Anggota 3)* | *(Contoh: Modul Pembayaran OOP & Exception)* |
| 4 | *(Isi NIM)* | *(Isi Nama Anggota 4)* | *(Contoh: Controller, API Routes & Testing)* |

---

## Daftar Isi

1. [Deskripsi Proyek](#deskripsi-proyek)
2. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3. [Penerapan Konsep Pemrograman Berorientasi Objek (PBO)](#penerapan-konsep-pemrograman-berorientasi-objek-pbo)
4. [Arsitektur & Struktur Direktori](#arsitektur--struktur-direktori)
5. [Perancangan Class Diagram & Relasi Many-to-Many](#perancangan-class-diagram--relasi-many-to-many)
6. [Skema Basis Data & Data Seeder](#skema-basis-data--data-seeder)
7. [Dokumentasi Endpoint REST API](#dokumentasi-endpoint-rest-api)
8. [Instalasi & Cara Menjalankan Proyek](#instalasi--cara-menjalankan-proyek)
9. [Pengujian (Testing)](#pengujian-testing)

---

## Deskripsi Proyek

**Fried Chicken API** merupakan layanan *backend* RESTful API untuk mengelola alur pemesanan makanan pada gerai Fried Chicken. Pengguna/klien API dapat:

- Melihat daftar seluruh menu dan detail setiap menu (`GET /api/menu`, `GET /api/menu/{id}`).
- Membuat pesanan baru dengan satu atau banyak item menu secara atomik menggunakan `DB::transaction` (`POST /api/pesanan`), lengkap dengan validasi ketersediaan menu, pembuatan kode unik pesanan (`FC-XXXXXXXX`), dan kalkulasi otomatis `harga_satuan`, `subtotal`, serta `total_harga`.
- Melihat seluruh daftar pesanan dan detail pesanan beserta relasi item menu (`GET /api/pesanan`, `GET /api/pesanan/{id}`).
- Memperbarui status proses pesanan menggunakan *Backed Enum* `StatusPesanan` (`PUT /api/pesanan/{id}/status`).
- Memproses pembayaran pesanan secara polimorfik melalui metode **TUNAI** atau **QRIS** (`POST /api/pesanan/{id}/bayar`).

---

## Teknologi yang Digunakan

| Komponen | Teknologi / Versi | Keterangan |
| --- | --- | --- |
| Bahasa Pemrograman | PHP `^8.2` | Mendukung *typed properties*, *constructor property promotion*, dan *Backed Enum* |
| Framework Backend | Laravel `^12.0` | Routing API, Eloquent ORM, Service Container, Validation, dan Migration |
| Autentikasi API | Laravel Sanctum `^4.0` | Middleware `auth:sanctum` pada endpoint `/api/user` |
| Basis Data | SQLite (Default) | Konfigurasi bawaan di `.env.example` dan `:memory:` di `phpunit.xml` |
| Pengujian | Pest PHP `^3.8` / PHPUnit | Pengujian fitur (*Feature Test*) dengan `RefreshDatabase` |
| Pemodelan UML | Draw.io (`class-diagram.drawio`) | Visualisasi arsitektur kelas lengkap & relasi *Many-to-Many* |

---

## Penerapan Konsep Pemrograman Berorientasi Objek (PBO)

Proyek ini dirancang untuk mengimplementasikan konsep-konsep inti PBO secara langsung pada kode sumber di direktori `app/`:

### 1. Enkapsulasi (*Encapsulation*)
- **Visibilitas Atribut & Getter**: Kelas abstrak [`Pembayaran`](app/Models/Pembayaran.php) menyimpan atribut `protected float $jumlah` yang hanya dapat diakses dari luar kelas melalui metode `public function getJumlah(): float`.
- **Dependency Private**: Controller dan Service membungkus dependensinya sebagai properti `private` melalui *constructor promotion* (misalnya `private MenuService $menuService` di [`MenuController`](app/Http/Controllers/MenuController.php), `private PesananService $pesananService` dan `private PembayaranService $pembayaranService` di [`PesananController`](app/Http/Controllers/PesananController.php), serta repository pada [`MenuService`](app/Services/MenuService.php) dan [`PesananService`](app/Services/PesananService.php)).
- **Mass Assignment & Casting**: Model [`Menu`](app/Models/Menu.php), [`Pesanan`](app/Models/Pesanan.php), dan [`DetailPesanan`](app/Models/DetailPesanan.php) membatasi atribut yang dapat diisi secara massal menggunakan `protected $fillable` dan mengontrol tipe keluaran melalui `protected $casts`.

### 2. Abstraksi (*Abstraction*)
- **Abstract Class**: [`Pembayaran`](app/Models/Pembayaran.php) dideklarasikan sebagai `abstract class` dengan metode abstrak `abstract public function proses(): array;` yang mewajibkan setiap kelas turunannya mendefinisikan mekanisme pemrosesan pembayaran masing-masing.
- **Interface / Contract**:
  - [`MetodePembayaran`](app/Contracts/MetodePembayaran.php) mendefinisikan kontrak `proses(): array` dan `getNamaMetode(): string`.
  - [`MenuRepositoryInterface`](app/Repositories/Contracts/MenuRepositoryInterface.php) dan [`PesananRepositoryInterface`](app/Repositories/Contracts/PesananRepositoryInterface.php) mengabstraksikan operasi akses data dari lapisan bisnis (*Service Layer*).

### 3. Pewarisan (*Inheritance*)
- [`PembayaranTunai`](app/Payments/PembayaranTunai.php) dan [`PembayaranQRIS`](app/Payments/PembayaranQRIS.php) mewarisi properti `$jumlah`, konstruktor `__construct(float $jumlah)`, serta metode `getJumlah()` dari kelas induk [`Pembayaran`](app/Models/Pembayaran.php) (`extends Pembayaran`).
- Seluruh model domain (`Menu`, `Pesanan`, `DetailPesanan`) mewarisi `Illuminate\Database\Eloquent\Model`.
- Seluruh controller (`MenuController`, `PesananController`) mewarisi [`Controller`](app/Http/Controllers/Controller.php).
- Seluruh custom exception mewarisi kelas bawaan PHP `Exception`.

### 4. Polimorfisme (*Polymorphism*)
- [`PembayaranTunai`](app/Payments/PembayaranTunai.php) dan [`PembayaranQRIS`](app/Payments/PembayaranQRIS.php) sama-sama mengimplementasikan interface [`MetodePembayaran`](app/Contracts/MetodePembayaran.php) (`implements MetodePembayaran`), namun memberikan perilaku `proses()` dan `getNamaMetode()` yang berbeda:
  - **`PembayaranTunai::proses()`**: mengembalikan `status => 'BERHASIL'` (dan pada [`PesananController::bayar()`](app/Http/Controllers/PesananController.php) langsung mengubah `status_pembayaran` menjadi `LUNAS`).
  - **`PembayaranQRIS::proses()`**: mengembalikan `status => 'MENUNGGU_PEMBAYARAN'` beserta `kode_qris` unik berformat `'QR-' . strtoupper(uniqid())` (sementara `status_pembayaran` tetap `BELUM_DIBAYAR`).
- [`PembayaranService`](app/Services/PembayaranService.php) memanggil `$pembayaran->proses()` secara polimorfik melalui tipe kontrak `MetodePembayaran` tanpa bergantung pada implementasi konkretnya.

### 5. Repository Pattern & Dependency Inversion
- Service tidak mengakses Eloquent secara langsung untuk operasi utama, melainkan bergantung pada abstraksi `MenuRepositoryInterface` dan `PesananRepositoryInterface`.
- Pengikatan (*binding*) antarmuka ke implementasi konkret (`EloquentMenuRepository` dan `EloquentPesananRepository`) dikonfigurasi pada [`AppServiceProvider::register()`](app/Providers/AppServiceProvider.php).

### 6. Backed Enum & Custom Exception Handling
- **Backed Enum**: [`StatusPesanan`](app/Enums/StatusPesanan.php) (`enum StatusPesanan: string`) mendefinisikan status `MENUNGGU`, `DIPROSES`, `SIAP_DIAMBIL`, `SELESAI`, dan `DIBATALKAN`, beserta metode `getLabel(): string` dan `isFinal(): bool`.
- **Custom Exception**:
  - [`MenuTidakTersediaException`](app/Exceptions/Custom/MenuTidakTersediaException.php) — dilempar saat menu memiliki `tersedia = false` (HTTP `422`).
  - [`PesananTidakDitemukanException`](app/Exceptions/Custom/PesananTidakDitemukanException.php) — dilempar saat ID pesanan tidak ditemukan (HTTP `404`).
  - [`PembayaranGagalException`](app/Exceptions/Custom/PembayaranGagalException.php) — dilempar saat `total_harga <= 0` atau metode pembayaran tidak valid (HTTP `422`).

---

## Arsitektur & Struktur Direktori

Alur eksekusi permintaan (*request*) mengikuti pola arsitektur berlapis:

```text
HTTP Request ─▶ routes/api.php ─▶ Controller ─▶ Service ─▶ Repository Interface ─▶ Eloquent Repository ─▶ Model / SQLite
                                      │             │
                                      │             └─▶ PembayaranService ─▶ MetodePembayaran (Tunai / QRIS)
                                      └─▶ Exception Handling (404 / 422 JSON)
```

Struktur file utama proyek:

```text
TUBES_PBO-A_KELOMPOK04/
├── app/
│   ├── Contracts/
│   │   └── MetodePembayaran.php
│   ├── Enums/
│   │   └── StatusPesanan.php
│   ├── Exceptions/
│   │   └── Custom/
│   │       ├── MenuTidakTersediaException.php
│   │       ├── PembayaranGagalException.php
│   │       └── PesananTidakDitemukanException.php
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php
│   │       ├── MenuController.php
│   │       └── PesananController.php
│   ├── Models/
│   │   ├── DetailPesanan.php
│   │   ├── Menu.php
│   │   ├── Pembayaran.php
│   │   ├── Pesanan.php
│   │   └── User.php
│   ├── Payments/
│   │   ├── PembayaranQRIS.php
│   │   └── PembayaranTunai.php
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   ├── Repositories/
│   │   ├── Contracts/
│   │   │   ├── MenuRepositoryInterface.php
│   │   │   └── PesananRepositoryInterface.php
│   │   ├── EloquentMenuRepository.php
│   │   └── EloquentPesananRepository.php
│   └── Services/
│       ├── MenuService.php
│       ├── PembayaranService.php
│       └── PesananService.php
├── database/
│   ├── migrations/
│   │   ├── 2026_12_02_134548_create_menus_table.php
│   │   ├── 2026_12_02_134602_create_pesanans_table.php
│   │   └── 2026_12_02_134618_create_detail_pesanans_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── MenuSeeder.php
├── routes/
│   └── api.php
├── tests/
│   └── Feature/
│       ├── MenuTest.php
│       └── PesananTest.php
├── class-diagram.drawio
└── README.md
```

---

## Perancangan Class Diagram & Relasi Many-to-Many

Rancangan lengkap diagram kelas tersedia pada berkas [`class-diagram.drawio`](class-diagram.drawio) yang terdiri dari dua halaman:
1. **`Class Diagram - Lengkap`**: menampilkan seluruh lapisan arsitektur (`Controller`, `Service`, `Repository`, `Model`, `Enum`, `Payment OOP`, dan `Custom Exception`).
2. **`Domain Model (Many-to-Many)`**: memfokuskan visualisasi pada entitas domain inti, relasi *Many-to-Many*, serta hierarki polimorfisme pembayaran.

### Diagram Kelas Domain Inti (Mermaid)

```mermaid
classDiagram
    class Menu {
        +int id
        +string nama
        +string deskripsi
        +decimal harga
        +bool tersedia
    }

    class Pesanan {
        +int id
        +string kode_pesanan
        +string nama_pelanggan
        +string status
        +decimal total_harga
        +string status_pembayaran
        +detailPesanans() HasMany
    }

    class DetailPesanan {
        +int id
        +int pesanan_id
        +int menu_id
        +int jumlah
        +decimal harga_satuan
        +decimal subtotal
        +pesanan() BelongsTo
        +menu() BelongsTo
    }

    class StatusPesanan {
        <<enumeration>>
        MENUNGGU
        DIPROSES
        SIAP_DIAMBIL
        SELESAI
        DIBATALKAN
        +getLabel() string
        +isFinal() bool
    }

    class MetodePembayaran {
        <<interface>>
        +proses() array
        +getNamaMetode() string
    }

    class Pembayaran {
        <<abstract>>
        #float jumlah
        +__construct(jumlah)
        +proses()* array
        +getJumlah() float
    }

    class PembayaranTunai {
        +proses() array
        +getNamaMetode() string
    }

    class PembayaranQRIS {
        +proses() array
        +getNamaMetode() string
    }

    Menu "1..*" -- "0..*" Pesanan : dipesan dalam
    (Menu, Pesanan) .. DetailPesanan
    Pesanan ..> StatusPesanan : menggunakan
    Pesanan ..> MetodePembayaran : dibayar dengan
    Pembayaran <|-- PembayaranTunai
    Pembayaran <|-- PembayaranQRIS
    MetodePembayaran <|.. PembayaranTunai
    MetodePembayaran <|.. PembayaranQRIS
```

### Penjelasan Relasi Many-to-Many

- Satu **`Pesanan`** dapat memesan **satu atau banyak** **`Menu`** (`1..*`).
- Satu **`Menu`** dapat muncul pada **nol atau banyak** **`Pesanan`** (`0..*`).
- Pada tingkat UML, hubungan *Many-to-Many* ini dimodelkan melalui *Association Class* **`DetailPesanan`**, sedangkan pada tingkat basis data relasional direalisasikan sebagai tabel perantara (*pivot table*) **`detail_pesanans`** dengan *foreign key* `pesanan_id` dan `menu_id` serta atribut transaksi tambahan (`jumlah`, `harga_satuan`, `subtotal`).

---

## Skema Basis Data & Data Seeder

### Tabel `menus` ([migrasi](database/migrations/2026_12_02_134548_create_menus_table.php))

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `bigint` (PK, Auto Increment) | Identitas unik menu |
| `nama` | `string` | Nama menu |
| `deskripsi` | `text` (nullable) | Deskripsi singkat menu |
| `harga` | `decimal(10, 2)` | Harga satuan menu |
| `tersedia` | `boolean` (default `true`) | Status ketersediaan menu |
| `created_at`, `updated_at` | `timestamp` | Waktu pembuatan & pembaruan |

### Tabel `pesanans` ([migrasi](database/migrations/2026_12_02_134602_create_pesanans_table.php))

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `bigint` (PK, Auto Increment) | Identitas unik pesanan |
| `kode_pesanan` | `string` (unique) | Kode pesanan otomatis berawalan `FC-` |
| `nama_pelanggan` | `string` | Nama pemesan |
| `status` | `string` (default `MENUNGGU`) | Nilai sesuai enum `StatusPesanan` |
| `total_harga` | `decimal(10, 2)` (default `0`) | Akumulasi subtotal seluruh item |
| `status_pembayaran` | `string` (default `BELUM_DIBAYAR`) | Status pembayaran (`BELUM_DIBAYAR` / `LUNAS`) |
| `created_at`, `updated_at` | `timestamp` | Waktu pembuatan & pembaruan |

### Tabel `detail_pesanans` ([migrasi](database/migrations/2026_12_02_134618_create_detail_pesanans_table.php))

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `bigint` (PK, Auto Increment) | Identitas unik detail pesanan |
| `pesanan_id` | `foreignId` -> `pesanans.id` (`cascadeOnDelete`) | Referensi ke tabel `pesanans` |
| `menu_id` | `foreignId` -> `menus.id` (`cascadeOnDelete`) | Referensi ke tabel `menus` |
| `jumlah` | `integer` | Kuantitas item menu yang dipesan |
| `harga_satuan` | `decimal(10, 2)` | Snapshot harga menu saat dipesan |
| `subtotal` | `decimal(10, 2)` | Hasil perhitungan `harga_satuan * jumlah` |
| `created_at`, `updated_at` | `timestamp` | Waktu pembuatan & pembaruan |

### Data Awal (`MenuSeeder`)

[`MenuSeeder`](database/seeders/MenuSeeder.php) mengisi **10 data menu** awal ke tabel `menus` (menghapus data lama terlebih dahulu agar tidak terjadi duplikasi):

| No | Nama Menu | Harga (Rp) | Tersedia |
| :-: | --- | --: | :-: |
| 1 | Ayam Original | 12.000 | Ya |
| 2 | Ayam Crispy | 15.000 | Ya |
| 3 | Ayam Spicy | 16.000 | Ya |
| 4 | Ayam Hot BBQ | 18.000 | Ya |
| 5 | Chicken Burger | 20.000 | Ya |
| 6 | Chicken Nugget | 10.000 | Ya |
| 7 | Kentang Goreng | 10.000 | Ya |
| 8 | Nasi Putih | 5.000 | Ya |
| 9 | Es Teh Manis | 5.000 | Ya |
| 10 | Paket Ayam + Nasi | 20.000 | Ya |

---

## Dokumentasi Endpoint REST API

Seluruh route API didefinisikan di [`routes/api.php`](routes/api.php) (dengan prefiks bawaan `/api`).

| Method | Endpoint | Controller@Method | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/api/menu` | `MenuController@index` | Mengambil seluruh daftar menu |
| `GET` | `/api/menu/{id}` | `MenuController@show` | Mengambil detail menu berdasarkan ID |
| `GET` | `/api/pesanan` | `PesananController@index` | Mengambil seluruh daftar pesanan beserta `detailPesanans.menu` |
| `GET` | `/api/pesanan/{id}` | `PesananController@show` | Mengambil detail pesanan berdasarkan ID |
| `POST` | `/api/pesanan` | `PesananController@store` | Membuat pesanan baru |
| `PUT` | `/api/pesanan/{id}/status` | `PesananController@updateStatus` | Mengubah status pesanan (`StatusPesanan`) |
| `POST` | `/api/pesanan/{id}/bayar` | `PesananController@bayar` | Memproses pembayaran (`TUNAI` atau `QRIS`) |

### Contoh Request & Response

#### 1. Membuat Pesanan Baru (`POST /api/pesanan`)

**Request Body:**
```json
{
  "nama_pelanggan": "Nevilla",
  "items": [
    { "menu_id": 1, "jumlah": 2 }
  ]
}
```

**Response `201 Created`:**
```json
{
  "message": "Pesanan berhasil dibuat",
  "data": {
    "id": 1,
    "kode_pesanan": "FC-AB12CD34",
    "nama_pelanggan": "Nevilla",
    "status": "MENUNGGU",
    "total_harga": "24000.00",
    "status_pembayaran": "BELUM_DIBAYAR",
    "detail_pesanans": [
      {
        "id": 1,
        "pesanan_id": 1,
        "menu_id": 1,
        "jumlah": 2,
        "harga_satuan": "12000.00",
        "subtotal": "24000.00",
        "menu": {
          "id": 1,
          "nama": "Ayam Original",
          "harga": "12000.00",
          "tersedia": true
        }
      }
    ]
  }
}
```

#### 2. Mengubah Status Pesanan (`PUT /api/pesanan/{id}/status`)

**Request Body** (`status`: `MENUNGGU` | `DIPROSES` | `SIAP_DIAMBIL` | `SELESAI` | `DIBATALKAN`):
```json
{
  "status": "DIPROSES"
}
```

**Response `200 OK`:**
```json
{
  "message": "Status pesanan berhasil diperbarui",
  "data": {
    "id": 1,
    "status": "DIPROSES"
  }
}
```

#### 3. Memproses Pembayaran (`POST /api/pesanan/{id}/bayar`)

**Request Body (Tunai):**
```json
{
  "metode": "TUNAI"
}
```

**Response `200 OK` (Tunai — `status_pembayaran` otomatis menjadi `LUNAS`):**
```json
{
  "message": "Proses pembayaran berhasil",
  "data": {
    "pesanan": {
      "id": 1,
      "status_pembayaran": "LUNAS"
    },
    "pembayaran": {
      "metode": "Tunai",
      "jumlah": 24000,
      "status": "BERHASIL"
    }
  }
}
```

**Request Body (QRIS):**
```json
{
  "metode": "QRIS"
}
```

**Response `200 OK` (QRIS — menghasilkan kode QRIS dan menunggu pembayaran):**
```json
{
  "message": "Proses pembayaran berhasil",
  "data": {
    "pesanan": {
      "id": 1,
      "status_pembayaran": "BELUM_DIBAYAR"
    },
    "pembayaran": {
      "metode": "QRIS",
      "jumlah": 24000,
      "status": "MENUNGGU_PEMBAYARAN",
      "kode_qris": "QR-6754A1B2C3D4E"
    }
  }
}
```

#### 4. Contoh Error Handling (Custom Exceptions)

- **Menu tidak tersedia (`422 Unprocessable Entity`):**
  ```json
  {
    "message": "Menu Ayam Spicy sedang tidak tersedia.",
    "nama_menu": "Ayam Spicy"
  }
  ```
- **Pesanan tidak ditemukan (`404 Not Found`):**
  ```json
  {
    "message": "Pesanan dengan ID 999 tidak ditemukan.",
    "pesanan_id": 999
  }
  ```

---

## Instalasi & Cara Menjalankan Proyek

Pastikan **PHP `>= 8.2`** dan **Composer** sudah terpasang di lingkungan lokal Anda.

1. **Install dependensi PHP:**
   ```bash
   composer install
   ```
2. **Salin konfigurasi environment dan buat *application key*:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Jalankan migrasi basis data dan seeder menu:**
   ```bash
   php artisan migrate
   php artisan db:seed --class=MenuSeeder
   ```
4. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   API dapat diakses pada `http://127.0.0.1:8000/api`.

---

## Pengujian (Testing)

Pengujian otomatis menggunakan database SQLite `:memory:` (konfigurasi di [`phpunit.xml`](phpunit.xml)). Jalankan seluruh suite pengujian dengan perintah:

```bash
php artisan test
```

### Daftar Skenario Pengujian (`tests/Feature/`)

#### `MenuTest` ([`tests/Feature/MenuTest.php`](tests/Feature/MenuTest.php)) — 8 Test Case

| No | Nama Pengujian | Fokus Verifikasi |
| :-: | --- | --- |
| 1 | `test_daftar_menu_berhasil_ditampilkan` | `GET /api/menu` mengembalikan HTTP 200 & jumlah data |
| 2 | `test_detail_menu_berhasil_ditampilkan` | `GET /api/menu/{id}` mengembalikan detail menu yang sesuai |
| 3 | `test_detail_menu_tidak_ditemukan` | `GET /api/menu/999` mengembalikan HTTP 404 |
| 4 | `test_daftar_menu_kosong` | `GET /api/menu` mengembalikan array kosong saat data belum ada |
| 5 | `test_menu_memiliki_harga_yang_benar` | Casting harga desimal (`10000.00`) pada respons JSON |
| 6 | `test_menu_tidak_tersedia_tetap_dapat_dilihat` | Menu dengan `tersedia = false` tetap tampil pada endpoint detail |
| 7 | `test_daftar_menu_memiliki_format_json` | Struktur JSON memuat kunci `message` dan `data` |
| 8 | `test_menu_baru_dapat_dibuat_di_database` | Penyimpanan record baru ke tabel `menus` |

#### `PesananTest` ([`tests/Feature/PesananTest.php`](tests/Feature/PesananTest.php)) — 8 Test Case

| No | Nama Pengujian | Fokus Verifikasi |
| :-: | --- | --- |
| 1 | `test_daftar_pesanan_berhasil_ditampilkan` | `GET /api/pesanan` mengembalikan HTTP 200 & struktur JSON |
| 2 | `test_membuat_pesanan_berhasil` | `POST /api/pesanan` mengembalikan HTTP 201 & menghitung `total_harga` |
| 3 | `test_detail_pesanan_tidak_ditemukan` | `GET /api/pesanan/999` mengembalikan HTTP 404 |
| 4 | `test_pesanan_tidak_bisa_dibuat_tanpa_item` | Validasi `items` minimal 1 mengembalikan HTTP 422 |
| 5 | `test_pembayaran_tunai_berhasil` | `POST /api/pesanan/{id}/bayar` metode `TUNAI` -> status `BERHASIL` & `LUNAS` |
| 6 | `test_pembayaran_qris_menunggu_pembayaran` | `POST /api/pesanan/{id}/bayar` metode `QRIS` -> status `MENUNGGU_PEMBAYARAN` |
| 7 | `test_metode_pembayaran_tidak_valid` | Validasi metode selain `TUNAI`/`QRIS` mengembalikan HTTP 422 |
| 8 | `test_status_pesanan_dapat_diubah` | `PUT /api/pesanan/{id}/status` memperbarui status di database |
