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

        if ($request->has('search')) {
            $query->where('nama_tempat', 'like', '%'.$request->search.'%')
                  ->orWhere('kategori', 'like', '%'.$request->search.'%');
        }

        $wisatas = $query->get();
        return view('wisata.index', compact('wisatas'));
    }

    public function create()
    {
        return view('wisata.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tempat' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            
            // Simpan file ke folder public/images/wisata
            $foto->move(public_path('images/wisata'), $filename);
        }

        // Simpan data wisata
        Wisata::create([
            'nama_tempat' => $request->nama_tempat,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'foto' => $filename
        ]);

        return redirect()->route('wisata.index')->with('success', 'Wisata berhasil ditambahkan.');
    }

    public function show(Wisata $wisata)
    {
        return view('wisata.show', compact('wisata'));
    }

    public function edit(Wisata $wisata)
    {
        return view('wisata.edit', compact('wisata'));
    }

    public function update(Request $request, Wisata $wisata)
    {
        $request->validate([
            'nama_tempat' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Handle file upload jika ada foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($wisata->foto && file_exists(public_path('images/wisata/' . $wisata->foto))) {
                unlink(public_path('images/wisata/' . $wisata->foto));
            }

            $foto = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('images/wisata'), $filename);
            $data['foto'] = $filename;
        }

        $wisata->update($data);

        return redirect()->route('wisata.index')->with('success', 'Wisata berhasil diperbarui.');
    }

    public function destroy(Wisata $wisata)
    {
        // Hapus foto jika ada
        if ($wisata->foto && file_exists(public_path('images/wisata/' . $wisata->foto))) {
            unlink(public_path('images/wisata/' . $wisata->foto));
        }

        $wisata->delete();

        return redirect()->route('wisata.index')->with('success', 'Wisata berhasil dihapus.');
    }
}