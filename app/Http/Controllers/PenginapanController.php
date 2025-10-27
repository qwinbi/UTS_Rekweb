<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PenginapanController extends Controller
{
    public function index()
    {
        // UBAH: get() menjadi paginate(12)
        $penginapans = Penginapan::where('is_active', true)->latest()->paginate(12);
        return view('penginapans.index', compact('penginapans'));
    }

    public function create()
    {
        return view('penginapans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penginapan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:255',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'harga_per_malam' => 'required|numeric|min:0',
            'tipe' => 'required|in:hotel,villa,guest_house,homestay,resort',
            'bintang' => 'nullable|integer|min:1|max:5',
            'fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_rekomendasi' => 'sometimes|boolean',
        ]);

        // Generate slug and set defaults
        $validated['slug'] = Str::slug($validated['nama_penginapan']);
        $validated['is_active'] = true;
        $validated['rating'] = $validated['rating'] ?? 0;
        $validated['is_rekomendasi'] = $validated['is_rekomendasi'] ?? false;

        // Handle file upload
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('penginapans', 'public');
        }

        Penginapan::create($validated);

        return redirect()->route('penginapans.index')->with('success', 'Penginapan berhasil ditambahkan!');
    }

    public function show(Penginapan $penginapan)
    {
        if (!$penginapan->is_active && !auth()->user()->isAdmin()) {
            abort(404);
        }

        return view('penginapans.show', compact('penginapan'));
    }

    public function edit(Penginapan $penginapan)
    {
        return view('penginapans.edit', compact('penginapan'));
    }

    public function update(Request $request, Penginapan $penginapan)
    {
        $validated = $request->validate([
            'nama_penginapan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:255',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'harga_per_malam' => 'required|numeric|min:0',
            'tipe' => 'required|in:hotel,villa,guest_house,homestay,resort',
            'bintang' => 'nullable|integer|min:1|max:5',
            'fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_rekomendasi' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        // Update slug if nama_penginapan changed
        if ($penginapan->isDirty('nama_penginapan')) {
            $validated['slug'] = Str::slug($validated['nama_penginapan']);
        }

        // Handle file upload
        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($penginapan->foto) {
                Storage::disk('public')->delete($penginapan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('penginapans', 'public');
        }

        $penginapan->update($validated);

        return redirect()->route('penginapans.index')->with('success', 'Penginapan berhasil diperbarui!');
    }

    public function destroy(Penginapan $penginapan)
    {
        // Delete photo if exists
        if ($penginapan->foto) {
            Storage::disk('public')->delete($penginapan->foto);
        }

        $penginapan->delete();

        return redirect()->route('penginapans.index')->with('success', 'Penginapan berhasil dihapus!');
    }
}