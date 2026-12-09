<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProdukController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', function (Request $request) {
    if ($request->user()) {
        return $request->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pos.index');
    }

    return redirect()->route('login');
})->name('home');

// Penyajian file upload publik (produk & foto staf) tanpa bergantung pada symlink public/storage
// Middleware session/cookie dilewati agar pemuatan banyak gambar sekaligus tidak membebani koneksi database
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->withoutMiddleware([
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        ShareErrorsFromSession::class,
        ValidateCsrfToken::class,
    ])
    ->name('media.show');

//login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

//halaman khusus admin (dashboard admin, kelola produk, dan kelola staff/user)
Route::middleware(['auth', 'admin'])->group(function () {
    //halaman dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    //halaman kelola produk
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{product}/edit', [ProdukController::class, 'index'])->name('produk.edit');
    Route::put('/produk/{product}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{product}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::get('/produk/export', [ProdukController::class, 'export'])->name('produk.export');

    //halaman kelola user / staff
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::patch('/admin/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('admin.users.reset-password');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/admin/users/access-log', [UserController::class, 'downloadAccessLog'])->name('admin.users.access-log');
});

// Halaman Transaksi Kasir POS (dapat diakses oleh Admin maupun Kasir)
Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::get('/kasir/transaksi', [PosController::class, 'index'])->name('pos.index');
    Route::post('/kasir/transaksi/store', [PosController::class, 'store'])->name('pos.store');
    Route::get('/kasir/transaksi/sync', [PosController::class, 'sync'])->name('pos.sync');
});
