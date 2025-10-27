@extends('layouts.app')

@section('title', 'Edit Wisata - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-gradient">
                    <i class="bi bi-pencil"></i> Edit Wisata
                </h1>
                <p class="lead">Edit data wisata: {{ $wisata->nama_tempat }}</p>
            </div>
            <a href="{{ route('wisatas.index') }}" class="btn-back">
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
                    <i class="bi bi-geo-alt"></i> Form Edit Wisata
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('wisatas.update', $wisata) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_tempat" class="form-label">Nama Tempat *</label>
                                <input type="text" class="form-control @error('nama_tempat') is-invalid @enderror" 
                                       id="nama_tempat" name="nama_tempat" 
                                       value="{{ old('nama_tempat', $wisata->nama_tempat) }}" required>
                                @error('nama_tempat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lokasi" class="form-label">Lokasi *</label>
                                <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                                       id="lokasi" name="lokasi" 
                                       value="{{ old('lokasi', $wisata->lokasi) }}" required>
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="kategori" class="form-label">Kategori *</label>
                        <select class="form-select @error('kategori') is-invalid @enderror" 
                                id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="alam" {{ old('kategori', $wisata->kategori) == 'alam' ? 'selected' : '' }}>Alam</option>
                            <option value="budaya" {{ old('kategori', $wisata->kategori) == 'budaya' ? 'selected' : '' }}>Budaya</option>
                            <option value="kuliner" {{ old('kategori', $wisata->kategori) == 'kuliner' ? 'selected' : '' }}>Kuliner</option>
                            <option value="modern" {{ old('kategori', $wisata->kategori) == 'modern' ? 'selected' : '' }}>Modern</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi" class="form-label">Deskripsi *</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="rating" class="form-label">Rating</label>
                                <input type="number" class="form-control @error('rating') is-invalid @enderror" 
                                       id="rating" name="rating" 
                                       min="0" max="5" step="0.1" 
                                       value="{{ old('rating', $wisata->rating) }}">
                                @error('rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="harga_tiket" class="form-label">Harga Tiket (Rp)</label>
                                <input type="number" class="form-control @error('harga_tiket') is-invalid @enderror" 
                                       id="harga_tiket" name="harga_tiket" 
                                       min="0" value="{{ old('harga_tiket', $wisata->harga_tiket) }}">
                                @error('harga_tiket')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="foto" class="form-label">Foto Wisata</label>
                                <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                       id="foto" name="foto" accept="image/*">
                                <div class="form-text">
                                    Biarkan kosong jika tidak ingin mengubah foto
                                </div>
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jam_buka" class="form-label">Jam Buka</label>
                                <input type="time" class="form-control @error('jam_buka') is-invalid @enderror" 
                                       id="jam_buka" name="jam_buka" 
                                       value="{{ old('jam_buka', $wisata->jam_buka ? $wisata->jam_buka->format('H:i') : '') }}">
                                @error('jam_buka')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jam_tutup" class="form-label">Jam Tutup</label>
                                <input type="time" class="form-control @error('jam_tutup') is-invalid @enderror" 
                                       id="jam_tutup" name="jam_tutup" 
                                       value="{{ old('jam_tutup', $wisata->jam_tutup ? $wisata->jam_tutup->format('H:i') : '') }}">
                                @error('jam_tutup')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if(auth()->user()->isAdmin())
                    <div class="form-group">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', $wisata->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Status Aktif
                            </label>
                        </div>
                    </div>
                    @endif

                    @if($wisata->foto)
                    <div class="form-group">
                        <label class="form-label">Foto Saat Ini:</label>
                        <div>
                            <img src="{{ asset('storage/' . $wisata->foto) }}" 
                                 alt="{{ $wisata->nama_tempat }}" 
                                 class="img-thumbnail" width="200">
                            <div class="form-text mt-1">
                                <a href="{{ asset('storage/' . $wisata->foto) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i> Lihat Full Size
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> Update Wisata
                        </button>
                        <a href="{{ route('wisatas.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection