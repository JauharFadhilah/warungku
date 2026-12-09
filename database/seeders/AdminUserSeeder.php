<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@warungku.com'],
            [
                'staff_code' => 'ADM-001',
                'name' => 'Administrator',
                'whatsapp' => '+62 811-0000-0001',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'branch' => 'Cabang Utama - Pasar Baru',
                'status' => 'Aktif',
                'joined_at' => 'Mei 2023',
                'avatar_theme' => 'red',
            ]
        );
    }
}