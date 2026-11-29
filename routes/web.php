<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// Route::middleware('guest')->group(function () {
//     Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
//     Route::post('/login', [LoginController::class, 'login']);
// });

// Route::post('/logout', [LoginController::class, 'logout'])
//     ->middleware('auth')
//     ->name('logout');
