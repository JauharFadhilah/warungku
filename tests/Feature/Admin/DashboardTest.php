<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_page_renders_all_required_sections_and_metrics(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertStatus(200)
            // 1. Header & Toolbar Kontrol
            ->assertSee('Beranda')
            ->assertSee('Laporan &amp; Analitik', false)
            ->assertSee('Ikhtisar Penjualan Toko')
            ->assertSee('Ringkasan Penjualan &amp; Operasional', false)
            ->assertSee('Kemarin')
            ->assertSee('Hari Ini (24 Okt 2024)')
            ->assertSee('7 Hari Terakhir')
            ->assertSee('Bulan Ini')
            ->assertSee('Perbarui')
            ->assertSee('Kustom Tanggal')
            // 2. Grid 4 Kartu KPI Utama
            ->assertSee('Rp 8.450.000')
            ->assertSee('+14.2% vs target harian')
            ->assertSee('Target: 7.4M')
            ->assertSee('142')
            ->assertSee('Nota Kasir')
            ->assertSee('Rp 59.500')
            ->assertSee('384')
            ->assertSee('Produk Retail')
            ->assertSee('12 SKU Stok Menipis')
            ->assertSee('Restock -&gt;', false)
            ->assertSee('Rp 48.650.000')
            ->assertSee('Harga Pokok Penjualan (HPP)')
            ->assertSee('Margin Sehat 24%')
            // 3. Grafik & Distribusi Pembayaran & Shift
            ->assertSee('Tren Penjualan 7 Hari Terakhir')
            ->assertSee('18 - 24 Okt')
            ->assertSee('Rp 50.850.000')
            ->assertSee('Target 7.0M')
            ->assertSee('Rp 7.264.000')
            ->assertSee('Kamis (Hari Ini)')
            ->assertSee('98.4% Nota Sah')
            ->assertSee('Distribusi Pembayaran')
            ->assertSee('52%')
            ->assertSee('38%')
            ->assertSee('10%')
            ->assertSee('Budi Santoso')
            ->assertSee('KASIR 01')
            ->assertSee('Shift Pagi (07:30 - 16:00 WIB)')
            ->assertSee('1m 24s')
            // 4. Tabel Riwayat Transaksi Terkini
            ->assertSee('Riwayat Transaksi Terkini')
            ->assertSee('Semua Mesin POS')
            ->assertSee('Export Excel')
            ->assertSee('Export PDF')
            ->assertSee('#TRX-20241024-006')
            ->assertSee('Ani Permata')
            ->assertSee('Debit BCA')
            ->assertSee('Lunas')
            ->assertSee('14:48:12')
            ->assertSee('Baris per halaman:');
    }

    public function test_dashboard_supports_period_and_search_filters(): void
    {
        $response = $this->get(route('dashboard', [
            'period' => '7days',
            'search' => 'Ani Permata',
        ]));

        $response->assertStatus(200)
            ->assertSee('Rp 50.850.000')
            ->assertSee('#TRX-20241024-004')
            ->assertSee('#TRX-20241024-002')
            ->assertDontSee('#TRX-20241024-006');
    }
}
