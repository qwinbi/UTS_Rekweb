<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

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
            'nama_tempat' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'kategori' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time().'.'.$foto->getClientOriginalExtension();
            $foto->move(public_path('images/wisata'), $filename);
            $data['foto'] = $filename;
        }

        Wisata::create($data);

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
            'nama_tempat' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'kategori' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($wisata->foto && file_exists(public_path('images/wisata/'.$wisata->foto))) {
                unlink(public_path('images/wisata/'.$wisata->foto));
            }

            $foto = $request->file('foto');
            $filename = time().'.'.$foto->getClientOriginalExtension();
            $foto->move(public_path('images/wisata'), $filename);
            $data['foto'] = $filename;
        }

        $wisata->update($data);

        return redirect()->route('wisata.index')->with('success', 'Wisata berhasil diperbarui.');
    }

    public function destroy(Wisata $wisata)
    {
        // Hapus foto jika ada
        if ($wisata->foto && file_exists(public_path('images/wisata/'.$wisata->foto))) {
            unlink(public_path('images/wisata/'.$wisata->foto));
        }

        $wisata->delete();

        return redirect()->route('wisata.index')->with('success', 'Wisata berhasil dihapus.');
    }
}