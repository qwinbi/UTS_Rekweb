@extends('layouts.app')

@section('title', 'Tambah Wisata - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-gradient">
                    <i class="bi bi-plus-circle"></i> Tambah Wisata Baru
                </h1>
                <p class="lead">Tambahkan tempat wisata baru ke dalam sistem</p>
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
                    <i class="bi bi-geo-alt"></i> Form Tambah Wisata
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('wisatas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_tempat" class="form-label">Nama Tempat *</label>
                                <input type="text" class="form-control @error('nama_tempat') is-invalid @enderror" 
                                       id="nama_tempat" name="nama_tempat" 
                                       value="{{ old('nama_tempat') }}" 
                                       placeholder="Masukkan nama tempat wisata" required>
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
                                       value="{{ old('lokasi') }}" 
                                       placeholder="Masukkan lokasi wisata" required>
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
                            <option value="alam" {{ old('kategori') == 'alam' ? 'selected' : '' }}>Alam</option>
                            <option value="budaya" {{ old('kategori') == 'budaya' ? 'selected' : '' }}>Budaya</option>
                            <option value="kuliner" {{ old('kategori') == 'kuliner' ? 'selected' : '' }}>Kuliner</option>
                            <option value="modern" {{ old('kategori') == 'modern' ? 'selected' : '' }}>Modern</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi" class="form-label">Deskripsi *</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" 
                                  placeholder="Masukkan deskripsi lengkap tentang tempat wisata" required>{{ old('deskripsi') }}</textarea>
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
                                       value="{{ old('rating', 0) }}"
                                       placeholder="0-5">
                                <div class="form-text">Skala 0-5</div>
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
                                       min="0" value="{{ old('harga_tiket', 0) }}"
                                       placeholder="0 untuk gratis">
                                @error('harga_tiket')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="foto" class="form-label">Foto Wisata *</label>
                                <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                       id="foto" name="foto" accept="image/*" required>
                                <div class="form-text">
                                    Format: JPG, PNG, JPEG. Maksimal ukuran: 5MB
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
                                       value="{{ old('jam_buka') }}">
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
                                       value="{{ old('jam_tutup') }}">
                                @error('jam_tutup')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> Simpan Wisata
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fotoInput = document.getElementById('foto');
        if (fotoInput) {
            fotoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const existingPreview = document.getElementById('image-preview');
                        if (existingPreview) {
                            existingPreview.remove();
                        }
                        
                        const preview = document.createElement('div');
                        preview.id = 'image-preview';
                        preview.className = 'mt-3';
                        preview.innerHTML = `
                            <label class="form-label">Preview:</label>
                            <div class="border rounded p-3 text-center">
                                <img src="${e.target.result}" class="img-fluid rounded" style="max-height: 200px;" alt="Preview">
                                <div class="mt-2">
                                    <small class="text-muted">${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
                                </div>
                            </div>
                        `;
                        fotoInput.parentNode.appendChild(preview);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush