<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kamar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Hotel',
            'email' => 'admin@hotelcfamily.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Kantor Pusat Hotel C Family',
            'is_active' => true,
        ]);

        // 2. Akun Staff
        User::create([
            'name' => 'Staff Kamar',
            'email' => 'staff@hotelcfamily.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'no_hp' => '081234567891',
            'alamat' => 'Operasional Hotel C Family',
            'is_active' => true,
        ]);

        // 3. Akun Customer Contoh
        User::create([
            'name' => 'Budi Customer',
            'email' => 'customer@hotelcfamily.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'no_hp' => '081234567892',
            'alamat' => 'Bandung, Jawa Barat',
            'is_active' => true,
        ]);

        // 4. Data Kamar Contoh
        Kamar::create([
            'no_kamar' => 101,
            'tipe_kamar' => 'Standard Room',
            'harga' => 350000,
            'fasilitas' => 'AC, TV, WiFi, Kamar Mandi Dalam',
            'status' => 'tersedia',
        ]);

        Kamar::create([
            'no_kamar' => 201,
            'tipe_kamar' => 'Family Suite',
            'harga' => 750000,
            'fasilitas' => 'AC, Smart TV, WiFi, 2 King Bed, Balkon, Sarapan',
            'status' => 'tersedia',
        ]);
    }
}
