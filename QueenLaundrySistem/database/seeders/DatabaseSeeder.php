<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ firstOrCreate: kalau sudah ada skip, kalau belum ada baru insert
        User::firstOrCreate(
            ['email' => 'admin@kinglaundry.com'],
            [
                'name' => 'Admin KingLaundry',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}