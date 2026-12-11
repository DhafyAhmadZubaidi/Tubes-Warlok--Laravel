<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KonsumenController;
use App\Http\Controllers\MerchantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WarLok Multi-Role Web Routes
|--------------------------------------------------------------------------
| Pemisahan route berdasarkan peran pengguna:
| 1. Guest & Auth : Login, Registrasi (khusus Konsumen & Merchant), Logout
| 2. Admin        : Verifikasi akun pendaftaran Merchant & Konsumen
| 3. Konsumen     : Dashboard, Showcase, Reservasi Barang, Ulasan Komunitas
| 4. Merchant     : Dashboard, Kelola Inventaris, Review Ulasan Konsumen Toko
*/

// Redirect halaman utama sesuai status autentikasi & role user
Route::get('/', [AuthController::class, 'home'])->name('home');

// ================= AUTENTIKASI (LOGIN, REGISTER, LOGOUT) =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Registrasi hanya untuk Konsumen & Merchant (Admin tidak ada registrasi)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ================= ROUTE KHUSUS ADMIN =================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.verifikasi'));
        Route::get('/verifikasi', [AdminController::class, 'verifikasi'])->name('verifikasi');
        Route::patch('/verifikasi/{user}/approve', [AdminController::class, 'approve'])->name('verifikasi.approve');
        Route::patch('/verifikasi/{user}/reject', [AdminController::class, 'reject'])->name('verifikasi.reject');
    });

// ================= ROUTE KHUSUS KONSUMEN =================
Route::prefix('konsumen')
    ->name('konsumen.')
    ->middleware(['auth', 'role:konsumen'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('konsumen.dashboard'));
        Route::get('/dashboard', [KonsumenController::class, 'dashboard'])->name('dashboard');
        Route::get('/showcase', [KonsumenController::class, 'showcase'])->name('showcase');

        Route::get('/reservasi', [KonsumenController::class, 'reservasi'])->name('reservasi');
        Route::post('/reservasi', [KonsumenController::class, 'storeReservasi'])->name('reservasi.store');
        Route::patch('/reservasi/{reservation}/selesai', [KonsumenController::class, 'selesaiReservasi'])->name('reservasi.selesai');
        Route::patch('/reservasi/{reservation}/batal', [KonsumenController::class, 'batalReservasi'])->name('reservasi.batal');

        Route::get('/ulasan', [KonsumenController::class, 'ulasan'])->name('ulasan');
        Route::post('/ulasan', [KonsumenController::class, 'storeUlasan'])->name('ulasan.store');
        Route::post('/ulasan/produk/{product}/vote', [KonsumenController::class, 'voteProduk'])->name('ulasan.vote');
    });

// ================= ROUTE KHUSUS MERCHANT =================
Route::prefix('merchant')
    ->name('merchant.')
    ->middleware(['auth', 'role:merchant'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('merchant.dashboard'));
        Route::get('/dashboard', [MerchantController::class, 'dashboard'])->name('dashboard');
        Route::patch('/toko/toggle-buka', [MerchantController::class, 'toggleBuka'])->name('toko.toggle');
        Route::patch('/reservasi/{reservation}/status', [MerchantController::class, 'updateReservasi'])->name('reservasi.update');

        Route::get('/inventaris', [MerchantController::class, 'inventaris'])->name('inventaris');
        Route::post('/inventaris', [MerchantController::class, 'storeProduk'])->name('inventaris.store');
        Route::patch('/inventaris/{product}/toggle', [MerchantController::class, 'toggleProduk'])->name('inventaris.toggle');
        Route::delete('/inventaris/{product}', [MerchantController::class, 'destroyProduk'])->name('inventaris.destroy');

        // Merchant hanya bisa me-review & menanggapi ulasan konsumen terhadap tokonya sendiri
        Route::get('/ulasan', [MerchantController::class, 'ulasan'])->name('ulasan');
        Route::patch('/ulasan/{review}/balas', [MerchantController::class, 'balasUlasan'])->name('ulasan.balas');
    });
