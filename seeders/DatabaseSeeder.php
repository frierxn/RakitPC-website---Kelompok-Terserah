<?php

namespace Database\Seeders;

use App\Models\{Address, Category, Product, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Kategori
        $cats = [
            'Processor' => '🧠', 'VGA' => '🎮', 'Motherboard' => '🔌',
            'RAM' => '💾', 'Storage' => '💽', 'PSU' => '⚡',
            'Casing' => '🖥️', 'Cooler' => '❄️',
        ];
        $catMap = [];
        foreach ($cats as $nama => $icon) {
            $catMap[$nama] = Category::create(compact('nama', 'icon'));
        }

        // 2. Buat Akun Admin
        User::create([
            'nama' => 'Admin',
            'name' => 'Admin', // diisi juga untuk jaga-jaga
            'email' => 'admin@rakitpc.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 3. Buat Akun Pelanggan Demo
        $demo = User::create([
            'nama' => 'Pengguna Demo',
            'name' => 'Pengguna Demo',
            'email' => 'user@rakitpc.id',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'hp' => '081234567890',
        ]);

        // 4. Buat Alamat untuk Pelanggan Demo
        Address::create([
            'user_id' => $demo->id,
            'label' => 'Rumah',
            'teks' => 'Jl. Contoh No. 1, Bandung',
            'utama' => true,
        ]);

        // 5. Buat 13 Produk
        $P = [
            ['Intel Core i5-13400F', 'Processor', 3299000, '10 core (6P+4E), 16 thread, LGA1700', 15],
            ['AMD Ryzen 5 7600', 'Processor', 3899000, '6 core 12 thread, AM5', 10],
            ['NVIDIA GeForce RTX 4060 8GB', 'VGA', 5499000, '8GB GDDR6, DLSS 3', 8],
            ['AMD Radeon RX 7600 8GB', 'VGA', 4399000, '8GB GDDR6, RDNA 3', 6],
            ['ASUS PRIME B760M-K', 'Motherboard', 1799000, 'LGA1700, DDR5, mATX', 12],
            ['Gigabyte B650M DS3H', 'Motherboard', 1999000, 'AM5, DDR5, mATX', 9],
            ['Corsair Vengeance 16GB DDR5', 'RAM', 1099000, '2x8GB, 5600MHz', 20],
            ['Kingston Fury 16GB DDR4', 'RAM', 549000, '2x8GB, 3200MHz', 25],
            ['WD Blue SN580 1TB NVMe', 'Storage', 1099000, 'PCIe 4.0', 18],
            ['Seagate Barracuda 2TB', 'Storage', 799000, 'HDD 3,5 inci', 14],
            ['Corsair CV650 650W', 'PSU', 899000, '80+ Bronze', 11],
            ['NZXT H5 Flow', 'Casing', 1399000, 'ATX mid tower', 7],
            ['DeepCool AK400', 'Cooler', 399000, 'Heatsink tower', 30],
        ];

        foreach ($P as [$nama, $kat, $harga, $spek, $stok]) {
            Product::create([
                'category_id' => $catMap[$kat]->id,
                'nama' => $nama,
                'harga' => $harga,
                'spek' => $spek,
                'stok' => $stok,
            ]);
        }
    }
}