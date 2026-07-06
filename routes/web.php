<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanTransaksiController;

// Halaman landing (publik)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);

// ========== SEMUA ROLE (Owner & Karyawan) ==========
Route::post('/cart/add', [DashboardController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [DashboardController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/clear', [DashboardController::class, 'clearCart'])->name('cart.clear');
Route::post('/checkout', [DashboardController::class, 'checkout'])->name('checkout');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Lihat menu (semua role bisa lihat)
Route::get('/kelola-menu', [MenuController::class, 'index'])->name('kelola.menu');

// Laporan transaksi (semua role bisa lihat)
Route::get('/laporan-transaksi', [LaporanTransaksiController::class, 'index'])->name('laporan.transaksi');

// ========== HANYA OWNER ==========
Route::middleware(['role:owner'])->group(function () {
    // Kelola karyawan (CRUD)
    Route::get('/kelola-karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/kelola-karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
    Route::post('/kelola-karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::get('/kelola-karyawan/{id}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/kelola-karyawan/{id}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/kelola-karyawan/{id}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
    Route::get('/karyawan/{id}/aktivitas', [KaryawanController::class, 'aktivitas'])->name('karyawan.aktivitas');

    // Kelola menu (create, edit, update, delete)
    Route::get('/kelola-menu/create', [MenuController::class, 'create'])->name('kelola.menu.create');
    Route::post('/kelola-menu', [MenuController::class, 'store'])->name('kelola.menu.store');
    Route::get('/kelola-menu/{id}/edit', [MenuController::class, 'edit'])->name('kelola.menu.edit');
    Route::put('/kelola-menu/{id}', [MenuController::class, 'update'])->name('kelola.menu.update');
    Route::delete('/kelola-menu/{id}', [MenuController::class, 'destroy'])->name('kelola.menu.destroy');

    // Kategori AJAX
    Route::prefix('categories')->group(function () {
        Route::post('/', [MenuController::class, 'storeCategory'])->name('categories.store');
        Route::put('/{id}', [MenuController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/{id}', [MenuController::class, 'destroyCategory'])->name('categories.destroy');
    });

    // Laporan export (download CSV)
    Route::get('/laporan-transaksi/export', [LaporanTransaksiController::class, 'exportCSV'])->name('laporan.export');

    // Pengaturan
    Route::get('/pengaturan', function () {
        return view('pengaturan');
    })->name('pengaturan');
});
