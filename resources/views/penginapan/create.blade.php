@extends('layouts.app')

@section('content')
<div class="card fade-in-up">
    <div class="card-header">
        <h4><i class="fas fa-plus-circle me-2"></i>Tambah Penginapan</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('penginapan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_penginapan" class="form-label">Nama Penginapan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_penginapan') is-invalid @enderror" 
                               id="nama_penginapan" name="nama_penginapan" value="{{ old('nama_penginapan') }}" required>
                        @error('nama_penginapan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kontak" class="form-label">Kontak <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kontak') is-invalid @enderror" 
                               id="kontak" name="kontak" value="{{ old('kontak') }}" required>
                        @error('kontak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="harga_per_malam" class="form-label">Harga per Malam <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('harga_per_malam') is-invalid @enderror" 
                               id="harga_per_malam" name="harga_per_malam" value="{{ old('harga_per_malam') }}" required>
                        @error('harga_per_malam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Penginapan <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                               id="foto" name="foto" accept="image/*" required
                               onchange="previewImage(this)">
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB</div>
                        
                        <!-- Image Preview -->
                        <div class="mt-3 text-center">
                            <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 200px; display: none;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="fasilitas" class="form-label">Fasilitas</label>
                <textarea class="form-control @error('fasilitas') is-invalid @enderror" 
                          id="fasilitas" name="fasilitas" rows="3">{{ old('fasilitas') }}</textarea>
                @error('fasilitas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Simpan Penginapan
                </button>
                <a href="{{ route('penginapan.index') }}" class="btn btn-secondary">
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