@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="vielunaid-gradient-text">Dashboard</h2>
        <p class="text-muted">Selamat datang, <span class="fw-bold">{{ auth()->user()->name }}</span>! 
            <span class="vielunaid-badge vielunaid-badge-primary">{{ auth()->user()->role }}</span>
        </p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="vielunaid-stats-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-map-marked-alt me-2"></i>Total Wisata</h5>
                <h2>{{ $totalWisata }}</h2>
                <a href="{{ route('wisata.index') }}" class="vielunaid-btn vielunaid-btn-outline-primary btn-sm">Lihat Wisata</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="vielunaid-stats-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-suitcase-rolling me-2"></i>Total Paket</h5>
                <h2>{{ $totalPaket }}</h2>
                <a href="{{ route('paket-perjalanan.index') }}" class="vielunaid-btn vielunaid-btn-outline-primary btn-sm">Lihat Paket</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="vielunaid-stats-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-hotel me-2"></i>Total Penginapan</h5>
                <h2>{{ $totalPenginapan }}</h2>
                <a href="{{ route('penginapan.index') }}" class="vielunaid-btn vielunaid-btn-outline-primary btn-sm">Lihat Penginapan</a>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div class="row mt-4">
    <div class="col-12">
        <div class="vielunaid-card">
            <div class="vielunaid-card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions - Admin</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="vielunaid-card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-map-marked-alt fa-2x vielunaid-gradient-text mb-3"></i>
                                <h6>Kelola Wisata</h6>
                                <a href="{{ route('wisata.create') }}" class="vielunaid-btn vielunaid-btn-primary btn-sm mt-2 me-1">Tambah</a>
                                <a href="{{ route('wisata.index') }}" class="vielunaid-btn vielunaid-btn-outline-primary btn-sm mt-2">Lihat</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="vielunaid-card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-suitcase-rolling fa-2x vielunaid-gradient-text mb-3"></i>
                                <h6>Kelola Paket</h6>
                                <a href="{{ route('paket-perjalanan.create') }}" class="vielunaid-btn vielunaid-btn-primary btn-sm mt-2 me-1">Tambah</a>
                                <a href="{{ route('paket-perjalanan.index') }}" class="vielunaid-btn vielunaid-btn-outline-primary btn-sm mt-2">Lihat</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="vielunaid-card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-hotel fa-2x vielunaid-gradient-text mb-3"></i>
                                <h6>Kelola Penginapan</h6>
                                <a href="{{ route('penginapan.create') }}" class="vielunaid-btn vielunaid-btn-primary btn-sm mt-2 me-1">Tambah</a>
                                <a href="{{ route('penginapan.index') }}" class="vielunaid-btn vielunaid-btn-outline-primary btn-sm mt-2">Lihat</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection