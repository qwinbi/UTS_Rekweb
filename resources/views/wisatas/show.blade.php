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
                                     class="img-fluid rounded"
                                     onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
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
                                <div class="info-value fs-5 text-maroon">{{ $wisata->nama_tempat }}</div>
                            </div>
                            
                            <div class="info-group">
                                <div class="info-label">Lokasi</div>
                                <div class="info-value">
                                    <i class="bi bi-geo-alt text-muted"></i> {{ $wisata->lokasi }}
                                </div>
                            </div>
                            
                            <div class="info-group">
                                <div class="info-label">Kategori</div>
                                <div class="info-value">
                                    <span class="badge badge-{{ $wisata->kategori }} fs-6">
                                        {{ ucfirst($wisata->kategori) }}
                                    </span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-group">
                                        <div class="info-label">Rating</div>
                                        <div class="info-value">
                                            @if($wisata->rating > 0)
                                                <span class="text-warning">
                                                    <i class="bi bi-star-fill"></i> 
                                                    {{ number_format($wisata->rating, 1) }} / 5.0
                                                </span>
                                            @else
                                                <span class="text-muted">Belum ada rating</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-group">
                                        <div class="info-label">Harga Tiket</div>
                                        <div class="info-value">
                                            @if($wisata->harga_tiket > 0)
                                                <span class="text-success fw-bold">
                                                    Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-success fw-bold">Gratis</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="info-group">
                                <div class="info-label">Jam Operasional</div>
                                <div class="info-value">
                                    @if($wisata->jam_buka && $wisata->jam_tutup)
                                        <span class="fw-bold">
                                            {{ $wisata->jam_buka->format('H:i') }} - {{ $wisata->jam_tutup->format('H:i') }}
                                        </span>
                                    @else
                                        <span class="text-muted">Tidak tersedia</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="info-group">
                                <div class="info-label">Deskripsi</div>
                                <div class="info-value" style="text-align: justify; line-height: 1.6;">
                                    {{ $wisata->deskripsi }}
                                </div>
                            </div>
                            
                            <div class="info-group">
                                <div class="info-label">Status</div>
                                <div class="info-value">
                                    @if($wisata->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif
                                </div>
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
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <small class="text-muted d-block">Terakhir Diupdate</small>
                                <strong>{{ $wisata->updated_at->format('d M Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <small class="text-muted d-block">Status</small>
                                @if($wisata->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Navigation -->
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-compass"></i> Navigasi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('wisatas.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-list"></i> Semua Wisata
                    </a>
                    <a href="{{ route('paket-perjalanans.index') }}" class="btn btn-outline-info">
                        <i class="bi bi-briefcase"></i> Lihat Paket
                    </a>
                    <a href="{{ route('penginapans.index') }}" class="btn btn-outline-success">
                        <i class="bi bi-house"></i> Cari Penginapan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection