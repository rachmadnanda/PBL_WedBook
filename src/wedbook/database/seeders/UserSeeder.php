<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Event;
use App\Models\EventScanner;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin Kelompok 1',
            'email' => 'kelompok1@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // Create Scanner User
        $scanner = User::create([
            'name' => 'Scanner User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'scanner',
        ]);
    }
}
