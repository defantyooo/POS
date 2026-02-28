<?php

namespace Database\Seeders;

use App\Models\Discount;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();

        $discounts = [
            [
                'name' => 'Diskon Awal Tahun',
                'description' => 'Diskon spesial untuk produk pilihan',
                'type' => 'percentage',
                'value' => 15,
                'product_id' => $products->random()->id,
                'start_date' => now()->startOfMonth(),
                'end_date' => now()->addDays(30),
                'is_active' => true,
            ],
            [
                'name' => 'Promo Valentine',
                'description' => 'Diskon khusus untuk couple',
                'type' => 'fixed',
                'value' => 25000,
                'product_id' => $products->random()->id,
                'start_date' => now(),
                'end_date' => now()->addDays(14),
                'is_active' => true,
            ],
            [
                'name' => 'Flash Sale',
                'description' => 'Diskon kilat untuk stok terbatas',
                'type' => 'percentage',
                'value' => 20,
                'product_id' => $products->random()->id,
                'start_date' => now(),
                'end_date' => now()->addHours(6),
                'is_active' => true,
            ],
            [
                'name' => 'Member Spesial',
                'description' => 'Diskon untuk member setia',
                'type' => 'percentage',
                'value' => 10,
                'product_id' => null,
                'start_date' => now()->subDays(10),
                'end_date' => now()->addDays(30),
                'is_active' => true,
            ],
        ];

        foreach ($discounts as $discount) {
            Discount::create($discount);
        }
    }
}
