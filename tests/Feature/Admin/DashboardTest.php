<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\PosProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_starts_empty_and_displays_logged_in_account_before_pos_transactions(): void
    {
        $this->seed(PosProductSeeder::class);

        $admin = User::factory()->admin()->create([
            'name' => 'Dewi Owner',
            'role' => 'admin',
            'branch' => 'Cabang Utama - Pasar Baru',
            'status' => 'aktif',
        ]);

        $expectedInventoryValue = (float) Product::query()
            ->where('status', 'aktif')
            ->selectRaw('COALESCE(SUM(buy_price * stock_qty), 0) as total')
            ->value('total');

        $formattedInventory = 'Rp ' . number_format($expectedInventoryValue, 0, ',', '.');

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200)
            ->assertSee('Ringkasan Penjualan &amp; Operasional', false)
            ->assertSee('Omzet Hari Ini')
            ->assertSee('Rp 0')
            ->assertSee('Belum ada transaksi')
            ->assertSee('Nota Kasir')
            ->assertSee('9')
            ->assertSee('Produk Retail')
            ->assertSee('0 unit terjual (0 SKU)')
            ->assertSee('0 SKU Stok Menipis')
            ->assertSee($formattedInventory)
            ->assertSee('HPP Terjual: Rp 0')
            ->assertSee('Margin 0%')
            ->assertSee('Total: 0 Trx')
            ->assertSee('0% Nota Sah')
            ->assertSee('Dewi Owner')
            ->assertSee('Menunggu input nota')
            ->assertSee('Belum ada riwayat transaksi. Transaksi kasir POS akan muncul di sini setelah ada pembayaran.')
            ->assertDontSee('#TRX-20241024-006')
            ->assertDontSee('Ani Permata')
            ->assertDontSee('Budi Santoso');
    }

    public function test_dashboard_correlates_all_metrics_with_pos_transactions_and_logged_in_user(): void
    {
        $this->seed(PosProductSeeder::class);

        $admin = User::factory()->admin()->create([
            'name' => 'Admin Pemilik',
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $kasir = User::where('email', 'kasir@warungku.id')->firstOrFail();

        $bimoli = Product::where('sku', 'BRG-001')->firstOrFail(); // buy 32000, retail 38500
        $beras = Product::where('sku', 'BRG-002')->firstOrFail();  // buy 65000, retail 74000

        $initialInventoryValue = (float) Product::query()
            ->where('status', 'aktif')
            ->selectRaw('COALESCE(SUM(buy_price * stock_qty), 0) as total')
            ->value('total');

        // Transaksi 1 oleh Kasir (Tunai): 2 x 38.500 = 77.000 (HPP 64.000)
        $tx1 = $this->actingAs($kasir)->postJson(route('pos.store'), [
            'payment_method' => 'cash',
            'cash_amount' => 100000,
            'items' => [
                ['product_id' => $bimoli->id, 'qty' => 2],
            ],
        ]);
        $tx1->assertCreated();
        $invoice1 = $tx1->json('transaction.invoice_number');

        // Transaksi 2 oleh Admin Login (QRIS): 1 x 74.000 = 74.000 (HPP 65.000)
        $tx2 = $this->actingAs($admin)->postJson(route('pos.store'), [
            'payment_method' => 'qris',
            'items' => [
                ['product_id' => $beras->id, 'qty' => 1],
            ],
        ]);
        $tx2->assertCreated();
        $invoice2 = $tx2->json('transaction.invoice_number');

        $expectedInventoryAfter = $initialInventoryValue - (2 * 32000) - (1 * 65000);
        $formattedInventoryAfter = 'Rp ' . number_format($expectedInventoryAfter, 0, ',', '.');

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200)
            // Omzet & Total Transaksi berkorelasi (77.000 + 74.000 = 151.000, rata-rata 75.500)
            ->assertSee('Rp 151.000')
            ->assertSee('Rp 75.500')
            // Katalog & Inventaris berkorelasi dengan stok yang terpotong & HPP terjual
            ->assertSee('3 unit terjual (2 SKU)')
            ->assertSee($formattedInventoryAfter)
            ->assertSee('HPP Terjual: Rp 129.000')
            ->assertSee('Margin 15%')
            // Distribusi Pembayaran berkorelasi: QRIS 49% (74.000), Tunai 51% (77.000)
            ->assertSee('Total: 2 Trx')
            ->assertSee('49%')
            ->assertSee('51%')
            ->assertSee('Rp 74.000')
            ->assertSee('Rp 77.000')
            // Grafik berkorelasi
            ->assertSee('100% Nota Sah')
            // Akun yang login ditampilkan sebagai pemroses nota (1 nota oleh Admin Pemilik dari 2 total)
            ->assertSee('Admin Pemilik')
            ->assertSee('1 nota berhasil diproses')
            // Riwayat Transaksi menampilkan kedua transaksi
            ->assertSee($invoice1)
            ->assertSee($invoice2)
            ->assertSee('Siti Kasir');
    }

    public function test_dashboard_supports_period_search_and_per_page_pagination(): void
    {
        $this->seed(PosProductSeeder::class);

        $admin = User::factory()->admin()->create([
            'name' => 'Admin Toko',
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $kasir = User::where('email', 'kasir@warungku.id')->firstOrFail();
        $product = Product::where('sku', 'BRG-001')->firstOrFail();

        $invoices = [];
        for ($i = 0; $i < 6; $i++) {
            $posResponse = $this->actingAs($kasir)->postJson(route('pos.store'), [
                'payment_method' => $i % 2 === 0 ? 'cash' : 'qris',
                'cash_amount' => 100000,
                'items' => [
                    ['product_id' => $product->id, 'qty' => 1],
                ],
            ]);
            $posResponse->assertCreated();
            $invoices[] = $posResponse->json('transaction.invoice_number');
        }

        // Halaman 1 dengan per_page=5 menampilkan 5 transaksi terbaru (index 5..1), menyembunyikan yang paling lama (index 0)
        $pageOne = $this->actingAs($admin)->get(route('dashboard', ['per_page' => 5, 'page' => 1]));
        $pageOne->assertOk()
            ->assertSee($invoices[5])
            ->assertSee('1 - 5')
            ->assertDontSee($invoices[0]);

        // Halaman 2 menampilkan transaksi ke-6 (paling lama)
        $pageTwo = $this->actingAs($admin)->get(route('dashboard', ['per_page' => 5, 'page' => 2]));
        $pageTwo->assertOk()
            ->assertSee('6 - 6')
            ->assertSee($invoices[0])
            ->assertDontSee($invoices[5]);

        // Filter search berdasarkan invoice spesifik
        $searchResponse = $this->actingAs($admin)->get(route('dashboard', [
            'period' => '7days',
            'search' => $invoices[2],
        ]));
        $searchResponse->assertOk()
            ->assertSee($invoices[2])
            ->assertDontSee($invoices[5]);

        // Filter periode kemarin tidak menampilkan transaksi hari ini
        $yesterdayResponse = $this->actingAs($admin)->get(route('dashboard', ['period' => 'yesterday']));
        $yesterdayResponse->assertOk()
            ->assertSee('Omzet Kemarin')
            ->assertSee('Rp 0')
            ->assertDontSee($invoices[5]);

        // Pastikan total transaksi di DB memang 6
        $this->assertSame(6, Transaction::count());
    }
}
