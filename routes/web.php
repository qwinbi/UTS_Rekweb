<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\PaketPerjalananController;
use App\Http\Controllers\PenginapanController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Authentication Routes (using Laravel Breeze)
require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // About Page
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // Wisata Routes
    Route::resource('wisatas', WisataController::class)->except(['show']);
    Route::get('wisatas/{wisata}', [WisataController::class, 'show'])->name('wisatas.show');

    // Paket Perjalanan Routes
    Route::resource('paket-perjalanans', PaketPerjalananController::class)->except(['show']);
    Route::get('paket-perjalanans/{paketPerjalanan}', [PaketPerjalananController::class, 'show'])->name('paket-perjalanans.show');

    // Penginapan Routes
    Route::resource('penginapans', PenginapanController::class)->except(['show']);
    Route::get('penginapans/{penginapan}', [PenginapanController::class, 'show'])->name('penginapans.show');

    // Admin Only Routes
    Route::middleware([AdminMiddleware::class])->group(function () {
        Route::get('wisatas/create', [WisataController::class, 'create'])->name('wisatas.create');
        Route::post('wisatas', [WisataController::class, 'store'])->name('wisatas.store');
        Route::get('wisatas/{wisata}/edit', [WisataController::class, 'edit'])->name('wisatas.edit');
        Route::put('wisatas/{wisata}', [WisataController::class, 'update'])->name('wisatas.update');
        Route::delete('wisatas/{wisata}', [WisataController::class, 'destroy'])->name('wisatas.destroy');

        Route::get('paket-perjalanans/create', [PaketPerjalananController::class, 'create'])->name('paket-perjalanans.create');
        Route::post('paket-perjalanans', [PaketPerjalananController::class, 'store'])->name('paket-perjalanans.store');
        Route::get('paket-perjalanans/{paketPerjalanan}/edit', [PaketPerjalananController::class, 'edit'])->name('paket-perjalanans.edit');
        Route::put('paket-perjalanans/{paketPerjalanan}', [PaketPerjalananController::class, 'update'])->name('paket-perjalanans.update');
        Route::delete('paket-perjalanans/{paketPerjalanan}', [PaketPerjalananController::class, 'destroy'])->name('paket-perjalanans.destroy');

        Route::get('penginapans/create', [PenginapanController::class, 'create'])->name('penginapans.create');
        Route::post('penginapans', [PenginapanController::class, 'store'])->name('penginapans.store');
        Route::get('penginapans/{penginapan}/edit', [PenginapanController::class, 'edit'])->name('penginapans.edit');
        Route::put('penginapans/{penginapan}', [PenginapanController::class, 'update'])->name('penginapans.update');
        Route::delete('penginapans/{penginapan}', [PenginapanController::class, 'destroy'])->name('penginapans.destroy');
    });
});

Route::get('/', function () {
    return redirect('/dashboard');
});