<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'description' => 'Administrator System'],
            ['name' => 'kasir', 'description' => 'Kasir/Cashier'],
            ['name' => 'manager', 'description' => 'Manager Toko'],
            ['name' => 'staff', 'description' => 'Staff Umum'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
