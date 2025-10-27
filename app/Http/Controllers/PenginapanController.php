<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenginapanController extends Controller
{
    public function index()
    {
        $penginapans = Penginapan::latest()->get();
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
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('penginapans', 'public');
        }

        Penginapan::create($validated);

        return redirect()->route('penginapans.index')->with('success', 'Penginapan berhasil ditambahkan!');
    }

    public function show(Penginapan $penginapan)
    {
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
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('foto')) {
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
        if ($penginapan->foto) {
            Storage::disk('public')->delete($penginapan->foto);
        }

        $penginapan->delete();

        return redirect()->route('penginapans.index')->with('success', 'Penginapan berhasil dihapus!');
    }
}