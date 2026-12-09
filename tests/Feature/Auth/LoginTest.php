<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function ensureProductTablesExist(): void
    {
        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('sku')->unique();
                $table->string('barcode')->index();
                $table->string('name');
                $table->string('category_slug')->index();
                $table->string('category_name');
                $table->string('thumbnail_url')->nullable();
                $table->integer('stock_pcs')->default(0);
                $table->string('stock_pack_label')->default('0 Dus');
                $table->unsignedBigInteger('cost_price')->default(0);
                $table->unsignedBigInteger('retail_price');
                $table->string('unit', 20)->default('pcs');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_price_tiers')) {
            Schema::create('product_price_tiers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->integer('min_qty');
                $table->string('tier_note')->nullable();
                $table->unsignedBigInteger('wholesale_price');
                $table->timestamps();
            });
        }
    }

    public function test_login_page_renders_with_warungku_ui_elements(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200)
            ->assertSee('Warung')
            ->assertSee('Ku')
            ->assertSee('v2.4')
            ->assertSee('Sistem Kasir &amp; Manajemen Toko', false)
            ->assertSee('Alamat Email')
            ->assertSee('Kata Sandi')
            ->assertSee('Ingat saya')
            ->assertSee('Lupa Kata Sandi?')
            ->assertSee('Masuk ke Sistem')
            ->assertSee('PILIH AKUN DEMO CEPAT')
            ->assertSee('kasir@warungku.id')
            ->assertSee('admin@warungku.id')
            ->assertSee('Sandi default:')
            ->assertSee('123456')
            ->assertSee('Koneksi Terenkripsi SSL 256-bit')
            ->assertSee('Aktif')
            ->assertSee('Made with Merah Putih');
    }

    public function test_login_validation_requires_email_and_password(): void
    {
        $response = $this->from(route('login'))->post(route('login'), [
            'email' => '',
            'password' => '',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_admin_login_redirects_to_admin_dashboard_and_allows_access_to_admin_pages(): void
    {
        $this->ensureProductTablesExist();

        $admin = User::factory()->admin()->create([
            'email' => 'admin@warungku.com',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@warungku.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        // Admin dapat membuka dashboard admin dan melihat menu navigasi ke produk & kelola staff
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('produk.index'), false)
            ->assertSee(route('admin.users.index'), false);

        // Admin dapat membuka halaman kelola produk dan menavigasi antar halaman admin
        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('admin.users.index'), false);

        // Admin dapat membuka halaman kelola staff/user dan menavigasi antar halaman admin
        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('produk.index'), false);
    }

    public function test_regular_user_cannot_access_admin_pages_after_login(): void
    {
        $user = User::factory()->create([
            'email' => 'kasir@warungku.com',
            'password' => Hash::make('kasir123'),
            'role' => 'user',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'kasir@warungku.com',
            'password' => 'kasir123',
        ]);

        $response->assertRedirect(route('pos.index'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('pos.index'))->assertOk();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('produk.index'))->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_and_intended_admin_page_is_preserved(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('produk.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));

        $admin = User::factory()->admin()->create([
            'email' => 'admin@warungku.com',
            'password' => Hash::make('admin123'),
        ]);

        $loginResponse = $this->post(route('login'), [
            'email' => 'admin@warungku.com',
            'password' => 'admin123',
        ]);

        $loginResponse->assertRedirect(route('admin.users.index'));
    }
}
