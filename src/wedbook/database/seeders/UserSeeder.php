<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'kelompok1@gmail.com'],
            [
                'name' => 'Admin Kelompok 1',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // Scanner
        $scanner = User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Scanner User',
                'password' => Hash::make('12345678'),
                'role' => 'scanner',
            ]
        );
    }
}