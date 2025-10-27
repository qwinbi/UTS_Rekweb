<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WisataController extends Controller
{
    public function index()
    {
        $wisatas = Wisata::where('is_active', true)->latest()->paginate(12);
        return view('wisatas.index', compact('wisatas'));
    }

    public function create()
    {
        return view('wisatas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string',
            'deskripsi' => 'required|string',
            'harga_tiket' => 'required|numeric|min:0',
            'jam_operasional' => 'required|string|max:255',
            'kategori' => 'required|in:alam,budaya,sejarah,keluarga,petualangan',
            'fasilitas' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_rekomendasi' => 'sometimes|boolean',
        ]);

        // Generate slug and set defaults
        $validated['slug'] = Str::slug($validated['nama_wisata']);
        $validated['is_active'] = true;
        $validated['rating'] = $validated['rating'] ?? 0;
        $validated['is_rekomendasi'] = $validated['is_rekomendasi'] ?? false;

        // Handle file upload
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('wisatas', 'public');
        }

        Wisata::create($validated);

        return redirect()->route('wisatas.index')->with('success', 'Wisata berhasil ditambahkan!');
    }

    public function show(Wisata $wisata)
    {
        if (!$wisata->is_active && !auth()->user()->isAdmin()) {
            abort(404);
        }

        return view('wisatas.show', compact('wisata'));
    }

    public function edit(Wisata $wisata)
    {
        return view('wisatas.edit', compact('wisata'));
    }

    public function update(Request $request, Wisata $wisata)
    {
        $validated = $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string',
            'deskripsi' => 'required|string',
            'harga_tiket' => 'required|numeric|min:0',
            'jam_operasional' => 'required|string|max:255',
            'kategori' => 'required|in:alam,budaya,sejarah,keluarga,petualangan',
            'fasilitas' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_rekomendasi' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        // Update slug if nama_wisata changed
        if ($wisata->isDirty('nama_wisata')) {
            $validated['slug'] = Str::slug($validated['nama_wisata']);
        }

        // Handle file upload
        if ($request->hasFile('gambar')) {
            // Delete old photo
            if ($wisata->gambar) {
                Storage::disk('public')->delete($wisata->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('wisatas', 'public');
        }

        $wisata->update($validated);

        return redirect()->route('wisatas.index')->with('success', 'Wisata berhasil diperbarui!');
    }

    public function destroy(Wisata $wisata)
    {
        // Delete photo if exists
        if ($wisata->gambar) {
            Storage::disk('public')->delete($wisata->gambar);
        }

        $wisata->delete();

        return redirect()->route('wisatas.index')->with('success', 'Wisata berhasil dihapus!');
    }
}