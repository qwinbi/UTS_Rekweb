<?php

namespace App\Http\Controllers;

use App\Models\PaketPerjalanan;
use Illuminate\Http\Request;

class PaketPerjalananController extends Controller
{
    public function index()
    {
        $pakets = PaketPerjalanan::latest()->get();
        return view('paket-perjalanans.index', compact('pakets'));
    }

    public function create()
    {
        return view('paket-perjalanans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|integer|min:1',
            'fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        PaketPerjalanan::create($validated);

        return redirect()->route('paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil ditambahkan!');
    }

    public function show(PaketPerjalanan $paketPerjalanan)
    {
        return view('paket-perjalanans.show', compact('paketPerjalanan'));
    }

    public function edit(PaketPerjalanan $paketPerjalanan)
    {
        return view('paket-perjalanans.edit', compact('paketPerjalanan'));
    }

    public function update(Request $request, PaketPerjalanan $paketPerjalanan)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|integer|min:1',
            'fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        $paketPerjalanan->update($validated);

        return redirect()->route('paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil diperbarui!');
    }

    public function destroy(PaketPerjalanan $paketPerjalanan)
    {
        $paketPerjalanan->delete();

        return redirect()->route('paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil dihapus!');
    }
}