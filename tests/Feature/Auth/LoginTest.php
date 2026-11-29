<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class LoginTest extends TestCase
{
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
}
