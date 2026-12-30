<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GeocodeController;
use App\Http\Controllers\KonsumenController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home'])->name('home');
Route::get('/geocode/search', [GeocodeController::class, 'search'])
    ->middleware('throttle:30,1')
    ->name('geocode.search');
Route::get('/geocode/reverse', [GeocodeController::class, 'reverse'])
    ->middleware('throttle:30,1')
    ->name('geocode.reverse');
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])
    ->middleware('throttle:60,1')
    ->name('midtrans.webhook');

// ================= AUTENTIKASI (LOGIN, REGISTER, LOGOUT) =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ================= ROUTE KHUSUS ADMIN =================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/verifikasi', [AdminController::class, 'verifikasi'])->name('verifikasi');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
        Route::patch('/verifikasi/{user}/approve', [AdminController::class, 'approve'])->name('verifikasi.approve');
        Route::patch('/verifikasi/{user}/reject', [AdminController::class, 'reject'])->name('verifikasi.reject');
        Route::get('/profil', [AdminController::class, 'profil'])->name('profil');
        Route::put('/profil', [AdminController::class, 'updateProfil'])->name('profil.update');
    });

// ================= ROUTE KHUSUS KONSUMEN =================
Route::prefix('konsumen')
    ->name('konsumen.')
    ->middleware(['auth', 'role:konsumen'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('konsumen.dashboard'));
        Route::get('/dashboard', [KonsumenController::class, 'dashboard'])->name('dashboard');
        Route::get('/showcase', [KonsumenController::class, 'showcase'])->name('showcase');

        // Keranjang & Checkout Reservasi / Pembelian Barang Warung
        Route::get('/reservasi', [KonsumenController::class, 'reservasi'])->name('reservasi');
        Route::post('/reservasi/keranjang', [KonsumenController::class, 'tambahKeranjang'])
            ->middleware('throttle:30,1')
            ->name('keranjang.tambah');
        Route::patch('/reservasi/keranjang/{cartItem}', [KonsumenController::class, 'updateKeranjang'])
            ->middleware('throttle:30,1')
            ->name('keranjang.update');
        Route::delete('/reservasi/keranjang/{cartItem}', [KonsumenController::class, 'hapusKeranjang'])
            ->name('keranjang.hapus');
        Route::post('/reservasi/checkout', [KonsumenController::class, 'checkoutKeranjang'])
            ->middleware('throttle:15,1')
            ->name('keranjang.checkout');

        // Aksi Tiket Reservasi Aktif
        Route::post('/reservasi', [KonsumenController::class, 'storeReservasi'])
            ->middleware('throttle:30,1')
            ->name('reservasi.store');
        Route::post('/reservasi/midtrans/verify', [KonsumenController::class, 'verifyMidtransPayment'])
            ->middleware('throttle:20,1')
            ->name('reservasi.midtrans.verify');
        Route::post('/reservasi/{reservation}/ganti-pembayaran', [KonsumenController::class, 'gantiMetodePembayaran'])
            ->middleware('throttle:15,1')
            ->name('reservasi.ganti_pembayaran');
        Route::patch('/reservasi/{reservation}/selesai', [KonsumenController::class, 'selesaiReservasi'])->name('reservasi.selesai');
        Route::patch('/reservasi/{reservation}/batal', [KonsumenController::class, 'batalReservasi'])->name('reservasi.batal');

        Route::get('/ulasan', [KonsumenController::class, 'ulasan'])->name('ulasan');
        Route::post('/ulasan', [KonsumenController::class, 'storeUlasan'])
            ->middleware('throttle:15,1')
            ->name('ulasan.store');
        Route::post('/ulasan/produk/{product}/vote', [KonsumenController::class, 'voteProduk'])
            ->middleware('throttle:30,1')
            ->name('ulasan.vote');

        // Profil, Identitas & Pengaturan Role Konsumen (Diakses dari Pojok Kanan Atas)
        Route::get('/profil', [KonsumenController::class, 'profil'])->name('profil');
        Route::put('/profil', [KonsumenController::class, 'updateProfil'])->name('profil.update');
    });

// ================= ROUTE KHUSUS MERCHANT =================
Route::prefix('merchant')
    ->name('merchant.')
    ->middleware(['auth', 'role:merchant'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('merchant.dashboard'));
        Route::get('/dashboard', [MerchantController::class, 'dashboard'])->name('dashboard');
        Route::patch('/toko/toggle-buka', [MerchantController::class, 'toggleBuka'])->name('toko.toggle');

        // Kelola Toko (Pengaturan Jam Kerja, Lokasi Peta & Master Data Produk)
        Route::get('/kelola-toko', [MerchantController::class, 'inventaris'])->name('inventaris');
        Route::get('/inventaris', fn () => redirect()->route('merchant.inventaris'));
        Route::put('/kelola-toko/operasional', [MerchantController::class, 'updateOperasional'])->name('toko.operasional');
        Route::post('/kelola-toko/produk', [MerchantController::class, 'storeProduk'])->name('inventaris.store');
        Route::patch('/kelola-toko/produk/{product}/toggle', [MerchantController::class, 'toggleProduk'])->name('inventaris.toggle');
        Route::delete('/kelola-toko/produk/{product}', [MerchantController::class, 'destroyProduk'])->name('inventaris.destroy');

        Route::get('/reservasi', [MerchantController::class, 'reservasi'])->name('reservasi');
        Route::patch('/reservasi/{reservation}/status', [MerchantController::class, 'updateReservasi'])->name('reservasi.update');

        Route::get('/ulasan', [MerchantController::class, 'ulasan'])->name('ulasan');
        Route::patch('/ulasan/{review}/balas', [MerchantController::class, 'balasUlasan'])->name('ulasan.balas');

        // Profil, Identitas & Pengaturan Role Merchant (Diakses dari Pojok Kanan Atas)
        Route::get('/profil', [MerchantController::class, 'profil'])->name('profil');
        Route::put('/profil', [MerchantController::class, 'updateProfil'])->name('profil.update');
    });
