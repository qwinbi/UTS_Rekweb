@extends('layouts.app')

@section('title', $paketPerjalanan->nama_paket . ' - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-gradient">{{ $paketPerjalanan->nama_paket }}</h1>
                <p class="lead">Detail informasi paket perjalanan</p>
            </div>
            <a href="{{ route('paket-perjalanans.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Paket
            </a>
        </div>
    </div>
</div>

<div class="row stagger-item">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header-custom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle"></i> Informasi Paket Perjalanan
                </h5>
            </div>
            <div class="card-body">
                <div class="detail-info">
                    <div class="info-group">
                        <div class="info-label">Nama Paket</div>
                        <div class="info-value fs-5 text-maroon">{{ $paketPerjalanan->nama_paket }}</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-group">
                                <div class="info-label">Harga Paket</div>
                                <div class="info-value">
                                    <span class="text-success fw-bold fs-4">{{ $paketPerjalanan->formatted_harga }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-group">
                                <div class="info-label">Durasi</div>
                                <div class="info-value">
                                    <span class="badge bg-info fs-6">{{ $paketPerjalanan->durasi_hari }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Kapasitas</div>
                        <div class="info-value">
                            <i class="bi bi-people"></i> {{ $paketPerjalanan->kapasitas_orang }}
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Deskripsi</div>
                        <div class="info-value" style="text-align: justify; line-height: 1.6;">
                            {{ $paketPerjalanan->deskripsi }}
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Fasilitas</div>
                        <div class="info-value">
                            <div class="facilities-list">
                                @foreach($paketPerjalanan->facilities_array as $facility)
                                <span class="badge bg-lumber text-milk-chocolate mb-1 me-1">
                                    {{ $facility }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @if($paketPerjalanan->itinerary)
                    <div class="info-group">
                        <div class="info-label">Itinerary (Rencana Perjalanan)</div>
                        <div class="info-value">
                            <div class="bg-light p-3 rounded">
                                {!! nl2br(e($paketPerjalanan->itinerary)) !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($paketPerjalanan->syarat_ketentuan)
                    <div class="info-group">
                        <div class="info-label">Syarat & Ketentuan</div>
                        <div class="info-value">
                            <div class="bg-light p-3 rounded">
                                {!! nl2br(e($paketPerjalanan->syarat_ketentuan)) !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="info-group">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            {!! $paketPerjalanan->status_badge !!}
                            @if($paketPerjalanan->is_popular)
                            <span class="badge bg-warning text-dark ms-1">Popular</span>
                            @endif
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
                    <a href="{{ route('paket-perjalanans.edit', $paketPerjalanan) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Paket
                    </a>
                    <form action="{{ route('paket-perjalanans.destroy', $paketPerjalanan) }}" method="POST" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Apakah Anda yakin ingin menghapus paket ini?')">
                            <i class="bi bi-trash"></i> Hapus Paket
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
                    <div class="bg-success text-white rounded p-3 mb-3">
                        <i class="bi bi-currency-dollar fs-1"></i>
                        <h6 class="mt-2 mb-0">Harga per Orang</h6>
                        <h5 class="mb-0">{{ $paketPerjalanan->formatted_harga_per_orang }}</h5>
                    </div>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <small class="text-muted d-block">Terakhir Diupdate</small>
                                <strong>{{ $paketPerjalanan->updated_at->format('d M Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <small class="text-muted d-block">Status</small>
                                {!! $paketPerjalanan->status_badge !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection