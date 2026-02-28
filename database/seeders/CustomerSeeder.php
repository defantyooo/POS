<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 123',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '12345',
                'customer_type' => 'regular',
                'is_active' => true,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@example.com',
                'phone' => '082345678901',
                'address' => 'Jl. Ahmad Yani No. 456',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40123',
                'customer_type' => 'vip',
                'is_active' => true,
            ],
            [
                'name' => 'Rudi Hartono',
                'email' => 'rudi@example.com',
                'phone' => '083456789012',
                'address' => 'Jl. Sudirman No. 789',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60123',
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
            [
                'name' => 'Rina Wijaya',
                'email' => 'rina@example.com',
                'phone' => '084567890123',
                'address' => 'Jl. Gatot Subroto No. 321',
                'city' => 'Medan',
                'province' => 'Sumatera Utara',
                'postal_code' => '20123',
                'customer_type' => 'regular',
                'is_active' => true,
            ],
            [
                'name' => 'Ahmad Syaiful',
                'email' => 'ahmad@example.com',
                'phone' => '085678901234',
                'address' => 'Jl. Diponegoro No. 654',
                'city' => 'Yogyakarta',
                'province' => 'DI Yogyakarta',
                'postal_code' => '55123',
                'customer_type' => 'regular',
                'is_active' => true,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
