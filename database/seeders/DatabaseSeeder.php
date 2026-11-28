<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Kasir',
            'email' => 'kasir@pos.test',
        ]);

        $produk = [
            ['nama' => 'Kopi Susu', 'kategori' => 'Minuman', 'harga' => 18000, 'stok' => 50],
            ['nama' => 'Teh Tarik', 'kategori' => 'Minuman', 'harga' => 15000, 'stok' => 50],
            ['nama' => 'Roti Bakar', 'kategori' => 'Makanan', 'harga' => 20000, 'stok' => 30],
            ['nama' => 'Nasi Goreng', 'kategori' => 'Makanan', 'harga' => 25000, 'stok' => 30],
            ['nama' => 'Es Jeruk', 'kategori' => 'Minuman', 'harga' => 12000, 'stok' => 40],
            ['nama' => 'Jus Alpukat', 'kategori' => 'Minuman', 'harga' => 17000, 'stok' => 20],
        ];

        foreach ($produk as $p) {
            Product::create($p);
        }
    }
}