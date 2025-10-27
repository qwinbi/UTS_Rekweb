<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use App\Models\PaketPerjalanan;
use App\Models\Penginapan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Dashboard untuk semua user (akan redirect berdasarkan role)
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->route('guest.dashboard');
    }

    // Dashboard khusus Admin
    public function admin()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $totalWisata = Wisata::count();
        $totalPaket = PaketPerjalanan::count();
        $totalPenginapan = Penginapan::count();

        $activeWisata = Wisata::where('is_active', true)->count();
        $activePaket = PaketPerjalanan::where('is_active', true)->count();
        $activePenginapan = Penginapan::where('is_active', true)->count();

        $recentWisata = Wisata::where('is_active', true)->latest()->take(5)->get();
        $recentPaket = PaketPerjalanan::where('is_active', true)->latest()->take(5)->get();
        $recentPenginapan = Penginapan::where('is_active', true)->latest()->take(5)->get();

        $popularPackages = PaketPerjalanan::where('is_popular', true)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('admin.dashboard', compact(
            'totalWisata', 
            'totalPaket', 
            'totalPenginapan',
            'activeWisata',
            'activePaket',
            'activePenginapan',
            'recentWisata',
            'recentPaket',
            'recentPenginapan',
            'popularPackages'
        ));
    }

    // Dashboard khusus Guest/User Biasa
    public function guest()
    {
        $totalWisata = Wisata::where('is_active', true)->count();
        $totalPaket = PaketPerjalanan::where('is_active', true)->count();
        $totalPenginapan = Penginapan::where('is_active', true)->count();

        $popularPackages = PaketPerjalanan::where('is_popular', true)
            ->where('is_active', true)
            ->take(6)
            ->get();

        $recommendedAccommodations = Penginapan::where('is_rekomendasi', true)
            ->where('is_active', true)
            ->take(6)
            ->get();

        $featuredWisata = Wisata::where('is_active', true)
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('guest.dashboard', compact(
            'totalWisata', 
            'totalPaket', 
            'totalPenginapan',
            'popularPackages',
            'recommendedAccommodations',
            'featuredWisata'
        ));
    }
}