<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin User
        User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // Create Admin User
        User::firstOrCreate(
            ['email' => 'kelompok1@gmail.com'],
            [
                'name' => 'Admin Kelompok 1',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // Create Scanner User
        User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Scanner User',
                'password' => Hash::make('12345678'),
                'role' => 'scanner',
            ]
        );
    }
}
