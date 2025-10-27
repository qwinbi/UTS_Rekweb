<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WisataController extends Controller
{
    public function index(Request $request)
    {
        $query = Wisata::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_tempat', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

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
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('wisatas', 'public');
        }

        Wisata::create($validated);

        return redirect()->route('wisatas.index')->with('success', 'Wisata berhasil ditambahkan!');
    }

    public function show(Wisata $wisata)
    {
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
        ]);

        if ($request->hasFile('foto')) {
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
        if ($wisata->foto) {
            Storage::disk('public')->delete($wisata->foto);
        }

        $wisata->delete();

        return redirect()->route('wisatas.index')->with('success', 'Wisata berhasil dihapus!');
    }
}