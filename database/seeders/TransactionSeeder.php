<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $customers = Customer::all();
        $products = Product::all();
        $paymentMethods = ['cash', 'credit_card', 'debit_card', 'mobile_payment'];

        for ($i = 0; $i < 10; $i++) {
            $totalAmount = 0;
            $itemCount = rand(1, 5);

            $transaction = Transaction::create([
                'user_id' => $users->random()->id,
                'customer_id' => $customers->random()->id,
                'transaction_number' => Str::upper('TRX-' . Str::random(8)),
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'subtotal' => 0,
                'tax' => 0,
                'discount' => 0,
                'total' => 0,
                'amount_paid' => 0,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Transaksi test',
            ]);

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 5);
                $lineTotal = $product->price * $quantity;
                $totalAmount += $lineTotal;

                $transaction->details()->create([
                    'product_id' => $product->id,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'total' => $lineTotal,
                ]);
            }

            $transaction->update([
                'subtotal' => $totalAmount,
                'total' => $totalAmount,
                'amount_paid' => $totalAmount,
            ]);
        }
    }
}
