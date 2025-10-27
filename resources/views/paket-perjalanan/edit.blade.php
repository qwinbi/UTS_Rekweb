@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Paket Perjalanan</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('paket-perjalanan.update', $paketPerjalanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_paket" class="form-label">Nama Paket</label>
                <input type="text" class="form-control @error('nama_paket') is-invalid @enderror" 
                       id="nama_paket" name="nama_paket" value="{{ old('nama_paket', $paketPerjalanan->nama_paket) }}" required>
                @error('nama_paket')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                       id="harga" name="harga" value="{{ old('harga', $paketPerjalanan->harga) }}" required>
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="durasi" class="form-label">Durasi</label>
                <input type="text" class="form-control @error('durasi') is-invalid @enderror" 
                       id="durasi" name="durasi" value="{{ old('durasi', $paketPerjalanan->durasi) }}" required>
                @error('durasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="fasilitas" class="form-label">Fasilitas</label>
                <textarea class="form-control @error('fasilitas') is-invalid @enderror" 
                          id="fasilitas" name="fasilitas" rows="3" required>{{ old('fasilitas', $paketPerjalanan->fasilitas) }}</textarea>
                @error('fasilitas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                          id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $paketPerjalanan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection