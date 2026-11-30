<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    /**
     * Menampilkan halaman Kelola Pengguna Sistem & Staf WarungKu.
     */
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $role = $request->string('role')->toString() ?: 'all';
        if (! in_array($role, ['all', 'kasir', 'admin'], true)) {
            $role = 'all';
        }

        $branch = $request->string('branch')->toString() ?: 'all';

        $allUsers = $this->getStaffDataset();
        $branches = $this->getBranches();

        if (! in_array($branch, array_merge(['all'], $branches), true)) {
            $branch = 'all';
        }

        $filteredUsers = array_values(array_filter($allUsers, static function (array $user) use ($search, $role, $branch): bool {
            if ($role === 'kasir' && $user['role_key'] !== 'kasir') {
                return false;
            }
            if ($role === 'admin' && $user['role_key'] !== 'admin') {
                return false;
            }
            if ($branch !== 'all' && $user['branch'] !== $branch) {
                return false;
            }
            if ($search !== '') {
                $haystack = mb_strtolower($user['name'].' '.$user['email'].' '.$user['whatsapp'].' '.$user['staff_code']);
                if (! str_contains($haystack, mb_strtolower($search))) {
                    return false;
                }
            }

            return true;
        }));

        $activeStaffCount = count(array_filter($allUsers, static fn (array $user): bool => $user['status'] === 'Aktif'));
        $cashierCount = count(array_filter($allUsers, static fn (array $user): bool => $user['role_key'] === 'kasir'));
        $adminCount = count(array_filter($allUsers, static fn (array $user): bool => $user['role_key'] === 'admin'));

        return view('admin.users', [
            'currentUser' => [
                'name' => 'Budi Santoso',
                'role' => 'Admin Toko',
                'branch' => 'Cabang Utama - Pasar Baru',
                'initials' => 'BS',
                'avatar_bg' => '#dc2626',
            ],
            'branches' => $branches,
            'users' => $filteredUsers,
            'allUsers' => $allUsers,
            'totalRegistered' => count($allUsers),
            'filters' => [
                'search' => $search,
                'role' => $role,
                'branch' => $branch,
            ],
            'metrics' => [
                'active_staff' => $activeStaffCount,
                'cashier_accounts' => $cashierCount,
                'branch_admins' => $adminCount,
                'active_terminals' => 3,
            ],
            'notifications' => [
                [
                    'title' => 'Login Terminal Kasir #02',
                    'detail' => 'Siti Rahmawati masuk ke POS Pasar Baru',
                    'time' => '5 menit lalu',
                    'type' => 'info',
                ],
                [
                    'title' => 'Verifikasi 2FA Diaktifkan',
                    'detail' => 'Hendra Wijaya memperbarui PIN otorisasi cabang',
                    'time' => '1 jam lalu',
                    'type' => 'security',
                ],
                [
                    'title' => 'Sinkronisasi Shift Selesai',
                    'detail' => 'Semua transaksi Cabang Pasar Kliwon tersinkron',
                    'time' => '3 jam lalu',
                    'type' => 'success',
                ],
            ],
        ]);
    }

    /**
     * Mengunduh ringkasan log akses staf dalam format CSV.
     */
    public function downloadAccessLog(): StreamedResponse
    {
        $filename = 'log-akses-staf-warungku-'.now()->format('Y-m-d').'.csv';
        $staff = $this->getStaffDataset();

        return response()->streamDownload(static function () use ($staff): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'ID Staf',
                'Nama Lengkap',
                'Email Login',
                'Nomor WhatsApp',
                'Role Hak Akses',
                'Cabang Penugasan',
                'Status Akun',
                'Aktivitas Terakhir',
            ]);

            foreach ($staff as $index => $user) {
                fputcsv($handle, [
                    $user['staff_code'],
                    $user['name'],
                    $user['email'],
                    $user['whatsapp'],
                    $user['role_label'],
                    $user['branch'],
                    $user['status'],
                    now()->subMinutes(($index + 1) * 14)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Daftar cabang toko WarungKu.
     *
     * @return list<string>
     */
    private function getBranches(): array
    {
        return [
            'Cabang Utama - Pasar Baru',
            'Cabang Pasar Kliwon',
        ];
    }

    /**
     * Dataset awal staf & pengguna sistem WarungKu.
     *
     * @return list<array<string, mixed>>
     */
    private function getStaffDataset(): array
    {
        return [
            [
                'id' => 1,
                'staff_code' => 'STF-001',
                'name' => 'Budi Santoso',
                'joined_at' => 'Mei 2023',
                'email' => 'budi.s@warungku.id',
                'whatsapp' => '+62 812-4455-8901',
                'role_key' => 'admin',
                'role_label' => 'Administrator Cabang',
                'branch' => 'Cabang Utama - Pasar Baru',
                'status' => 'Aktif',
                'initials' => 'BS',
                'avatar_theme' => 'red',
            ],
            [
                'id' => 2,
                'staff_code' => 'STF-004',
                'name' => 'Siti Rahmawati',
                'joined_at' => 'Agu 2023',
                'email' => 'siti.kasir@warungku.id',
                'whatsapp' => '+62 856-7890-1122',
                'role_key' => 'kasir',
                'role_label' => 'Kasir POS',
                'branch' => 'Cabang Utama - Pasar Baru',
                'status' => 'Aktif',
                'initials' => 'SR',
                'avatar_theme' => 'amber',
            ],
            [
                'id' => 3,
                'staff_code' => 'STF-007',
                'name' => 'Agus Kurniawan',
                'joined_at' => 'Des 2023',
                'email' => 'agus.k@warungku.id',
                'whatsapp' => '+62 821-3310-9944',
                'role_key' => 'kasir',
                'role_label' => 'Kasir POS',
                'branch' => 'Cabang Utama - Pasar Baru',
                'status' => 'Aktif',
                'initials' => 'AK',
                'avatar_theme' => 'blue',
            ],
            [
                'id' => 4,
                'staff_code' => 'STF-002',
                'name' => 'Hendra Wijaya',
                'joined_at' => 'Feb 2024',
                'email' => 'hendra.kliwon@warungku.id',
                'whatsapp' => '+62 813-8899-7700',
                'role_key' => 'admin',
                'role_label' => 'Administrator Cabang',
                'branch' => 'Cabang Pasar Kliwon',
                'status' => 'Aktif',
                'initials' => 'HW',
                'avatar_theme' => 'rose',
            ],
            [
                'id' => 5,
                'staff_code' => 'STF-009',
                'name' => 'Dewi Lestari',
                'joined_at' => 'Mar 2024',
                'email' => 'dewi.lestari@warungku.id',
                'whatsapp' => '+62 878-5544-3200',
                'role_key' => 'kasir',
                'role_label' => 'Kasir POS',
                'branch' => 'Cabang Pasar Kliwon',
                'status' => 'Aktif',
                'initials' => 'DL',
                'avatar_theme' => 'emerald',
            ],
            [
                'id' => 6,
                'staff_code' => 'STF-011',
                'name' => 'Rizky Pratama',
                'joined_at' => 'Apr 2024',
                'email' => 'rizky.kasir@warungku.id',
                'whatsapp' => '+62 895-1234-5678',
                'role_key' => 'kasir',
                'role_label' => 'Kasir POS',
                'branch' => 'Cabang Pasar Kliwon',
                'status' => 'Aktif',
                'initials' => 'RP',
                'avatar_theme' => 'indigo',
            ],
        ];
    }
}
