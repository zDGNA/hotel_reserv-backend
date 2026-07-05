<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@hotel.app'],
            [
                'name'     => 'Admin Hotel',
                'phone'    => '081200000001',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        // Kasir
        User::updateOrCreate(
            ['email' => 'kasir@hotel.app'],
            [
                'name'     => 'Kasir Hotel',
                'phone'    => '081200000002',
                'password' => Hash::make('kasir123'),
                'role'     => 'cashier',
            ]
        );

        // Guest untuk testing Flutter
        User::updateOrCreate(
            ['email' => 'guest@hotel.app'],
            [
                'name'     => 'John Doe',
                'phone'    => '08123456789',
                'password' => Hash::make('guest123'),
                'role'     => 'guest',
            ]
        );
    }
}
