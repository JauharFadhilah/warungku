<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\StaffSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_management_page_renders_with_database_users_and_photo_inputs(): void
    {
        $this->seed(StaffSeeder::class);
        $admin = User::where('email', 'budi.s@warungku.id')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertStatus(200)
            ->assertSee('Warung')
            ->assertSee('Ku')
            ->assertSee('Retail &amp; POS', false)
            ->assertSee('Dashboard')
            ->assertSee('Produk &amp; Grosir', false)
            ->assertSee('Kelola User')
            ->assertSee('Halaman Kasir')
            ->assertSee('Cabang Utama - Pasar Baru')
            ->assertSee('Budi Santoso')
            ->assertSee('Admin Toko')
            ->assertSee('Keluar')
            ->assertSee('AKSES &amp; KEAMANAN KASIR POS', false)
            ->assertSee('Kelola Pengguna Sistem &amp; Staf', false)
            ->assertSee('Unduh Log Akses')
            ->assertSee('+ Tambah Staf Baru')
            ->assertSee('TOTAL STAF AKTIF')
            ->assertSee('AKUN KASIR POS')
            ->assertSee('Sesi Kasir: 3 Terminal Aktif')
            ->assertSee('ADMINISTRATOR CABANG')
            ->assertSee('Cari nama, email, WhatsApp...')
            ->assertSee('Semua Peran')
            ->assertSee('Kasir POS')
            ->assertSee('Admin Cabang')
            ->assertSee('Semua Cabang Toko')
            ->assertSee('Foto Profil Staf')
            ->assertSee('name="photo"', false)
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
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertStatus(200)
            ->assertSee('Kelola Pengguna Sistem &amp; Staf', false);
    }

    public function test_server_side_role_branch_and_search_filters_work(): void
    {
        $this->seed(StaffSeeder::class);
        $admin = User::where('email', 'budi.s@warungku.id')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.users.index', [
            'role' => 'admin',
            'branch' => 'Cabang Pasar Kliwon',
            'search' => 'Hendra',
        ]));

        $response->assertStatus(200)
            ->assertSee('Hendra Wijaya')
            ->assertSee('hendra.kliwon@warungku.id')
            ->assertDontSee('siti.kasir@warungku.id');
    }

    public function test_admin_can_create_staff_with_photo_in_database(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $photo = UploadedFile::fake()->image('rina.jpg', 200, 200);

        $response = $this->actingAs($admin)->postJson(route('admin.users.store'), [
            'name' => 'Rina Marlina',
            'staff_code' => 'STF-015',
            'email' => 'rina@warungku.id',
            'whatsapp' => '+62 812-9988-7766',
            'role' => 'kasir',
            'branch' => 'Cabang Utama - Pasar Baru',
            'status' => 'Aktif',
            'password' => 'rahasia123',
            'photo' => $photo,
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.name', 'Rina Marlina')
            ->assertJsonPath('user.staff_code', 'STF-015')
            ->assertJsonPath('user.role_key', 'kasir');

        $createdUser = User::where('email', 'rina@warungku.id')->firstOrFail();
        $this->assertSame('user', $createdUser->role);
        $this->assertNotNull($createdUser->photo);
        Storage::disk('public')->assertExists($createdUser->photo);
    }

    public function test_admin_can_update_staff_and_replace_or_remove_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $oldPhoto = UploadedFile::fake()->image('old.jpg')->store('staff-photos', 'public');

        $staff = User::factory()->create([
            'staff_code' => 'STF-020',
            'name' => 'Andi Lama',
            'email' => 'andi@warungku.id',
            'role' => 'user',
            'photo' => $oldPhoto,
        ]);

        $newPhoto = UploadedFile::fake()->image('new.png', 200, 200);

        $updateResponse = $this->actingAs($admin)->postJson(route('admin.users.update', $staff), [
            '_method' => 'PUT',
            'name' => 'Andi Baru',
            'staff_code' => 'STF-020',
            'email' => 'andi@warungku.id',
            'whatsapp' => '+62 813-1122-3344',
            'role' => 'admin',
            'branch' => 'Cabang Pasar Kliwon',
            'status' => 'Nonaktif',
            'photo' => $newPhoto,
        ]);

        $updateResponse->assertOk()
            ->assertJsonPath('user.name', 'Andi Baru')
            ->assertJsonPath('user.role_key', 'admin')
            ->assertJsonPath('user.status', 'Nonaktif');

        $staff->refresh();
        $this->assertSame('admin', $staff->role);
        $this->assertNotSame($oldPhoto, $staff->photo);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($staff->photo);

        $storedNewPhoto = $staff->photo;
        $removeResponse = $this->actingAs($admin)->postJson(route('admin.users.update', $staff), [
            '_method' => 'PUT',
            'name' => 'Andi Baru',
            'staff_code' => 'STF-020',
            'email' => 'andi@warungku.id',
            'whatsapp' => '+62 813-1122-3344',
            'role' => 'admin',
            'branch' => 'Cabang Pasar Kliwon',
            'status' => 'Aktif',
            'remove_photo' => '1',
        ]);

        $removeResponse->assertOk()
            ->assertJsonPath('user.photo_url', null)
            ->assertJsonPath('user.status', 'Aktif');

        $staff->refresh();
        $this->assertTrue($staff->isActive());
        $this->assertSame('Aktif', $staff->statusLabel());
        $this->assertNull($staff->photo);
        Storage::disk('public')->assertMissing($storedNewPhoto);
    }

    public function test_admin_can_reset_password_and_delete_other_staff(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $photoPath = UploadedFile::fake()->image('target.jpg')->store('staff-photos', 'public');
        $staff = User::factory()->create([
            'name' => 'Staf Hapus',
            'email' => 'hapus@warungku.id',
            'photo' => $photoPath,
        ]);

        $resetResponse = $this->actingAs($admin)->patchJson(route('admin.users.reset-password', $staff), [
            'password' => 'Baru#2026',
        ]);
        $resetResponse->assertOk();
        $staff->refresh();
        $this->assertTrue(Hash::check('Baru#2026', $staff->password));

        $selfDeleteResponse = $this->actingAs($admin)->deleteJson(route('admin.users.destroy', $admin));
        $selfDeleteResponse->assertStatus(422);

        $deleteResponse = $this->actingAs($admin)->deleteJson(route('admin.users.destroy', $staff));
        $deleteResponse->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_access_log_csv_download_returns_valid_csv_stream_from_database(): void
    {
        $this->seed(StaffSeeder::class);
        $admin = User::where('email', 'budi.s@warungku.id')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.users.access-log'));

        $response->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('STF-001', $csv);
        $this->assertStringContainsString('budi.s@warungku.id', $csv);
    }
}
