<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

// ==========================================
// ROUTE BAWAAN KETUA TIM (AUTH & DASHBOARD)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') return view('admin.dashboard');
    if ($role === 'staff') return view('staff.dashboard');
    return view('customer.dashboard');
})->middleware('auth')->name('dashboard');

// ==========================================
// ROUTE ANGGOTA 2: WELCOME & KATALOG KAMAR
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog.index');
Route::get('/katalog/{kamar}', [HomeController::class, 'show'])->name('katalog.show');
Route::post('/katalog/{kamar}/cek-ketersediaan', [HomeController::class, 'cekKetersediaan'])->name('katalog.cek');