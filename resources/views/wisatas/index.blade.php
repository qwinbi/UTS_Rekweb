@extends('layouts.app')

@section('title', 'Data Wisata - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="text-gradient">
                    <i class="bi bi-geo-alt"></i> Data Wisata Jogja
                </h1>
                <p class="lead">Temukan tempat wisata menarik di Yogyakarta</p>
            </div>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('wisatas.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Wisata
            </a>
            @endif
        </div>
    </div>
</div>

<!-- Search & Filter -->
<div class="row mb-4 stagger-item">
    <div class="col-12">
        <div class="search-filter-container">
            <form action="{{ route('wisatas.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="search-box">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari wisata berdasarkan nama, lokasi, atau deskripsi..." 
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="kategori" class="form-select filter-select">
                            <option value="">Semua Kategori</option>
                            <option value="alam" {{ request('kategori') == 'alam' ? 'selected' : '' }}>Alam</option>
                            <option value="budaya" {{ request('kategori') == 'budaya' ? 'selected' : '' }}>Budaya</option>
                            <option value="kuliner" {{ request('kategori') == 'kuliner' ? 'selected' : '' }}>Kuliner</option>
                            <option value="modern" {{ request('kategori') == 'modern' ? 'selected' : '' }}>Modern</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Data Wisata -->
<div class="row stagger-item">
    <div class="col-12">
        @if($wisatas->count() > 0)
            <div class="table-container">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Nama Tempat</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Rating</th>
                            <th>Harga Tiket</th>
                            <th>Jam Operasional</th>
                            <th width="120">Foto</th>
                            @if(auth()->user()->isAdmin())
                            <th width="200" class="text-center">Aksi</th>
                            @else
                            <th width="100" class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($wisatas as $wisata)
                        <tr class="fade-in-up">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong class="text-maroon">{{ $wisata->nama_tempat }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($wisata->deskripsi, 50) }}</small>
                            </td>
                            <td>
                                <i class="bi bi-geo-alt text-muted"></i>
                                {{ Str::limit($wisata->lokasi, 30) }}
                            </td>
                            <td>
                                <span class="badge badge-{{ $wisata->kategori }}">
                                    <i class="bi bi-tag"></i> {{ ucfirst($wisata->kategori) }}
                                </span>
                            </td>
                            <td>
                                @if($wisata->rating > 0)
                                    <span class="text-warning">
                                        <i class="bi bi-star-fill"></i> {{ number_format($wisata->rating, 1) }}
                                    </span>
                                @else
                                    <span class="text-muted">Belum ada rating</span>
                                @endif
                            </td>
                            <td>
                                @if($wisata->harga_tiket > 0)
                                    <span class="text-success">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">Gratis</span>
                                @endif
                            </td>
                            <td>
                                @if($wisata->jam_buka && $wisata->jam_tutup)
                                    <small>{{ $wisata->jam_buka->format('H:i') }} - {{ $wisata->jam_tutup->format('H:i') }}</small>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                            <td>
                                @if($wisata->foto)
                                    <img src="{{ asset('storage/' . $wisata->foto) }}" 
                                         alt="{{ $wisata->nama_tempat }}" 
                                         class="img-thumbnail" width="60" height="60"
                                         onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'">
                                @else
                                    <div class="text-center text-muted">
                                        <i class="bi bi-image fs-4"></i>
                                        <small class="d-block">No Image</small>
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('wisatas.show', $wisata) }}" class="btn btn-info btn-sm" 
                                       data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                    <a href="{{ route('wisatas.edit', $wisata) }}" class="btn btn-warning btn-sm"
                                       data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('wisatas.destroy', $wisata) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus wisata ini?')"
                                                data-bs-toggle="tooltip" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <h3>Tidak ada data wisata</h3>
                <p class="text-muted">Belum ada wisata yang terdaftar dalam sistem.</p>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('wisatas.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Wisata Pertama
                    </a>
                @endif
            </div>
        @endif
    </div>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endpush