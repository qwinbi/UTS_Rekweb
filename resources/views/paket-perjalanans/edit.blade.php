@extends('layouts.app')

@section('title', 'Edit Paket Perjalanan - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-gradient">
                    <i class="bi bi-pencil"></i> Edit Paket Perjalanan
                </h1>
                <p class="lead">Edit data paket: {{ $paketPerjalanan->nama_paket }}</p>
            </div>
            <a href="{{ route('paket-perjalanans.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center stagger-item">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-briefcase"></i> Form Edit Paket Perjalanan
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('paket-perjalanans.update', $paketPerjalanan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="nama_paket" class="form-label">Nama Paket *</label>
                        <input type="text" class="form-control @error('nama_paket') is-invalid @enderror" 
                               id="nama_paket" name="nama_paket" 
                               value="{{ old('nama_paket', $paketPerjalanan->nama_paket) }}" required>
                        @error('nama_paket')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="harga" class="form-label">Harga (Rp) *</label>
                                <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                       id="harga" name="harga" 
                                       value="{{ old('harga', $paketPerjalanan->harga) }}" 
                                       min="0" required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="durasi" class="form-label">Durasi (Hari) *</label>
                                <input type="number" class="form-control @error('durasi') is-invalid @enderror" 
                                       id="durasi" name="durasi" 
                                       value="{{ old('durasi', $paketPerjalanan->durasi) }}" 
                                       min="1" required>
                                @error('durasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="min_orang" class="form-label">Minimal Orang *</label>
                                <input type="number" class="form-control @error('min_orang') is-invalid @enderror" 
                                       id="min_orang" name="min_orang" 
                                       value="{{ old('min_orang', $paketPerjalanan->min_orang) }}" 
                                       min="1" required>
                                @error('min_orang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="max_orang" class="form-label">Maksimal Orang</label>
                                <input type="number" class="form-control @error('max_orang') is-invalid @enderror" 
                                       id="max_orang" name="max_orang" 
                                       value="{{ old('max_orang', $paketPerjalanan->max_orang) }}" 
                                       min="1">
                                @error('max_orang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fasilitas" class="form-label">Fasilitas *</label>
                        <textarea class="form-control @error('fasilitas') is-invalid @enderror" 
                                  id="fasilitas" name="fasilitas" rows="3" required>{{ old('fasilitas', $paketPerjalanan->fasilitas) }}</textarea>
                        @error('fasilitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi" class="form-label">Deskripsi *</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $paketPerjalanan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="itinerary" class="form-label">Itinerary (Rencana Perjalanan)</label>
                        <textarea class="form-control @error('itinerary') is-invalid @enderror" 
                                  id="itinerary" name="itinerary" rows="4">{{ old('itinerary', $paketPerjalanan->itinerary) }}</textarea>
                        @error('itinerary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="syarat_ketentuan" class="form-label">Syarat & Ketentuan</label>
                        <textarea class="form-control @error('syarat_ketentuan') is-invalid @enderror" 
                                  id="syarat_ketentuan" name="syarat_ketentuan" rows="3">{{ old('syarat_ketentuan', $paketPerjalanan->syarat_ketentuan) }}</textarea>
                        @error('syarat_ketentuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_popular" name="is_popular" 
                                   value="1" {{ old('is_popular', $paketPerjalanan->is_popular) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_popular">
                                Tandai sebagai Paket Popular
                            </label>
                        </div>
                    </div>

                    @if(auth()->user()->isAdmin())
                    <div class="form-group">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', $paketPerjalanan->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Status Aktif
                            </label>
                        </div>
                    </div>
                    @endif

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> Update Paket
                        </button>
                        <a href="{{ route('paket-perjalanans.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection