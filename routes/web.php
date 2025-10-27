<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\PaketPerjalananController;
use App\Http\Controllers\PenginapanController;

// Admin Controllers
use App\Http\Controllers\Admin\WisataController as AdminWisataController;
use App\Http\Controllers\Admin\PaketPerjalananController as AdminPaketController;
use App\Http\Controllers\Admin\PenginapanController as AdminPenginapanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =============================
// 🔐 Default redirect ke /login
// =============================
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('guest.dashboard');
    }
    return redirect('/login');
});

// =========================================================
// 🧍‍♂️ ROUTE UNTUK GUEST (ROLE: guest, sudah login)
// =========================================================
Route::middleware(['auth', 'verified'])->prefix('guest')->name('guest.')->group(function () {

    // Dashboard Guest
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // About Page
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // Wisata
    Route::get('/wisatas', [WisataController::class, 'index'])->name('wisatas.index');
    Route::get('/wisatas/{wisata}', [WisataController::class, 'show'])->name('wisatas.show');

    // Paket Perjalanan
    Route::get('/paket-perjalanans', [PaketPerjalananController::class, 'index'])->name('paket-perjalanans.index');
    Route::get('/paket-perjalanans/{paketPerjalanan}', [PaketPerjalananController::class, 'show'])->name('paket-perjalanans.show');

    // Penginapan
    Route::get('/penginapans', [PenginapanController::class, 'index'])->name('penginapans.index');
    Route::get('/penginapans/{penginapan}', [PenginapanController::class, 'show'])->name('penginapans.show');
});

// =========================================================
// 🛠️ ROUTE UNTUK ADMIN (ROLE: admin)
// =========================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // CRUD Wisata
    Route::resource('wisatas', AdminWisataController::class)->except(['show']);

    // CRUD Paket Perjalanan
    Route::resource('paket-perjalanans', AdminPaketController::class)->except(['show']);

    // CRUD Penginapan
    Route::resource('penginapans', AdminPenginapanController::class)->except(['show']);
});
