<?php

use App\Http\Controllers\PemilikController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KostController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PembayaranController;

// ══════════════════════════════════════════════
// HALAMAN UTAMA
// ══════════════════════════════════════════════
Route::get('/', [HomeController::class, 'index'])->name('home');

// ══════════════════════════════════════════════
// AUTH
// ══════════════════════════════════════════════
Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login']);
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// ══════════════════════════════════════════════
// KOST — BEBAS DIAKSES TANPA LOGIN
// ══════════════════════════════════════════════
Route::get('/kost',      [KostController::class, 'index'])->name('kost.index');
Route::get('/kost/{id}', [KostController::class, 'show'])->name('kost.show');

// ══════════════════════════════════════════════
// PEMESANAN & PEMBAYARAN — WAJIB LOGIN
// (Pengecekan login dilakukan di dalam controller,
//  supaya bisa redirect balik setelah login)
// ══════════════════════════════════════════════
Route::middleware('auth')->group(function () {
    Route::get('/pesan/{kostId}',       [PemesananController::class, 'create'])->name('pemesanan.create');
    Route::post('/pesan/{kostId}',      [PemesananController::class, 'store'])->name('pemesanan.store');
    Route::get('/pesanan-saya',         [PemesananController::class, 'riwayat'])->name('pemesanan.riwayat');
    Route::delete('/pesan/{id}/batal',  [PemesananController::class, 'batal'])->name('pemesanan.batal');

    Route::get('/bayar/{pemesananId}',  [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/bayar/{pemesananId}', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// ══════════════════════════════════════════════
// DASHBOARD ADMIN — HANYA ROLE ADMIN
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard',                   [DashboardController::class, 'index'])->name('dashboard');
    Route::delete('/dashboard/{id}',            [DashboardController::class, 'destroy'])->name('dashboard.destroy');
    Route::post('/dashboard/{id}/role',         [DashboardController::class, 'updateRole'])->name('dashboard.updateRole');
    Route::post('/pembayaran/{id}/konfirmasi',  [PembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
    Route::post('/pembayaran/{id}/tolak',       [PembayaranController::class, 'tolak'])->name('pembayaran.tolak');
});

// ══════════════════════════════════════════════
// DASHBOARD PEMILIK — HANYA ROLE PEMILIK
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:pemilik'])->group(function () {
    Route::get('/pemilik/dashboard', [PemilikController::class, 'dashboard'])->name('pemilik.dashboard');

    Route::get('/pemilik/kost/tambah',    [PemilikController::class, 'create'])->name('pemilik.kost.create');
    Route::post('/pemilik/kost',          [PemilikController::class, 'store'])->name('pemilik.kost.store');
    Route::get('/pemilik/kost/{id}/edit', [PemilikController::class, 'edit'])->name('pemilik.kost.edit');
    Route::put('/pemilik/kost/{id}',      [PemilikController::class, 'update'])->name('pemilik.kost.update');
    Route::delete('/pemilik/kost/{id}',   [PemilikController::class, 'destroy'])->name('pemilik.kost.destroy');

    Route::post('/pemilik/booking/{id}/konfirmasi', [PemilikController::class, 'konfirmasiBooking'])->name('pemilik.booking.konfirmasi');
    Route::post('/pemilik/booking/{id}/tolak',       [PemilikController::class, 'tolakBooking'])->name('pemilik.booking.tolak');

    Route::post('/pemilik/pembayaran/{id}/konfirmasi', [PemilikController::class, 'konfirmasiPembayaran'])->name('pemilik.pembayaran.konfirmasi');
    Route::post('/pemilik/pembayaran/{id}/tolak',      [PemilikController::class, 'tolakPembayaran'])->name('pemilik.pembayaran.tolak');
});