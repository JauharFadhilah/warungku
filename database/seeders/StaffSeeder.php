<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Seed data awal staf & pengguna sistem WarungKu.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('123456');

        $staffList = [
            [
                'staff_code' => 'STF-001',
                'name' => 'Budi Santoso',
                'email' => 'budi.s@warungku.id',
                'whatsapp' => '+62 812-4455-8901',
                'password' => $defaultPassword,
                'role' => 'admin',
                'branch' => 'Cabang Utama - Pasar Baru',
                'status' => 'Aktif',
                'joined_at' => 'Mei 2023',
                'avatar_theme' => 'red',
            ],
            [
                'staff_code' => 'STF-004',
                'name' => 'Siti Rahmawati',
                'email' => 'siti.kasir@warungku.id',
                'whatsapp' => '+62 856-7890-1122',
                'password' => $defaultPassword,
                'role' => 'user',
                'branch' => 'Cabang Utama - Pasar Baru',
                'status' => 'Aktif',
                'joined_at' => 'Agu 2023',
                'avatar_theme' => 'amber',
            ],
            [
                'staff_code' => 'STF-007',
                'name' => 'Agus Kurniawan',
                'email' => 'agus.k@warungku.id',
                'whatsapp' => '+62 821-3310-9944',
                'password' => $defaultPassword,
                'role' => 'user',
                'branch' => 'Cabang Utama - Pasar Baru',
                'status' => 'Aktif',
                'joined_at' => 'Des 2023',
                'avatar_theme' => 'blue',
            ],
            [
                'staff_code' => 'STF-002',
                'name' => 'Hendra Wijaya',
                'email' => 'hendra.kliwon@warungku.id',
                'whatsapp' => '+62 813-8899-7700',
                'password' => $defaultPassword,
                'role' => 'admin',
                'branch' => 'Cabang Pasar Kliwon',
                'status' => 'Aktif',
                'joined_at' => 'Feb 2024',
                'avatar_theme' => 'rose',
            ],
            [
                'staff_code' => 'STF-009',
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@warungku.id',
                'whatsapp' => '+62 878-5544-3200',
                'password' => $defaultPassword,
                'role' => 'user',
                'branch' => 'Cabang Pasar Kliwon',
                'status' => 'Aktif',
                'joined_at' => 'Mar 2024',
                'avatar_theme' => 'emerald',
            ],
            [
                'staff_code' => 'STF-011',
                'name' => 'Rizky Pratama',
                'email' => 'rizky.kasir@warungku.id',
                'whatsapp' => '+62 895-1234-5678',
                'password' => $defaultPassword,
                'role' => 'user',
                'branch' => 'Cabang Pasar Kliwon',
                'status' => 'Aktif',
                'joined_at' => 'Apr 2024',
                'avatar_theme' => 'indigo',
            ],
        ];

        foreach ($staffList as $staff) {
            User::firstOrCreate(
                ['email' => $staff['email']],
                $staff
            );
        }
    }
}
