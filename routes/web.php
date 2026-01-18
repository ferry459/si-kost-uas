<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Halaman awal langsung ke Login saja
Route::get('/', function () {
    return redirect('/login');
});

// Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

// GANTI bagian route dashboard menjadi seperti ini:
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kamars', \App\Http\Controllers\KamarController::class);
    Route::resource('penghunis', \App\Http\Controllers\PenghuniController::class)->except(['show', 'edit', 'update']);
    Route::resource('transaksi', \App\Http\Controllers\PembayaranController::class);
});
