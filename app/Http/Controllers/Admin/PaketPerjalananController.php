<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketPerjalanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaketPerjalananController extends Controller
{
    public function index()
    {
        $pakets = PaketPerjalanan::latest()->get();
        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('admin.paket.create');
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
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_popular' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['nama_paket']);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('paket', 'public');
        }

        PaketPerjalanan::create($validated);

        return redirect()->route('admin.paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil ditambahkan!');
    }

    public function edit(PaketPerjalanan $paketPerjalanan)
    {
        return view('admin.paket.edit', compact('paketPerjalanan'));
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
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_popular' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($paketPerjalanan->isDirty('nama_paket')) {
            $validated['slug'] = Str::slug($validated['nama_paket']);
        }

        if ($request->hasFile('gambar')) {
            if ($paketPerjalanan->gambar) {
                Storage::disk('public')->delete($paketPerjalanan->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('paket', 'public');
        }

        $paketPerjalanan->update($validated);

        return redirect()->route('admin.paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil diperbarui!');
    }

    public function destroy(PaketPerjalanan $paketPerjalanan)
    {
        if ($paketPerjalanan->gambar) {
            Storage::disk('public')->delete($paketPerjalanan->gambar);
        }

        $paketPerjalanan->delete();

        return redirect()->route('admin.paket-perjalanans.index')->with('success', 'Paket perjalanan berhasil dihapus!');
    }
}