<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Staff\QueueController;
use App\Http\Controllers\Staff\StockController;
use Illuminate\Support\Facades\Route;

// Public Customer Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu.index');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Customer Cart, Order & Payment Flows
Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/item/{menuId}', [CartController::class, 'updateQty'])->name('cart.updateQty');
    Route::delete('/keranjang/item/{menuId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/keranjang/edit/{menuId}', [CartController::class, 'editItem'])->name('cart.edit');
    Route::put('/keranjang/edit/{menuId}', [CartController::class, 'updateItem'])->name('cart.updateItem');

    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');

    Route::get('/pembayaran/{kode}', [OrderController::class, 'payment'])->name('pembayaran.show');
    Route::post('/pembayaran/{kode}/konfirmasi', [OrderController::class, 'confirmPayment'])->name('pembayaran.confirm');
    Route::get('/pembayaran/{kode}/konfirmasi', [OrderController::class, 'confirmation'])->name('pembayaran.konfirmasi');

    Route::get('/pesanan/{kode}', [OrderController::class, 'status'])->name('pesanan.status');
    Route::post('/pesanan/{kode}/pesan-lagi', [OrderController::class, 'reorder'])->name('pesanan.reorder');

    Route::get('/riwayat', [OrderController::class, 'history'])->name('riwayat.index');
});

// Staff / Kasir Operational Flows
Route::prefix('staf')
    ->name('staf.')
    ->middleware(['auth', 'role:staf,admin'])
    ->group(function () {
        Route::get('/antrean', [QueueController::class, 'index'])->name('antrean');
        Route::patch('/antrean/{kode}/status', [QueueController::class, 'advance'])->name('antrean.advance');
        Route::get('/antrean/{kode}/bukti', [QueueController::class, 'receipt'])->name('antrean.bukti');

        Route::get('/stok', [StockController::class, 'index'])->name('stok');
        Route::get('/komposisi', [StockController::class, 'composition'])->name('komposisi');
        Route::get('/notifikasi', [StockController::class, 'notifications'])->name('notifikasi');
        Route::get('/stok/restock', [StockController::class, 'restockForm'])->name('stok.restock');
        Route::post('/stok/restock', [StockController::class, 'storeRestock'])->name('stok.restock.store');
        Route::get('/stok/restock/{id}/sukses', [StockController::class, 'restockSuccess'])->name('stok.restock.sukses');
    });

// Admin / Pengelola Flows
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/menu', [AdminMenuController::class, 'index'])->name('menu.index');
        Route::get('/menu/create', [AdminMenuController::class, 'create'])->name('menu.create');
        Route::post('/menu', [AdminMenuController::class, 'store'])->name('menu.store');
        Route::get('/menu/{menu}/edit', [AdminMenuController::class, 'edit'])->name('menu.edit');
        Route::put('/menu/{menu}', [AdminMenuController::class, 'update'])->name('menu.update');
        Route::patch('/menu/{menu}/toggle', [AdminMenuController::class, 'toggle'])->name('menu.toggle');
        Route::delete('/menu/{menu}', [AdminMenuController::class, 'destroy'])->name('menu.destroy');

        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan');
        Route::get('/laporan/export-csv', [ReportController::class, 'exportCsv'])->name('laporan.csv');
        Route::get('/laporan/export-pdf', [ReportController::class, 'exportPdf'])->name('laporan.pdf');

        Route::get('/pengaturan', [SettingsController::class, 'index'])->name('pengaturan');
        Route::put('/pengaturan', [SettingsController::class, 'updateSettings'])->name('pengaturan.update');
        Route::patch('/pengaturan/akun/{user}/toggle', [SettingsController::class, 'toggleUser'])->name('pengaturan.akun.toggle');
        Route::get('/pengaturan/akun/create', [SettingsController::class, 'createAccount'])->name('pengaturan.akun.create');
        Route::post('/pengaturan/akun', [SettingsController::class, 'storeAccount'])->name('pengaturan.akun.store');
    });
