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

                    <div class="form-group">
                        <label for="foto" class="form-label">Foto Wisata</label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                               id="foto" name="foto" accept="image/*">
                        <div class="form-text">
                            Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG, JPEG. Maksimal: 5MB
                        </div>
                        @if($wisata->foto)
                            <div class="mt-2">
                                <label class="form-label">Foto Saat Ini:</label>
                                <div>
                                    <img src="{{ asset('storage/' . $wisata->foto) }}" 
                                         alt="{{ $wisata->nama_tempat }}" 
                                         class="img-thumbnail" width="150">
                                </div>
                            </div>
                        @endif
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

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