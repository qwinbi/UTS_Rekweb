@extends('layouts.app')

@section('content')
<div class="card fade-in-up">
    <div class="card-header">
        <h4><i class="fas fa-edit me-2"></i>Edit Wisata</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('wisata.update', $wisata->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_tempat" class="form-label">Nama Tempat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_tempat') is-invalid @enderror" 
                               id="nama_tempat" name="nama_tempat" value="{{ old('nama_tempat', $wisata->nama_tempat) }}" required>
                        @error('nama_tempat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                               id="lokasi" name="lokasi" value="{{ old('lokasi', $wisata->lokasi) }}" required>
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Alam" {{ old('kategori', $wisata->kategori) == 'Alam' ? 'selected' : '' }}>🌿 Alam</option>
                            <option value="Sejarah" {{ old('kategori', $wisata->kategori) == 'Sejarah' ? 'selected' : '' }}>🏛️ Sejarah</option>
                            <option value="Budaya" {{ old('kategori', $wisata->kategori) == 'Budaya' ? 'selected' : '' }}>🎭 Budaya</option>
                            <option value="Belanja" {{ old('kategori', $wisata->kategori) == 'Belanja' ? 'selected' : '' }}>🛍️ Belanja</option>
                            <option value="Kuliner" {{ old('kategori', $wisata->kategori) == 'Kuliner' ? 'selected' : '' }}>🍜 Kuliner</option>
                            <option value="Modern" {{ old('kategori', $wisata->kategori) == 'Modern' ? 'selected' : '' }}>🏙️ Modern</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Wisata</label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                               id="foto" name="foto" accept="image/*"
                               onchange="previewImage(this)">
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Kosongkan jika tidak ingin mengubah foto</div>
                        
                        <!-- Current Image -->
                        @if($wisata->foto)
                            <div class="mt-3">
                                <label class="form-label">Foto Saat Ini:</label>
                                <div class="text-center">
                                    <img src="{{ asset('images/wisata/' . $wisata->foto) }}" 
                                         alt="{{ $wisata->nama_tempat }}" 
                                         class="img-fluid rounded" style="max-height: 200px;">
                                    <div class="mt-1">
                                        <small class="text-muted">{{ $wisata->foto }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- New Image Preview -->
                        <div class="mt-3 text-center">
                            <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 200px; display: none;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                          id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update Wisata
                </button>
                <a href="{{ route('wisata.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endsection