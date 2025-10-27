<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\PaketPerjalananController;
use App\Http\Controllers\PenginapanController;
use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes - Harus Login
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Wisata Routes - Guest bisa lihat index dan show
    Route::get('/wisata', [WisataController::class, 'index'])->name('wisata.index');
    Route::get('/wisata/{wisata}', [WisataController::class, 'show'])->name('wisata.show');
    
    // Paket Perjalanan Routes - Guest bisa lihat index dan show
    Route::get('/paket-perjalanan', [PaketPerjalananController::class, 'index'])->name('paket-perjalanan.index');
    Route::get('/paket-perjalanan/{paket_perjalanan}', [PaketPerjalananController::class, 'show'])->name('paket-perjalanan.show');
    
    // Penginapan Routes - Guest bisa lihat index dan show
    Route::get('/penginapan', [PenginapanController::class, 'index'])->name('penginapan.index');
    Route::get('/penginapan/{penginapan}', [PenginapanController::class, 'show'])->name('penginapan.show');
});

// Admin Only Routes - CRUD lengkap (DIPISAH dan DILINDUNGI middleware admin)
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Wisata CRUD
    Route::get('/wisata/create', [WisataController::class, 'create'])->name('wisata.create');
    Route::post('/wisata', [WisataController::class, 'store'])->name('wisata.store');
    Route::get('/wisata/{wisata}/edit', [WisataController::class, 'edit'])->name('wisata.edit');
    Route::put('/wisata/{wisata}', [WisataController::class, 'update'])->name('wisata.update');
    Route::delete('/wisata/{wisata}', [WisataController::class, 'destroy'])->name('wisata.destroy');
    
    // Paket Perjalanan CRUD
    Route::get('/paket-perjalanan/create', [PaketPerjalananController::class, 'create'])->name('paket-perjalanan.create');
    Route::post('/paket-perjalanan', [PaketPerjalananController::class, 'store'])->name('paket-perjalanan.store');
    Route::get('/paket-perjalanan/{paket_perjalanan}/edit', [PaketPerjalananController::class, 'edit'])->name('paket-perjalanan.edit');
    Route::put('/paket-perjalanan/{paket_perjalanan}', [PaketPerjalananController::class, 'update'])->name('paket-perjalanan.update');
    Route::delete('/paket-perjalanan/{paket_perjalanan}', [PaketPerjalananController::class, 'destroy'])->name('paket-perjalanan.destroy');
    
    // Penginapan CRUD
    Route::get('/penginapan/create', [PenginapanController::class, 'create'])->name('penginapan.create');
    Route::post('/penginapan', [PenginapanController::class, 'store'])->name('penginapan.store');
    Route::get('/penginapan/{penginapan}/edit', [PenginapanController::class, 'edit'])->name('penginapan.edit');
    Route::put('/penginapan/{penginapan}', [PenginapanController::class, 'update'])->name('penginapan.update');
    Route::delete('/penginapan/{penginapan}', [PenginapanController::class, 'destroy'])->name('penginapan.destroy');
});

// Fallback Route
Route::fallback(function () {
    return redirect('/');
});