<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wisata;
use App\Models\PaketPerjalanan;
use App\Models\Penginapan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWisata = Wisata::where('is_active', true)->count();
        $totalPaket = PaketPerjalanan::where('is_active', true)->count();
        $totalPenginapan = Penginapan::where('is_active', true)->count();

        // Get popular packages for display
        $popularPackages = PaketPerjalanan::where('is_popular', true)
            ->where('is_active', true)
            ->take(3)
            ->get();

        // Get recommended accommodations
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
}