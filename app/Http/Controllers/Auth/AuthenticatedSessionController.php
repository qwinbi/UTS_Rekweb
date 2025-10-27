<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| File ini berisi semua route untuk aplikasi web kamu.
| Sudah termasuk route login/register (Breeze) dan proteksi admin/guest.
|
*/

// 🏠 Halaman utama — redirect sesuai role
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('guest.dashboard');
    }

    return redirect()->route('login');
});

// =====================
// 🔒 ROUTE KHUSUS ADMIN
// =====================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');
});

// =====================
// 👤 ROUTE UNTUK GUEST
// =====================
Route::middleware(['auth'])->group(function () {
    Route::get('/guest/dashboard', [DashboardController::class, 'index'])
        ->name('guest.dashboard');
});

// =====================
// 🔑 ROUTE LOGIN & REGISTER (Breeze)
// =====================
