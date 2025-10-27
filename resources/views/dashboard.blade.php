@extends('layouts.app')

@section('title', 'Dashboard - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-gradient">Dashboard Vielunaid</h1>
                <p class="lead">Platform untuk eksplorasi wisata dan perjalanan di Jogja</p>
            </div>
            <div class="text-end">
                <span class="badge bg-{{ auth()->user()->isAdmin() ? 'maroon' : 'ucla-blue' }} fs-6">
                    <i class="bi bi-shield-check"></i> 
                    {{ auth()->user()->isAdmin() ? 'Admin' : 'Guest' }} Mode
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-5 stagger-item">
    <!-- Card Wisata -->
    <div class="col-md-4 mb-4 dashboard-card">
        <div class="card h-100 border-0">
            <div class="card-header-custom text-center">
                <i class="bi bi-geo-alt fs-1 mb-2"></i>
                <h5 class="card-title mb-0">Total Wisata</h5>
            </div>
            <div class="card-body-custom text-center py-4">
                <div class="stat-number">{{ $totalWisata }}</div>
                <p class="stat-label">Tempat wisata di Yogyakarta</p>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('wisatas.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-gear"></i> Kelola Wisata
                    </a>
                @else
                    <a href="{{ route('wisatas.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-eye"></i> Lihat Wisata
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Card Paket Perjalanan -->
    <div class="col-md-4 mb-4 dashboard-card">
        <div class="card h-100 border-0">
            <div class="card-header-custom text-center">
                <i class="bi bi-briefcase fs-1 mb-2"></i>
                <h5 class="card-title mb-0">Total Paket</h5>
            </div>
            <div class="card-body-custom text-center py-4">
                <div class="stat-number">{{ $totalPaket }}</div>
                <p class="stat-label">Paket perjalanan tersedia</p>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('paket-perjalanans.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-gear"></i> Kelola Paket
                    </a>
                @else
                    <a href="{{ route('paket-perjalanans.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-eye"></i> Lihat Paket
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Card Penginapan -->
    <div class="col-md-4 mb-4 dashboard-card">
        <div class="card h-100 border-0">
            <div class="card-header-custom text-center">
                <i class="bi bi-house fs-1 mb-2"></i>
                <h5 class="card-title mb-0">Total Penginapan</h5>
            </div>
            <div class="card-body-custom text-center py-4">
                <div class="stat-number">{{ $totalPenginapan }}</div>
                <p class="stat-label">Tempat menginap di Jogja</p>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('penginapans.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-gear"></i> Kelola Penginapan
                    </a>
                @else
                    <a href="{{ route('penginapans.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-eye"></i> Lihat Penginapan
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Popular Packages -->
@if(isset($popularPackages) && $popularPackages->count() > 0)
<div class="row mb-4 stagger-item">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-star-fill text-warning"></i> Paket Perjalanan Populer
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($popularPackages as $package)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow-sm package-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title text-maroon mb-0">{{ $package->nama_paket }}</h6>
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill"></i> Popular
                                    </span>
                                </div>
                                <p class="card-text small text-muted">{{ Str::limit($package->deskripsi, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-success">{{ $package->formatted_harga }}</span>
                                    <span class="badge bg-info">{{ $package->durasi }} Hari</span>
                                </div>
                                <a href="{{ route('paket-perjalanans.show', $package) }}" class="btn btn-sm btn-outline-primary mt-2 w-100">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Welcome Section -->
<div class="row stagger-item">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle"></i> Selamat Datang di Vielunaid
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p class="mb-3">
                            Vielunaid adalah platform yang membantu Anda menjelajahi keindahan dan kekayaan wisata Yogyakarta. 
                            Temukan tempat wisata menarik, paket perjalanan lengkap, dan penginapan nyaman untuk pengalaman liburan tak terlupakan.
                        </p>
                        
                        @if(auth()->user()->isAdmin())
                            <div class="alert alert-info">
                                <strong><i class="bi bi-shield-check"></i> Hak Akses Admin:</strong> 
                                Anda memiliki akses penuh untuk mengelola semua data wisata, paket perjalanan, dan penginapan.
                            </div>
                        @else
                            <div class="alert alert-info">
                                <strong><i class="bi bi-eye"></i> Hak Akses Guest:</strong> 
                                Anda dapat melihat data wisata, paket perjalanan, dan penginapan yang tersedia.
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="bg-maroon text-white rounded-lg p-4 shadow">
                            <i class="bi bi-compass fs-1"></i>
                            <h5 class="mt-2">Jelajahi Jogja</h5>
                            <p class="mb-0">Temukan keindahan istimewa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions for Admin -->
@if(auth()->user()->isAdmin())
<div class="row mt-4 stagger-item">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lightning"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('wisatas.create') }}" class="btn btn-outline-primary btn-lg w-100 h-100 py-3">
                            <i class="bi bi-plus-circle fs-2 d-block mb-2"></i>
                            Tambah Wisata
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('paket-perjalanans.create') }}" class="btn btn-outline-primary btn-lg w-100 h-100 py-3">
                            <i class="bi bi-plus-circle fs-2 d-block mb-2"></i>
                            Tambah Paket
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('penginapans.create') }}" class="btn btn-outline-primary btn-lg w-100 h-100 py-3">
                            <i class="bi bi-plus-circle fs-2 d-block mb-2"></i>
                            Tambah Penginapan
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('about') }}" class="btn btn-outline-info btn-lg w-100 h-100 py-3">
                            <i class="bi bi-info-circle fs-2 d-block mb-2"></i>
                            Tentang Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection