<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;

class UserManagementTest extends TestCase
{
    public function test_user_management_page_renders_with_all_required_ui_sections(): void
    {
        $response = $this->get(route('admin.users.index'));

        $response->assertStatus(200)
            ->assertSee('Warung')
            ->assertSee('Ku')
            ->assertSee('Lumbung Nimas')
            ->assertSee('Dashboard')
            ->assertSee('Produk &amp; Grosir', false)
            ->assertSee('Kelola User')
            ->assertSee('Halaman Kasir')
            ->assertSee('Cabang Utama - Pasar Baru')
            ->assertSee('Budi Santoso')
            ->assertSee('Admin Toko')
            ->assertSee('Keluar (Logout)')
            ->assertSee('AKSES &amp; KEAMANAN KASIR POS', false)
            ->assertSee('Kelola Pengguna Sistem &amp; Staf', false)
            ->assertSee('Atur otorisasi kasir, penempatan cabang toko, dan keamanan login staf WarungKu secara terpusat.')
            ->assertSee('Unduh Log Akses')
            ->assertSee('+ Tambah Staf Baru')
            ->assertSee('TOTAL STAF AKTIF')
            ->assertSee('100% verifikasi identitas toko')
            ->assertSee('AKUN KASIR POS')
            ->assertSee('Sesi Kasir: 3 Terminal Aktif')
            ->assertSee('ADMINISTRATOR CABANG')
            ->assertSee('Akses penuh laporan &amp; gudang', false)
            ->assertSee('Cari nama, email, WhatsApp...')
            ->assertSee('Semua Peran')
            ->assertSee('Kasir POS')
            ->assertSee('Admin Cabang')
            ->assertSee('Semua Cabang Toko')
            ->assertSee('NAMA LENGKAP &amp; PROFIL', false)
            ->assertSee('KONTAK LOGIN &amp; WA', false)
            ->assertSee('ROLE HAK AKSES')
            ->assertSee('CABANG PENUGASAN')
            ->assertSee('STATUS')
            ->assertSee('AKSI')
            ->assertSee('STF-001')
            ->assertSee('budi.s@warungku.id')
            ->assertSee('+62 812-4455-8901')
            ->assertSee('Siti Rahmawati')
            ->assertSee('Agus Kurniawan')
            ->assertSee('Hendra Wijaya')
            ->assertSee('Dewi Lestari')
            ->assertSee('Rizky Pratama')
            ->assertSee('Cabang Pasar Kliwon')
            ->assertSee('Sebelumnya')
            ->assertSee('Selanjutnya')
            ->assertSee('pengguna terdaftar')
            ->assertSee('WarungKu Retail &amp; POS Suite', false)
            ->assertSee('Tersinkronisasi Online');
    }

    public function test_users_alias_route_also_renders_successfully(): void
    {
        $response = $this->get(route('users.index'));

        $response->assertStatus(200)
            ->assertSee('Kelola Pengguna Sistem &amp; Staf', false);
    }

    public function test_server_side_role_branch_and_search_filters_work(): void
    {
        $response = $this->get(route('admin.users.index', [
            'role' => 'admin',
            'branch' => 'Cabang Pasar Kliwon',
            'search' => 'Hendra',
        ]));

        $response->assertStatus(200)
            ->assertSee('Hendra Wijaya')
            ->assertSee('hendra.kliwon@warungku.id')
            ->assertDontSee('siti.kasir@warungku.id');
    }

    public function test_access_log_csv_download_returns_valid_csv_stream(): void
    {
        $response = $this->get(route('admin.users.access-log'));

        $response->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('STF-001', $csv);
        $this->assertStringContainsString('budi.s@warungku.id', $csv);
    }
}
