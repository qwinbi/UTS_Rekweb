<?php

namespace App\Http\Controllers;

use App\Models\PaketPerjalanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaketPerjalananController extends Controller
{
    public function index()
    {
        $pakets = PaketPerjalanan::where('is_active', true)->latest()->get();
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
            'min_orang' => 'required|integer|min:1',
            'max_orang' => 'nullable|integer|min:1',
            'fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
            'itinerary' => 'nullable|string',
            'syarat_ketentuan' => 'nullable|string',
            'is_popular' => 'sometimes|boolean',
        ]);

        // Generate slug and set defaults
        $validated['slug'] = Str::slug($validated['nama_paket']);
        $validated['is_active'] = true;
        $validated['is_popular'] = $validated['is_popular'] ?? false;

        PaketPerjalanan::create($validated);

        return redirect()->route('paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil ditambahkan!');
    }

    public function show(PaketPerjalanan $paketPerjalanan)
    {
        if (!$paketPerjalanan->is_active && !auth()->user()->isAdmin()) {
            abort(404);
        }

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
            'min_orang' => 'required|integer|min:1',
            'max_orang' => 'nullable|integer|min:1',
            'fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
            'itinerary' => 'nullable|string',
            'syarat_ketentuan' => 'nullable|string',
            'is_popular' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        // Update slug if nama_paket changed
        if ($paketPerjalanan->isDirty('nama_paket')) {
            $validated['slug'] = Str::slug($validated['nama_paket']);
        }

        $paketPerjalanan->update($validated);

        return redirect()->route('paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil diperbarui!');
    }

    public function destroy(PaketPerjalanan $paketPerjalanan)
    {
        // Hapus permanen (tidak menggunakan soft delete)
        $paketPerjalanan->forceDelete();

        return redirect()->route('paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil dihapus permanen!');
    }

    /**
     * Nonaktifkan paket (alternatif dari delete)
     */
    public function deactivate(PaketPerjalanan $paketPerjalanan)
    {
        $paketPerjalanan->update(['is_active' => false]);

        return redirect()->route('paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil dinonaktifkan!');
    }
}