@extends('layouts.app')

@section('title', 'Edit Penginapan - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-pencil"></i> Edit Penginapan
        </h1>
        <a href="{{ route('admin.penginapans.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Penginapan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.penginapans.update', $penginapan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Penginapan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama', $penginapan->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                                   id="lokasi" name="lokasi" value="{{ old('lokasi', $penginapan->lokasi) }}" required>
                            @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga_per_malam" class="form-label">Harga Per Malam <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('harga_per_malam') is-invalid @enderror" 
                                       id="harga_per_malam" name="harga_per_malam" 
                                       value="{{ old('harga_per_malam', $penginapan->harga_per_malam) }}" min="0" required>
                            </div>
                            @error('harga_per_malam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tipe" class="form-label">Tipe Penginapan <span class="text-danger">*</span></label>
                            <select class="form-select @error('tipe') is-invalid @enderror" id="tipe" name="tipe" required>
                                <option value="">Pilih Tipe</option>
                                <option value="hotel" {{ old('tipe', $penginapan->tipe) == 'hotel' ? 'selected' : '' }}>Hotel</option>
                                <option value="villa" {{ old('tipe', $penginapan->tipe) == 'villa' ? 'selected' : '' }}>Villa</option>
                                <option value="guest_house" {{ old('tipe', $penginapan->tipe) == 'guest_house' ? 'selected' : '' }}>Guest House</option>
                                <option value="resort" {{ old('tipe', $penginapan->tipe) == 'resort' ? 'selected' : '' }}>Resort</option>
                            </select>
                            @error('tipe')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Penginapan</label>
                            @if($penginapan->gambar)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $penginapan->gambar) }}" 
                                     alt="{{ $penginapan->nama }}" 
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
                            <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $penginapan->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="fasilitas" class="form-label">Fasilitas <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('fasilitas') is-invalid @enderror" 
                                      id="fasilitas" name="fasilitas" rows="5" required>{{ old('fasilitas', $penginapan->fasilitas) }}</textarea>
                            @error('fasilitas')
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
                                       value="1" {{ old('is_active', $penginapan->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_rekomendasi" name="is_rekomendasi" 
                                       value="1" {{ old('is_rekomendasi', $penginapan->is_rekomendasi) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_rekomendasi">Tandai sebagai Rekomendasi</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.penginapans.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Penginapan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection