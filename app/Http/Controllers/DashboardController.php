<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use App\Models\PaketPerjalanan;
use App\Models\Penginapan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Regular user dashboard
    public function index()
    {
        $totalWisata = Wisata::where('is_active', true)->count();
        $totalPaket = PaketPerjalanan::where('is_active', true)->count();
        $totalPenginapan = Penginapan::where('is_active', true)->count();

        $popularPackages = PaketPerjalanan::where('is_popular', true)
            ->where('is_active', true)
            ->take(3)
            ->get();

        $recommendedAccommodations = Penginapan::where('is_rekomendasi', true)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'totalWisata', 
            'totalPaket', 
            'totalPenginapan',
            'popularPackages',
            'recommendedAccommodations'
        ));
    }

    // Admin dashboard
    public function admin()
    {
        $totalWisata = Wisata::count();
        $totalPaket = PaketPerjalanan::count();
        $totalPenginapan = Penginapan::count();

        $activeWisata = Wisata::where('is_active', true)->count();
        $activePaket = PaketPerjalanan::where('is_active', true)->count();
        $activePenginapan = Penginapan::where('is_active', true)->count();

        $recentWisata = Wisata::latest()->take(5)->get();
        $recentPaket = PaketPerjalanan::latest()->take(5)->get();
        $recentPenginapan = Penginapan::latest()->take(5)->get(); // Fixed variable name

        return view('admin.dashboard', compact(
            'totalWisata', 
            'totalPaket', 
            'totalPenginapan',
            'activeWisata',
            'activePaket',
            'activePenginapan',
            'recentWisata',
            'recentPaket',
            'recentPenginapan' // Fixed variable name
        ));
    }
}