<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ArtikelAdminController;

// ============================================
// ROUTE AUTH (Login, Register, Logout)
// ============================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// ============================================
// ROUTE ADMIN (Dilindungi middleware auth)
// ============================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // Logout Admin
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // CRUD Penulis
    Route::resource('penulis', PenulisController::class);
    
    // CRUD Kategori
    Route::resource('kategori', KategoriController::class);
    
    // CRUD Artikel (Admin)
    Route::resource('artikel', ArtikelAdminController::class);
});

// ============================================
// ROUTE PUBLIK (Guest)
// ============================================

// Beranda
Route::get('/', [GuestController::class, 'index'])->name('guest.index');

// Halaman Artikel (list semua artikel dengan tampilan grid)
Route::get('/artikel', [GuestController::class, 'artikel'])->name('guest.artikel');

// Halaman Kategori
Route::get('/kategori/{slug}', [GuestController::class, 'kategori'])->name('guest.kategori');

// Detail Artikel
Route::get('/artikel/{slug}', [GuestController::class, 'show'])->name('guest.show');

// Tentang
Route::get('/tentang', function () {
    return view('guest.tentang');
})->name('guest.tentang');