<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use Illuminate\Http\Request;

class PenginapanController extends Controller
{
    public function index()
    {
        $penginapans = Penginapan::all();
        return view('penginapan.index', compact('penginapans'));
    }

    public function create()
    {
        return view('penginapan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penginapan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:50',
            'harga_per_malam' => 'required|integer',
            'fasilitas' => 'nullable|string'
        ]);

        Penginapan::create($request->all());

        return redirect()->route('penginapan.index')
                        ->with('success', 'Penginapan berhasil ditambahkan.');
    }

    public function show(Penginapan $penginapan)
    {
        return view('penginapan.show', compact('penginapan'));
    }

    public function edit(Penginapan $penginapan)
    {
        return view('penginapan.edit', compact('penginapan'));
    }

    public function update(Request $request, Penginapan $penginapan)
    {
        $request->validate([
            'nama_penginapan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:50',
            'harga_per_malam' => 'required|integer',
            'fasilitas' => 'nullable|string'
        ]);

        $penginapan->update($request->all());

        return redirect()->route('penginapan.index')
                        ->with('success', 'Penginapan berhasil diperbarui.');
    }

    public function destroy(Penginapan $penginapan)
    {
        $penginapan->delete();

        return redirect()->route('penginapan.index')
                        ->with('success', 'Penginapan berhasil dihapus.');
    }
}