@extends('layouts.app')

@section('title', 'Edit Paket Perjalanan - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-pencil"></i> Edit Paket Perjalanan
        </h1>
        <a href="{{ route('admin.paket-perjalanans.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Paket Perjalanan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.paket-perjalanans.update', $paket) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_paket" class="form-label">Nama Paket <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_paket') is-invalid @enderror" 
                                   id="nama_paket" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}" required>
                            @error('nama_paket')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                       id="harga" name="harga" value="{{ old('harga', $paket->harga) }}" min="0" required>
                            </div>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="durasi" class="form-label">Durasi (hari) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('durasi') is-invalid @enderror" 
                                           id="durasi" name="durasi" value="{{ old('durasi', $paket->durasi) }}" min="1" required>
                                    @error('durasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="min_orang" class="form-label">Minimal Orang <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('min_orang') is-invalid @enderror" 
                                           id="min_orang" name="min_orang" value="{{ old('min_orang', $paket->min_orang) }}" min="1" required>
                                    @error('min_orang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="max_orang" class="form-label">Maksimal Orang</label>
                            <input type="number" class="form-control @error('max_orang') is-invalid @enderror" 
                                   id="max_orang" name="max_orang" value="{{ old('max_orang', $paket->max_orang) }}" min="1">
                            @error('max_orang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Paket</label>
                            @if($paket->gambar)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $paket->gambar) }}" 
                                     alt="{{ $paket->nama_paket }}" 
                                     class="img-thumbnail" 
                                     width="150">
                                <div class="form-text">Gambar saat ini</div>
                            </div>
                            @endif
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" 
                                   id="gambar" name="gambar" accept="image/*">
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Kosongkan jika tidak ingin mengubah gambar.</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="fasilitas" class="form-label">Fasilitas <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('fasilitas') is-invalid @enderror" 
                                      id="fasilitas" name="fasilitas" rows="4" required>{{ old('fasilitas', $paket->fasilitas) }}</textarea>
                            @error('fasilitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $paket->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="itinerary" class="form-label">Itinerary (Rencana Perjalanan)</label>
                            <textarea class="form-control @error('itinerary') is-invalid @enderror" 
                                      id="itinerary" name="itinerary" rows="3">{{ old('itinerary', $paket->itinerary) }}</textarea>
                            @error('itinerary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="syarat_ketentuan" class="form-label">Syarat & Ketentuan</label>
                            <textarea class="form-control @error('syarat_ketentuan') is-invalid @enderror" 
                                      id="syarat_ketentuan" name="syarat_ketentuan" rows="3">{{ old('syarat_ketentuan', $paket->syarat_ketentuan) }}</textarea>
                            @error('syarat_ketentuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" {{ old('is_active', $paket->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_popular" name="is_popular" 
                                       value="1" {{ old('is_popular', $paket->is_popular) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_popular">Tandai sebagai Popular</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.paket-perjalanans.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Paket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection