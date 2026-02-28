<?php

namespace Database\Seeders;

use App\Models\StockMovement;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $users = User::all();

        foreach ($products as $product) {
            // Initial stock entry
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $product->stock,
                'unit_price' => $product->price * 0.7, // assume 30% margin
                'notes' => 'Initial stock',
                'user_id' => $users->random()->id,
            ]);

            // Add some random movements
            for ($i = 0; $i < rand(2, 5); $i++) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => rand(0, 1) ? 'in' : 'out',
                    'quantity' => rand(5, 50),
                    'unit_price' => $product->price * 0.7,
                    'notes' => 'Stock movement',
                    'user_id' => $users->random()->id,
                    'created_at' => now()->subDays(rand(1, 20)),
                ]);
            }
        }
    }
}
