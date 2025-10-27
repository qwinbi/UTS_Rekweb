@extends('layouts.app')

@section('title', $wisata->nama_tempat . ' - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-gradient">{{ $wisata->nama_tempat }}</h1>
                <p class="lead">Detail informasi tempat wisata</p>
            </div>
            <a href="{{ route('wisatas.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Wisata
            </a>
        </div>
    </div>
</div>

<div class="row stagger-item">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle"></i> Informasi Wisata
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($wisata->foto)
                            <div class="detail-image">
                                <img src="{{ asset('storage/' . $wisata->foto) }}" 
                                     alt="{{ $wisata->nama_tempat }}" 
                                     class="img-fluid rounded">
                            </div>
                        @else
                            <div class="text-center py-4 bg-light rounded">
                                <i class="bi bi-image text-muted fs-1"></i>
                                <p class="text-muted mt-2">Tidak ada foto</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="detail-info">
                            <div class="info-group">
                                <div class="info-label">Nama Tempat</div>
                                <div class="info-value">{{ $wisata->nama_tempat }}</div>
                            </div>
                            
                            <div class="info-group">
                                <div class="info-label">Lokasi</div>
                                <div class="info-value">
                                    <i class="bi bi-geo-alt"></i> {{ $wisata->lokasi }}
                                </div>
                            </div>
                            
                            <div class="info-group">
                                <div class="info-label">Kategori</div>
                                <div class="info-value">
                                    <span class="badge badge-{{ $wisata->kategori }}">
                                        {{ ucfirst($wisata->kategori) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="info-group">
                                <div class="info-label">Deskripsi</div>
                                <div class="info-value">{{ $wisata->deskripsi }}</div>
                            </div>
                            
                            <div class="info-group">
                                <div class="info-label">Ditambahkan Pada</div>
                                <div class="info-value">
                                    {{ $wisata->created_at->format('d F Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Action Buttons for Admin -->
        @if(auth()->user()->isAdmin())
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-gear"></i> Aksi
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="d-grid gap-2">
                    <a href="{{ route('wisatas.edit', $wisata) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Wisata
                    </a>
                    <form action="{{ route('wisatas.destroy', $wisata) }}" method="POST" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Apakah Anda yakin ingin menghapus wisata ini?')">
                            <i class="bi bi-trash"></i> Hapus Wisata
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Additional Info -->
        <div class="card shadow-sm border-0">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-square"></i> Informasi Tambahan
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="bg-maroon text-white rounded p-3 mb-3">
                        <i class="bi bi-compass fs-1"></i>
                        <h6 class="mt-2 mb-0">Wisata {{ ucfirst($wisata->kategori) }}</h6>
                    </div>
                    <p class="text-muted small">
                        Data terakhir diperbarui: 
                        {{ $wisata->updated_at->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection