@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Wisata</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('wisata.update', $wisata->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_tempat" class="form-label">Nama Tempat</label>
                <input type="text" class="form-control @error('nama_tempat') is-invalid @enderror" 
                       id="nama_tempat" name="nama_tempat" value="{{ old('nama_tempat', $wisata->nama_tempat) }}" required>
                @error('nama_tempat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                       id="lokasi" name="lokasi" value="{{ old('lokasi', $wisata->lokasi) }}" required>
                @error('lokasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Alam" {{ old('kategori', $wisata->kategori) == 'Alam' ? 'selected' : '' }}>Alam</option>
                    <option value="Sejarah" {{ old('kategori', $wisata->kategori) == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                    <option value="Budaya" {{ old('kategori', $wisata->kategori) == 'Budaya' ? 'selected' : '' }}>Budaya</option>
                    <option value="Belanja" {{ old('kategori', $wisata->kategori) == 'Belanja' ? 'selected' : '' }}>Belanja</option>
                    <option value="Modern" {{ old('kategori', $wisata->kategori) == 'Modern' ? 'selected' : '' }}>Modern</option>
                </select>
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                          id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                       id="foto" name="foto" accept="image/*">
                @if($wisata->foto)
                    <div class="mt-2">
                        <img src="{{ asset('images/wisata/' . $wisata->foto) }}" alt="{{ $wisata->nama_tempat }}" style="max-width: 200px;">
                    </div>
                @endif
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection