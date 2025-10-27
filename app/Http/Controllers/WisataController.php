<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WisataController extends Controller
{
    public function index(Request $request)
    {
        $query = Wisata::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_tempat', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        // Only show active wisata
        $query->where('is_active', true);

        $wisatas = $query->latest()->get();
        
        return view('wisatas.index', compact('wisatas'));
    }

    public function create()
    {
        return view('wisatas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tempat' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|in:alam,budaya,kuliner,modern',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'rating' => 'nullable|numeric|min:0|max:5',
            'jam_buka' => 'nullable|date_format:H:i',
            'jam_tutup' => 'nullable|date_format:H:i',
            'harga_tiket' => 'nullable|numeric|min:0',
        ]);

        // Generate slug
        $validated['slug'] = Str::slug($validated['nama_tempat']);
        $validated['is_active'] = true;

        // Handle file upload
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('wisatas', 'public');
        }

        // Set default values if not provided
        $validated['rating'] = $validated['rating'] ?? 0;
        $validated['harga_tiket'] = $validated['harga_tiket'] ?? 0;

        Wisata::create($validated);

        return redirect()->route('wisatas.index')->with('success', 'Wisata berhasil ditambahkan!');
    }

    public function show(Wisata $wisata)
    {
        // Check if wisata is active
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
            'nama_tempat' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|in:alam,budaya,kuliner,modern',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'rating' => 'nullable|numeric|min:0|max:5',
            'jam_buka' => 'nullable|date_format:H:i',
            'jam_tutup' => 'nullable|date_format:H:i',
            'harga_tiket' => 'nullable|numeric|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        // Update slug if nama_tempat changed
        if ($wisata->isDirty('nama_tempat')) {
            $validated['slug'] = Str::slug($validated['nama_tempat']);
        }

        // Handle file upload
        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($wisata->foto) {
                Storage::disk('public')->delete($wisata->foto);
            }
            $validated['foto'] = $request->file('foto')->store('wisatas', 'public');
        }

        $wisata->update($validated);

        return redirect()->route('wisatas.index')->with('success', 'Wisata berhasil diperbarui!');
    }

    public function destroy(Wisata $wisata)
    {
        // Delete photo if exists
        if ($wisata->foto) {
            Storage::disk('public')->delete($wisata->foto);
        }

        $wisata->delete();

        return redirect()->route('wisatas.index')->with('success', 'Wisata berhasil dihapus!');
    }
}