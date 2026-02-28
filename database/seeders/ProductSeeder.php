<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['product_name' => 'Nasi Goreng', 'price' => 25000, 'stock' => 100],
            ['product_name' => 'Mie Ayam', 'price' => 20000, 'stock' => 150],
            ['product_name' => 'Ayam Goreng', 'price' => 35000, 'stock' => 80],
            ['product_name' => 'Es Teh Manis', 'price' => 5000, 'stock' => 200],
            ['product_name' => 'Air Mineral', 'price' => 3000, 'stock' => 300],
            ['product_name' => 'Kopi Hitam', 'price' => 8000, 'stock' => 120],
            ['product_name' => 'Sepatu Olahraga', 'price' => 150000, 'stock' => 40],
            ['product_name' => 'Kaos Putih', 'price' => 45000, 'stock' => 60],
            ['product_name' => 'Celana Jeans', 'price' => 120000, 'stock' => 50],
            ['product_name' => 'Lampu LED', 'price' => 85000, 'stock' => 30],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
