<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Layanan;
use Illuminate\Support\Facades\Hash;

class LaundryGoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat akun Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@laundrygo.test'],
            [
                'name' => 'Administrator LaundryGo',
                'password' => Hash::make('admin123'),
                'no_hp' => '081234567890',
                'role' => 'admin',
            ]
        );

        // 2. Membuat akun Kasir
        User::updateOrCreate(
            ['email' => 'kasir@laundrygo.test'],
            [
                'name' => 'Kasir LaundryGo',
                'password' => Hash::make('kasir123'),
                'no_hp' => '081234567891',
                'role' => 'kasir',
            ]
        );

        // 3. Membuat akun Pelanggan
        $pelanggan = User::updateOrCreate(
            ['email' => 'pelanggan@laundrygo.test'],
            [
                'name' => 'Pelanggan LaundryGo',
                'password' => Hash::make('pelanggan123'),
                'no_hp' => '081234567892',
                'role' => 'pelanggan',
            ]
        );

        // 4. Membuat profil pelanggan
        Pelanggan::updateOrCreate(
            ['user_id' => $pelanggan->id],
            [
                'alamat' => 'Jl. Merdeka No. 10',
                'tanggal_daftar' => now()->toDateString(),
            ]
        );

        // 5. Membuat data layanan laundry
        $layanans = [
            [
                'nama_layanan' => 'Cuci Kering',
                'harga_per_kg' => 7000,
                'estimasi_hari' => 2,
            ],
            [
                'nama_layanan' => 'Cuci Setrika',
                'harga_per_kg' => 10000,
                'estimasi_hari' => 3,
            ],
            [
                'nama_layanan' => 'Laundry Express',
                'harga_per_kg' => 15000,
                'estimasi_hari' => 1,
            ],
        ];

        foreach ($layanans as $layanan) {
            Layanan::updateOrCreate(
                ['nama_layanan' => $layanan['nama_layanan']],
                $layanan
            );
        }
    }
}
