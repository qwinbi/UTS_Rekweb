<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penginapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenginapanController extends Controller
{
    public function index()
    {
        $penginapans = Penginapan::latest()->get();
        return view('admin.penginapan.index', compact('penginapans'));
    }

    public function create()
    {
        return view('admin.penginapan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'tipe' => 'required|string|in:hotel,villa,guest_house,resort',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_rekomendasi' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('penginapan', 'public');
        }

        Penginapan::create($validated);

        return redirect()->route('admin.penginapans.index')->with('success', 'Penginapan berhasil ditambahkan!');
    }

    public function edit(Penginapan $penginapan)
    {
        return view('admin.penginapan.edit', compact('penginapan'));
    }

    public function update(Request $request, Penginapan $penginapan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'tipe' => 'required|string|in:hotel,villa,guest_house,resort',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_rekomendasi' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($penginapan->gambar) {
                Storage::disk('public')->delete($penginapan->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('penginapan', 'public');
        }

        $penginapan->update($validated);

        return redirect()->route('admin.penginapans.index')->with('success', 'Penginapan berhasil diperbarui!');
    }

    public function destroy(Penginapan $penginapan)
    {
        // Delete image if exists
        if ($penginapan->gambar) {
            Storage::disk('public')->delete($penginapan->gambar);
        }

        $penginapan->delete();

        return redirect()->route('admin.penginapans.index')->with('success', 'Penginapan berhasil dihapus!');
    }
}