<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data menu lama agar tidak duplikat
        DB::table('menus')->delete();

        // Masukkan 10 data menu
        DB::table('menus')->insert([
            [
                'nama' => 'Ayam Original',
                'deskripsi' => 'Ayam goreng original renyah',
                'harga' => 12000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ayam Crispy',
                'deskripsi' => 'Ayam goreng dengan tepung crispy',
                'harga' => 15000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ayam Spicy',
                'deskripsi' => 'Ayam goreng dengan bumbu pedas',
                'harga' => 16000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ayam Hot BBQ',
                'deskripsi' => 'Ayam goreng saus barbeque pedas',
                'harga' => 18000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Chicken Burger',
                'deskripsi' => 'Burger dengan isian ayam',
                'harga' => 20000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Chicken Nugget',
                'deskripsi' => 'Nugget ayam goreng',
                'harga' => 10000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Kentang Goreng',
                'deskripsi' => 'Kentang goreng renyah',
                'harga' => 10000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Nasi Putih',
                'deskripsi' => 'Nasi putih hangat',
                'harga' => 5000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Es Teh Manis',
                'deskripsi' => 'Minuman teh manis dingin',
                'harga' => 5000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Paket Ayam + Nasi',
                'deskripsi' => 'Paket ayam goreng dengan nasi',
                'harga' => 20000,
                'tersedia' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
