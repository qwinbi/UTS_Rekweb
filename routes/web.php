<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\PaketPerjalananController;
use App\Http\Controllers\PenginapanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return redirect('/dashboard');
});

// Dashboard route (requires auth)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Protected routes
Route::middleware('auth')->group(function () {
    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.delete');

    // About page
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // Wisata routes - Read for all authenticated users
    Route::get('/wisatas', [WisataController::class, 'index'])->name('wisatas.index');
    Route::get('/wisatas/{wisata}', [WisataController::class, 'show'])->name('wisatas.show');

    // Paket Perjalanan routes - Read for all authenticated users
    Route::get('/paket-perjalanans', [PaketPerjalananController::class, 'index'])->name('paket-perjalanans.index');
    Route::get('/paket-perjalanans/{paketPerjalanan}', [PaketPerjalananController::class, 'show'])->name('paket-perjalanans.show');

    // Penginapan routes - Read for all authenticated users
    Route::get('/penginapans', [PenginapanController::class, 'index'])->name('penginapans.index');
    Route::get('/penginapans/{penginapan}', [PenginapanController::class, 'show'])->name('penginapans.show');

    // Admin only routes
    Route::middleware(['admin'])->group(function () {
        // Wisata CRUD
        Route::get('/wisatas/create', [WisataController::class, 'create'])->name('wisatas.create');
        Route::post('/wisatas', [WisataController::class, 'store'])->name('wisatas.store');
        Route::get('/wisatas/{wisata}/edit', [WisataController::class, 'edit'])->name('wisatas.edit');
        Route::put('/wisatas/{wisata}', [WisataController::class, 'update'])->name('wisatas.update');
        Route::delete('/wisatas/{wisata}', [WisataController::class, 'destroy'])->name('wisatas.destroy');

        // Paket Perjalanan CRUD
        Route::get('/paket-perjalanans/create', [PaketPerjalananController::class, 'create'])->name('paket-perjalanans.create');
        Route::post('/paket-perjalanans', [PaketPerjalananController::class, 'store'])->name('paket-perjalanans.store');
        Route::get('/paket-perjalanans/{paketPerjalanan}/edit', [PaketPerjalananController::class, 'edit'])->name('paket-perjalanans.edit');
        Route::put('/paket-perjalanans/{paketPerjalanan}', [PaketPerjalananController::class, 'update'])->name('paket-perjalanans.update');
        Route::delete('/paket-perjalanans/{paketPerjalanan}', [PaketPerjalananController::class, 'destroy'])->name('paket-perjalanans.destroy');

        // Penginapan CRUD
        Route::get('/penginapans/create', [PenginapanController::class, 'create'])->name('penginapans.create');
        Route::post('/penginapans', [PenginapanController::class, 'store'])->name('penginapans.store');
        Route::get('/penginapans/{penginapan}/edit', [PenginapanController::class, 'edit'])->name('penginapans.edit');
        Route::put('/penginapans/{penginapan}', [PenginapanController::class, 'update'])->name('penginapans.update');
        Route::delete('/penginapans/{penginapan}', [PenginapanController::class, 'destroy'])->name('penginapans.destroy');
    });
});

require __DIR__.'/auth.php';