<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\PaketPerjalananController;
use App\Http\Controllers\PenginapanController;
use App\Http\Controllers\Admin\WisataController as AdminWisataController;
use App\Http\Controllers\Admin\PaketPerjalananController as AdminPaketController;
use App\Http\Controllers\Admin\PenginapanController as AdminPenginapanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

// Dashboard route (requires auth)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Protected routes
Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // About page
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // Public Read routes for all authenticated users
    Route::get('/wisatas', [WisataController::class, 'index'])->name('wisatas.index');
    Route::get('/wisatas/{wisata}', [WisataController::class, 'show'])->name('wisatas.show');

    Route::get('/paket-perjalanans', [PaketPerjalananController::class, 'index'])->name('paket-perjalanans.index');
    Route::get('/paket-perjalanans/{paketPerjalanan}', [PaketPerjalananController::class, 'show'])->name('paket-perjalanans.show');

    Route::get('/penginapans', [PenginapanController::class, 'index'])->name('penginapans.index');
    Route::get('/penginapans/{penginapan}', [PenginapanController::class, 'show'])->name('penginapans.show');

    // Admin only routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        
        // Wisata CRUD
        Route::resource('wisatas', AdminWisataController::class)->except(['show']);
        
        // Paket Perjalanan CRUD
        Route::resource('paket-perjalanans', AdminPaketController::class)->except(['show']);
        
        // Penginapan CRUD
        Route::resource('penginapans', AdminPenginapanController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';