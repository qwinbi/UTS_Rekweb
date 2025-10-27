@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Penginapan</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('penginapan.update', $penginapan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_penginapan" class="form-label">Nama Penginapan</label>
                <input type="text" class="form-control @error('nama_penginapan') is-invalid @enderror" 
                       id="nama_penginapan" name="nama_penginapan" 
                       value="{{ old('nama_penginapan', $penginapan->nama_penginapan) }}" required>
                @error('nama_penginapan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                          id="alamat" name="alamat" rows="3" required>{{ old('alamat', $penginapan->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="kontak" class="form-label">Kontak</label>
                <input type="text" class="form-control @error('kontak') is-invalid @enderror" 
                       id="kontak" name="kontak" value="{{ old('kontak', $penginapan->kontak) }}" required>
                @error('kontak')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="harga_per_malam" class="form-label">Harga per Malam</label>
                <input type="number" class="form-control @error('harga_per_malam') is-invalid @enderror" 
                       id="harga_per_malam" name="harga_per_malam" 
                       value="{{ old('harga_per_malam', $penginapan->harga_per_malam) }}" required>
                @error('harga_per_malam')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="fasilitas" class="form-label">Fasilitas</label>
                <textarea class="form-control @error('fasilitas') is-invalid @enderror" 
                          id="fasilitas" name="fasilitas" rows="3">{{ old('fasilitas', $penginapan->fasilitas) }}</textarea>
                @error('fasilitas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection