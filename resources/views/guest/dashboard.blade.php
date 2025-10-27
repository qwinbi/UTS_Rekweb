@extends('layouts.app')

@section('title', 'Dashboard - Vielunaid')

@section('content')
<div class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="jumbotron bg-gradient-primary text-white rounded-lg shadow">
                <div class="container py-5">
                    <h1 class="display-4">
                        <i class="bi bi-compass"></i> Selamat Datang di Vielunaid!
                    </h1>
                    <p class="lead">Temukan pengalaman wisata terbaik di Yogyakarta dengan paket perjalanan dan penginapan pilihan.</p>
                    <hr class="my-4 bg-white">
                    <p>Jelajahi keindahan budaya, kuliner, dan destinasi menarik di Kota Gudeg.</p>
                    @if(auth()->user()->isAdmin())
                    <a class="btn btn-light btn-lg mt-3" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-shield-check"></i> Admin Panel
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Destinasi Wisata
                            </div>
                            <div class="h2 mb-0 font-weight-bold">{{ $totalWisata }}</div>
                            <p class="mb-0">Tempat wisata tersedia</p>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-geo-alt fa-3x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-primary-dark">
                    <a href="{{ route('wisatas.index') }}" class="text-white text-decoration-none">
                        Jelajahi Wisata <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Paket Perjalanan
                            </div>
                            <div class="h2 mb-0 font-weight-bold">{{ $totalPaket }}</div>
                            <p class="mb-0">Paket travel tersedia</p>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-briefcase fa-3x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-success-dark">
                    <a href="{{ route('paket-perjalanans.index') }}" class="text-white text-decoration-none">
                        Lihat Paket <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-info text-white shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Tempat Menginap
                            </div>
                            <div class="h2 mb-0 font-weight-bold">{{ $totalPenginapan }}</div>
                            <p class="mb-0">Penginapan pilihan</p>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-house fa-3x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-info-dark">
                    <a href="{{ route('penginapans.index') }}" class="text-white text-decoration-none">
                        Cari Penginapan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Packages Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 text-gray-800">
                    <i class="bi bi-star-fill text-warning"></i> Paket Popular
                </h2>
                <a href="{{ route('paket-perjalanans.index') }}" class="btn btn-outline-primary">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="row">
                @forelse($popularPackages as $package)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card shadow-sm h-100 package-card">
                        <div class="card-header bg-warning text-dark py-3">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-star-fill"></i> {{ $package->nama_paket }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge bg-primary">{{ $package->durasi }} Hari</span>
                                <span class="badge bg-success">Min. {{ $package->min_orang }} Orang</span>
                            </div>
                            <p class="card-text text-muted">{{ Str::limit($package->deskripsi, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="text-primary mb-0">Rp {{ number_format($package->harga, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('paket-perjalanans.show', $package) }}" class="btn btn-primary w-100">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <p class="text-muted mt-3">Belum ada paket popular tersedia</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recommended Accommodations -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 text-gray-800">
                    <i class="bi bi-house-heart text-danger"></i> Rekomendasi Penginapan
                </h2>
                <a href="{{ route('penginapans.index') }}" class="btn btn-outline-primary">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="row">
                @forelse($recommendedAccommodations as $accommodation)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-danger text-white py-3">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-heart-fill"></i> {{ $accommodation->nama }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge bg-info text-capitalize">{{ $accommodation->tipe }}</span>
                                <span class="badge bg-success">{{ $accommodation->lokasi }}</span>
                            </div>
                            <p class="card-text text-muted">{{ Str::limit($accommodation->deskripsi, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="text-primary mb-0">Rp {{ number_format($accommodation->harga_per_malam, 0, ',', '.') }}/malam</h5>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('penginapans.show', $accommodation) }}" class="btn btn-outline-danger w-100">
                                <i class="bi bi-info-circle"></i> Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-house display-1 text-muted"></i>
                        <p class="text-muted mt-3">Belum ada rekomendasi penginapan</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Featured Wisata -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 text-gray-800">
                    <i class="bi bi-geo-alt text-success"></i> Destinasi Unggulan
                </h2>
                <a href="{{ route('wisatas.index') }}" class="btn btn-outline-primary">
                    Jelajahi Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="row">
                @forelse($featuredWisata as $wisata)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-success text-white py-3">
                            <h5 class="card-title mb-0">{{ $wisata->nama }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text text-muted">{{ Str::limit($wisata->deskripsi, 120) }}</p>
                            <div class="mb-3">
                                <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $wisata->lokasi }}</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                @if($wisata->harga_tiket > 0)
                                <span class="h5 text-primary mb-0">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</span>
                                @else
                                <span class="badge bg-success">Gratis</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('wisatas.show', $wisata) }}" class="btn btn-outline-success w-100">
                                <i class="bi bi-eye"></i> Kunjungi
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-geo-alt display-1 text-muted"></i>
                        <p class="text-muted mt-3">Belum ada destinasi wisata</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
.jumbotron {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.bg-primary-dark { background-color: #2c5aa0 !important; }
.bg-success-dark { background-color: #1a7a4c !important; }
.bg-info-dark { background-color: #1c6b7c !important; }
.package-card {
    transition: transform 0.2s;
    border: 2px solid transparent;
}
.package-card:hover {
    transform: translateY(-5px);
    border-color: #ffc107;
}
.card {
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-2px);
}
</style>
@endsection