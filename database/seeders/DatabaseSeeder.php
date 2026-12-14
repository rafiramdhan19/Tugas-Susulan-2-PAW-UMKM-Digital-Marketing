<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Administrator', 'email' => 'admin@umkm.test', 'password' => 'password', 'role' => 'admin']);

        $seller = User::create([
            'name' => 'Budi Santoso', 'email' => 'penjual@umkm.test', 'password' => 'password', 'role' => 'seller',
            'store_name' => 'Keripik Bu Sari', 'phone' => '081234567890',
            'address' => 'Jl. Raya Sidoarjo No. 10', 'destination_id' => 1001, 'destination_label' => 'Sidoarjo, Sidoarjo, Jawa Timur',
        ]);

        User::create([
            'name' => 'Siti Aminah', 'email' => 'pembeli@umkm.test', 'password' => 'password', 'role' => 'buyer',
            'phone' => '085678901234', 'address' => 'Jl. Dago No. 5', 'destination_id' => 1004, 'destination_label' => 'Coblong, Bandung, Jawa Barat',
        ]);

        $cats = collect(['Makanan & Minuman', 'Fashion', 'Kerajinan', 'Pertanian'])
            ->map(fn ($n) => Category::create(['name' => $n, 'slug' => Str::slug($n)]));

        foreach ([
            ['Keripik Tempe 250g', 18000, 50, 300, 0],
            ['Sambal Pecel Botol', 25000, 30, 400, 0],
            ['Tas Anyaman Pandan', 85000, 12, 600, 2],
            ['Batik Tulis Sidoarjo', 220000, 5, 500, 1],
        ] as [$name, $price, $stock, $weight, $cat]) {
            Product::create([
                'seller_id' => $seller->id, 'category_id' => $cats[$cat]->id, 'name' => $name,
                'description' => "Produk UMKM lokal: $name.", 'price' => $price, 'stock' => $stock, 'weight' => $weight,
            ]);
        }
    }
}