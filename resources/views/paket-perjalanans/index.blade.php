@extends('layouts.app')

@section('title', 'Paket Perjalanan - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-gradient">
                    <i class="bi bi-briefcase"></i> Paket Perjalanan
                </h1>
                <p class="lead">Pilih paket perjalanan terbaik untuk liburan Anda</p>
            </div>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('paket-perjalanans.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Paket
            </a>
            @endif
        </div>
    </div>
</div>

<!-- Package Cards -->
<div class="row stagger-item">
    @if($pakets->count() > 0)
        @foreach($pakets as $paket)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 package-card">
                @if($paket->is_popular)
                <div class="position-absolute top-0 start-0 m-3">
                    <span class="badge bg-warning text-dark">
                        <i class="bi bi-star-fill"></i> Popular
                    </span>
                </div>
                @endif
                
                <div class="card-header-custom">
                    <h5 class="card-title mb-0">{{ $paket->nama_paket }}</h5>
                </div>
                
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h3 class="text-success mb-1">{{ $paket->formatted_harga }}</h3>
                        <div class="d-flex justify-content-center gap-3 text-muted">
                            <small>
                                <i class="bi bi-clock"></i> {{ $paket->durasi }} Hari
                            </small>
                            <small>
                                <i class="bi bi-people"></i> {{ $paket->kapasitas_orang }}
                            </small>
                        </div>
                    </div>

                    <p class="card-text">{{ Str::limit($paket->deskripsi, 120) }}</p>

                    <div class="mb-3">
                        <h6 class="text-maroon mb-2">
                            <i class="bi bi-list-check"></i> Fasilitas:
                        </h6>
                        <div class="facilities-list">
                            @php
                                $facilities = array_slice(explode(',', $paket->fasilitas), 0, 3);
                            @endphp
                            @foreach($facilities as $facility)
                            <span class="badge bg-lumber text-milk-chocolate mb-1">
                                {{ trim($facility) }}
                            </span>
                            @endforeach
                            @if(count(explode(',', $paket->fasilitas)) > 3)
                                <small class="text-muted">+{{ count(explode(',', $paket->fasilitas)) - 3 }} lebih</small>
                            @endif
                        </div>
                    </div>

                    @if($paket->itinerary)
                    <div class="mb-3">
                        <h6 class="text-maroon mb-2">
                            <i class="bi bi-map"></i> Itinerary:
                        </h6>
                        <small class="text-muted">{{ Str::limit($paket->itinerary, 100) }}</small>
                    </div>
                    @endif
                </div>
                
                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="d-grid gap-2">
                        <a href="{{ route('paket-perjalanans.show', $paket) }}" class="btn btn-primary">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>
                        @if(auth()->user()->isAdmin())
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('paket-perjalanans.edit', $paket) }}" class="btn btn-outline-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('paket-perjalanans.destroy', $paket) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus paket ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-briefcase"></i>
                </div>
                <h3>Tidak ada paket perjalanan</h3>
                <p class="text-muted">Belum ada paket perjalanan yang tersedia.</p>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('paket-perjalanans.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Paket Pertama
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>

<!-- Tombol Kembali -->
<div class="row mt-4">
    <div class="col-12">
        <a href="{{ route('dashboard') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection