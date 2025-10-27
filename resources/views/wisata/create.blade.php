@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="vielunaid-card vielunaid-fade-in-up">
            <div class="vielunaid-card-header">
                <h4><i class="fas fa-{{ isset($wisata) ? 'edit' : 'plus-circle' }} me-2"></i>
                    {{ isset($wisata) ? 'Edit Wisata' : 'Tambah Wisata Baru' }}
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ isset($wisata) ? route('wisata.update', $wisata->id) : route('wisata.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($wisata))
                        @method('PUT')
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_tempat" class="vielunaid-form-label">Nama Tempat</label>
                                <input type="text" class="form-control vielunaid-form-control" 
                                       id="nama_tempat" name="nama_tempat" 
                                       value="{{ old('nama_tempat', $wisata->nama_tempat ?? '') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="lokasi" class="vielunaid-form-label">Lokasi</label>
                                <input type="text" class="form-control vielunaid-form-control" 
                                       id="lokasi" name="lokasi" 
                                       value="{{ old('lokasi', $wisata->lokasi ?? '') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="kategori" class="vielunaid-form-label">Kategori</label>
                                <select class="form-control vielunaid-form-control" id="kategori" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Alam" {{ old('kategori', $wisata->kategori ?? '') == 'Alam' ? 'selected' : '' }}>Alam</option>
                                    <option value="Sejarah" {{ old('kategori', $wisata->kategori ?? '') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                                    <option value="Budaya" {{ old('kategori', $wisata->kategori ?? '') == 'Budaya' ? 'selected' : '' }}>Budaya</option>
                                    <option value="Belanja" {{ old('kategori', $wisata->kategori ?? '') == 'Belanja' ? 'selected' : '' }}>Belanja</option>
                                    <option value="Kuliner" {{ old('kategori', $wisata->kategori ?? '') == 'Kuliner' ? 'selected' : '' }}>Kuliner</option>
                                    <option value="Modern" {{ old('kategori', $wisata->kategori ?? '') == 'Modern' ? 'selected' : '' }}>Modern</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="foto" class="vielunaid-form-label">Foto Wisata</label>
                                <input type="file" class="form-control vielunaid-form-control" 
                                       id="foto" name="foto" accept="image/*"
                                       {{ !isset($wisata) ? 'required' : '' }}>
                                <div class="vielunaid-form-text">Format: JPG, PNG, GIF. Maksimal 2MB</div>
                                
                                @if(isset($wisata) && $wisata->foto)
                                <div class="mt-3">
                                    <label class="vielunaid-form-label">Foto Saat Ini:</label>
                                    <img src="{{ asset('images/wisata/' . $wisata->foto) }}" 
                                         class="vielunaid-img" style="max-height: 150px;">
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="vielunaid-form-label">Deskripsi</label>
                        <textarea class="form-control vielunaid-form-control" 
                                  id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $wisata->deskripsi ?? '') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="vielunaid-btn vielunaid-btn-primary">
                            <i class="fas fa-save me-2"></i>{{ isset($wisata) ? 'Update' : 'Simpan' }} Wisata
                        </button>
                        <a href="{{ route('wisata.index') }}" class="vielunaid-btn vielunaid-btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection