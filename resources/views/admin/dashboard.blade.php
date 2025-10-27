@extends('layouts.app')

@section('title', 'Admin Dashboard - Vielunaid')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-shield-check"></i> Admin Dashboard
        </h1>
        <div class="d-flex">
            <span class="badge bg-danger fs-6 me-3">
                <i class="bi bi-person-gear"></i> Administrator Mode
            </span>
            <a href="{{ route('guest.dashboard') }}" class="btn btn-outline-primary">
                <i class="bi bi-eye"></i> View as Guest
            </a>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row">
        <!-- Wisata Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Wisata
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalWisata }}
                            </div>
                            <div class="mt-2">
                                <span class="badge bg-success">{{ $activeWisata }} Active</span>
                                <span class="badge bg-secondary">{{ $totalWisata - $activeWisata }} Inactive</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-geo-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.wisatas.index') }}" class="text-decoration-none small">
                            Kelola Wisata <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paket Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Paket
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalPaket }}
                            </div>
                            <div class="mt-2">
                                <span class="badge bg-success">{{ $activePaket }} Active</span>
                                <span class="badge bg-secondary">{{ $totalPaket - $activePaket }} Inactive</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-briefcase fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.paket-perjalanans.index') }}" class="text-decoration-none small">
                            Kelola Paket <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Penginapan Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Penginapan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalPenginapan }}
                            </div>
                            <div class="mt-2">
                                <span class="badge bg-success">{{ $activePenginapan }} Active</span>
                                <span class="badge bg-secondary">{{ $totalPenginapan - $activePenginapan }} Inactive</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-house fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.penginapans.index') }}" class="text-decoration-none small">
                            Kelola Penginapan <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Quick Stats
                            </div>
                            <div class="h6 mb-1 text-gray-800">
                                <i class="bi bi-star-fill text-warning"></i> {{ $popularPackages->count() }} Popular Packages
                            </div>
                            <div class="h6 mb-0 text-gray-800">
                                <i class="bi bi-clock text-info"></i> Recent Updates
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-graph-up fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none small">
                            Refresh Data <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-lightning"></i> Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.wisatas.create') }}" class="btn btn-outline-primary w-100 h-100 py-3">
                                <i class="bi bi-plus-circle display-6 d-block mb-2"></i>
                                <h5>Tambah Wisata</h5>
                                <small class="text-muted">Add new destination</small>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.paket-perjalanans.create') }}" class="btn btn-outline-success w-100 h-100 py-3">
                                <i class="bi bi-plus-circle display-6 d-block mb-2"></i>
                                <h5>Tambah Paket</h5>
                                <small class="text-muted">Create travel package</small>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.penginapans.create') }}" class="btn btn-outline-info w-100 h-100 py-3">
                                <i class="bi bi-plus-circle display-6 d-block mb-2"></i>
                                <h5>Tambah Penginapan</h5>
                                <small class="text-muted">Add accommodation</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data & Popular Packages -->
    <div class="row">
        <!-- Recent Wisata -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Wisata Terbaru</h6>
                    <a href="{{ route('admin.wisatas.index') }}" class="small text-decoration-none">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @forelse($recentWisata as $wisata)
                    <div class="d-flex align-items-center justify-content-between mb-3 p-2 border rounded">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $wisata->nama }}</h6>
                            <small class="text-muted">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</small>
                        </div>
                        <span class="badge bg-{{ $wisata->is_active ? 'success' : 'danger' }}">
                            {{ $wisata->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3">Belum ada wisata</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Paket -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">Paket Terbaru</h6>
                    <a href="{{ route('admin.paket-perjalanans.index') }}" class="small text-decoration-none">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @forelse($recentPaket as $paket)
                    <div class="d-flex align-items-center justify-content-between mb-3 p-2 border rounded">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $paket->nama_paket }}</h6>
                            <small class="text-muted">Rp {{ number_format($paket->harga, 0, ',', '.') }}</small>
                        </div>
                        <div class="text-end">
                            @if($paket->is_popular)
                            <span class="badge bg-warning text-dark small d-block">Popular</span>
                            @endif
                            <span class="badge bg-{{ $paket->is_active ? 'success' : 'danger' }} mt-1">
                                {{ $paket->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3">Belum ada paket</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Popular Packages -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-warning">Popular Packages</h6>
                    <span class="badge bg-warning">{{ $popularPackages->count() }}</span>
                </div>
                <div class="card-body">
                    @forelse($popularPackages as $package)
                    <div class="d-flex align-items-center justify-content-between mb-3 p-2 border rounded">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $package->nama_paket }}</h6>
                            <small class="text-muted">{{ $package->durasi }} hari • Rp {{ number_format($package->harga, 0, ',', '.') }}</small>
                        </div>
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-star-fill"></i>
                        </span>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3">Belum ada paket popular</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary { border-left: 4px solid #4e73df !important; }
.border-left-success { border-left: 4px solid #1cc88a !important; }
.border-left-info { border-left: 4px solid #36b9cc !important; }
.border-left-warning { border-left: 4px solid #f6c23e !important; }
.card { border: 1px solid #e3e6f0; }
</style>
@endsection