<?php

use App\Http\Controllers\KamarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rute Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Customer
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    // Anggota 4 - Sistem Reservasi & Pembayaran
    Route::get('/dashboard', [ReservasiController::class, 'dashboard'])->name('dashboard');
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/create', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{pembayaran}/konfirmasi', [PembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');

    // Anggota 5: Riwayat Transaksi & Pembatalan Reservasi
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{id}', [RiwayatController::class, 'show'])->name('riwayat.show');
    Route::patch('/riwayat/{id}/batal', [RiwayatController::class, 'cancel'])->name('riwayat.cancel');
});


// Area Staff
Route::middleware(['auth', 'role:staff,admin'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [KamarController::class, 'dashboard'])->name('dashboard');
    // Anggota 3 - Manajemen Data Kamar
    Route::resource('kamar', KamarController::class)->except(['show']);
});

// Area Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    // Anggota tim bagian Admin menambahkan rute di sini
});

// ==========================================
// ROUTE ANGGOTA 2: WELCOME & KATALOG KAMAR
// ==========================================
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/katalog', [\App\Http\Controllers\HomeController::class, 'katalog'])->name('katalog.index');
Route::get('/katalog/{kamar}', [\App\Http\Controllers\HomeController::class, 'show'])->name('katalog.show');
Route::post('/katalog/{kamar}/cek-ketersediaan', [\App\Http\Controllers\HomeController::class, 'cekKetersediaan'])->name('katalog.cek');