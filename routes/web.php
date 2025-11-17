<?php
// FILE: routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuTamuController;
use App\Http\Controllers\AuthController; // Pastikan menggunakan nama controller yang benar
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GuestbookController;

// 1. Tambahkan route GET untuk '/bukutamu' yang mengarah ke index()
Route::get('/bukutamu', [BukuTamuController::class, 'index'])->name('bukutamu.index'); 

// Pertahankan route ini untuk homepage (opsional)
Route::get('/', [BukuTamuController::class, 'index']); 

// Route POST untuk memproses data dari form (sudah benar)
Route::post('/bukutamu', [BukuTamuController::class, 'store'])->name('bukutamu.store');



// Route untuk menampilkan form login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Route untuk memproses login
Route::post('/login', [AuthController::class, 'login']);

// Route untuk logout (akan kita gunakan nanti)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route yang memerlukan otentikasi (contoh: Dashboard)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // ... route lain yang memerlukan login

Route::middleware(['auth'])->group(function () {
 Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

 // Nama rute: 'pengguna.index'
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');

    Route::get('/guestbooks/export/excel', [GuestbookController::class, 'exportExcel'])->name('guestbooks.export.excel');

});
});