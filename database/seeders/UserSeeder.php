<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'admin',
            ],
            [
                'name' => 'Kasir 1',
                'email' => 'kasir1@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'kasir',
            ],
            [
                'name' => 'Kasir 2',
                'email' => 'kasir2@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'kasir',
            ],
            [
                'name' => 'Manager',
                'email' => 'manager@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'manager',
            ],
            [
                'name' => 'Staff',
                'email' => 'staff@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'staff',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);
            
            $user = User::create($userData);
            $user->roles()->attach(\App\Models\Role::where('name', $role)->first());
        }
    }
}
