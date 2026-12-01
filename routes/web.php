<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\PosController;

// Halaman Utama diarahkan langsung ke daftar produk atau dashboard
Route::get('/', function () {
    return redirect()->route('admin.products.index');
});

// Alias route dashboard agar referensi route('dashboard') tetap berjalan
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Rute Khusus Admin (Manajemen Produk & User)
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Produk & Grosir
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Manajemen User
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/access-log', [UserController::class, 'accessLog'])->name('users.access-log');
});

//krisna
Route::get('/admin/pos', [PosController::class, 'index'])->name('admin.pos.index');
Route::post('/admin/pos/checkout', [PosController::class, 'checkout'])->name('admin.pos.checkout');
