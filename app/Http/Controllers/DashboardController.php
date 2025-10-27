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
        $totalWisata = Wisata::count();
        $totalPaket = PaketPerjalanan::count();
        $totalPenginapan = Penginapan::count();

        return view('dashboard', compact('totalWisata', 'totalPaket', 'totalPenginapan'));
    }
}