<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProductCategory;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Contoh (Seller)
        $seller = User::create([
            'name' => 'Pak Hen Marketplace',
            'email' => 'pakhen@example.com',
            'password' => Hash::make('password123'),
            'role' => 'seller',        // Setel sebagai seller
            'balance' => 500000.00,    // Beri modal saldo awal contoh
        ]);

        // 2. Buat User Contoh (Buyer / Pembeli)
        $buyer = User::create([
            'name' => 'Hendriana Buyer',
            'email' => 'pembeli@example.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',         // Setel sebagai buyer
            'balance' => 1000000.00,   // Saldo 1 Juta Rupiah untuk belanja simulasi
        ]);

        // 3. Buat Kategori Contoh (Hardware/Aksesoris)
        $kategori = ProductCategory::create([
            'nama_kategori' => 'Hardware & Aksesoris',
            'deskripsi' => 'Perangkat keras pendukung produktivitas coding.',
        ]);

        // 4. Data"> Data Produk Anda
        $products = [
            [
                'title' => 'Laptop ASUS',
                'price' => 8500000,
                'description' => 'Laptop untuk kebutuhan coding dan daily use',
            ],
            [
                'title' => 'Mouse Logitech',
                'price' => 250000,
                'description' => 'Mouse wireless ergonomis',
            ],
            [
                'title' => 'Keyboard Mechanical',
                'price' => 750000,
                'description' => 'Keyboard switch blue, RGB backlight',
            ],
            [
                'title' => 'Monitor 24 inch',
                'price' => 1800000,
                'description' => 'Monitor Full HD IPS panel',
            ],
            [
                'title' => 'Headset Gaming',
                'price' => 450000,
                'description' => 'Headset dengan noise cancelling',
            ],
        ];

        // 5. Looping untuk memasukkan data ke database
        foreach ($products as $product) {
            Product::create([
                'seller_id'   => $seller->id,       // Otomatis terhubung ke user Seller
                'category_id' => $kategori->id,     // Otomatis masuk kategori Hardware
                'title'       => $product['title'],
                'description' => $product['description'],
                'price'       => $product['price'],
                'file_path'   => 'uploads/products/default.zip', // Nilai default wajib isi
                'status'      => 'active',
            ]);
        }
    }
}