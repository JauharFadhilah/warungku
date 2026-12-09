<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\PosProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PosTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_redirects_to_pos_after_login_and_cannot_access_admin(): void
    {
        $kasir = User::factory()->create([
            'email' => 'kasir.test@warungku.id',
            'password' => Hash::make('secret123'),
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'kasir.test@warungku.id',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('pos.index'));
        $this->assertAuthenticatedAs($kasir);

        $this->get(route('pos.index'))
            ->assertOk()
            ->assertSee('Halaman Kasir')
            ->assertSee(route('pos.index'), false);

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('produk.index'))->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_can_access_pos_page_and_sees_ui_elements(): void
    {
        $this->seed(PosProductSeeder::class);

        $admin = User::factory()->admin()->create([
            'name' => 'Budi Santoso',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->get(route('pos.index'));

        $response->assertOk()
            ->assertSee('WarungKu POS v2.4')
            ->assertSee('Budi Santoso')
            ->assertSee('Mesin Kasir #01 Siap')
            ->assertSee('Sinkron Data')
            ->assertSee('Ganti Kasir')
            ->assertSee('Pindai barcode atau ketik nama barang... [F2]')
            ->assertSee('Semua Produk')
            ->assertSee('Sembako')
            ->assertSee('Minuman Dingin')
            ->assertSee('Snack &amp; Biskuit', false)
            ->assertSee('Bumbu Dapur')
            ->assertSee('Minyak Goreng Bimoli 2L')
            ->assertSee('Keranjang Belanja')
            ->assertSee('Selesaikan Transaksi &amp; Cetak Struk (F9)', false)
            ->assertSee('Status Sistem: Online (Tersinkronisasi)');
    }

    public function test_pos_store_applies_wholesale_pricing_and_decrements_stock(): void
    {
        $this->seed(PosProductSeeder::class);

        $kasir = User::where('email', 'kasir@warungku.id')->firstOrFail();
        $bimoli = Product::where('sku', 'BRG-001')->firstOrFail(); // retail 38500, min 5 -> 35000, stock 38
        $indomie = Product::where('sku', 'BRG-003')->firstOrFail(); // retail 3100, min 10 -> 2900, stock 140

        // 6 Bimoli (6*35000 = 210000, disc 21000) + 12 Indomie (12*2900 = 34800, disc 2400) = 244800
        $response = $this->actingAs($kasir)->postJson(route('pos.store'), [
            'payment_method' => 'cash',
            'cash_amount' => 300000,
            'items' => [
                ['product_id' => $bimoli->id, 'qty' => 6],
                ['product_id' => $indomie->id, 'qty' => 12],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('transaction.subtotal', 268200)
            ->assertJsonPath('transaction.total_discount', 23400)
            ->assertJsonPath('transaction.grand_total', 244800)
            ->assertJsonPath('transaction.change_amount', 55200);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $kasir->id,
            'grand_total' => 244800,
            'total_discount' => 23400,
            'payment_method' => 'cash',
            'status' => 'lunas',
        ]);

        $tx = Transaction::firstOrFail();
        $this->assertDatabaseHas('transaction_details', [
            'transaction_id' => $tx->id,
            'product_id' => $bimoli->id,
            'price' => 35000,
            'qty' => 6,
            'subtotal' => 210000,
            'discount_amount' => 21000,
        ]);

        $this->assertSame(32, $bimoli->fresh()->stock_qty);
        $this->assertSame(128, $indomie->fresh()->stock_qty);
    }

    public function test_pos_store_rejects_insufficient_stock_or_cash(): void
    {
        $this->seed(PosProductSeeder::class);

        $kasir = User::where('email', 'kasir@warungku.id')->firstOrFail();
        $bimoli = Product::where('sku', 'BRG-001')->firstOrFail();

        // Insufficient cash
        $this->actingAs($kasir)->postJson(route('pos.store'), [
            'payment_method' => 'cash',
            'cash_amount' => 10000,
            'items' => [
                ['product_id' => $bimoli->id, 'qty' => 1],
            ],
        ])->assertStatus(422);

        // Insufficient stock
        $this->actingAs($kasir)->postJson(route('pos.store'), [
            'payment_method' => 'qris',
            'items' => [
                ['product_id' => $bimoli->id, 'qty' => 999],
            ],
        ])->assertStatus(422);
    }
}
