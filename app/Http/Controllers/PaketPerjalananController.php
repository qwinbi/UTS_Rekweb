<?php

namespace App\Http\Controllers;

use App\Models\PaketPerjalanan;
use Illuminate\Http\Request;

class PaketPerjalananController extends Controller
{
    public function index()
    {
        $pakets = PaketPerjalanan::all();
        return view('paket-perjalanan.index', compact('pakets'));
    }

    public function create()
    {
        return view('paket-perjalanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer',
            'durasi' => 'required|string|max:100',
            'fasilitas' => 'required|string',
            'deskripsi' => 'nullable|string'
        ]);

        PaketPerjalanan::create($request->all());

        return redirect()->route('paket-perjalanan.index')
                        ->with('success', 'Paket perjalanan berhasil ditambahkan.');
    }

    public function show(PaketPerjalanan $paketPerjalanan)
    {
        return view('paket-perjalanan.show', compact('paketPerjalanan'));
    }

    public function edit(PaketPerjalanan $paketPerjalanan)
    {
        return view('paket-perjalanan.edit', compact('paketPerjalanan'));
    }

    public function update(Request $request, PaketPerjalanan $paketPerjalanan)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer',
            'durasi' => 'required|string|max:100',
            'fasilitas' => 'required|string',
            'deskripsi' => 'nullable|string'
        ]);

        $paketPerjalanan->update($request->all());

        return redirect()->route('paket-perjalanan.index')
                        ->with('success', 'Paket perjalanan berhasil diperbarui.');
    }

    public function destroy(PaketPerjalanan $paketPerjalanan)
    {
        $paketPerjalanan->delete();

        return redirect()->route('paket-perjalanan.index')
                        ->with('success', 'Paket perjalanan berhasil dihapus.');
    }
}