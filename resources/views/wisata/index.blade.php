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
                                   placeholder="Cari wisata..." value="{{ request('search') }}">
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
                            <th>Deskripsi</th>
                            <th width="150">Foto</th>
                            @if(auth()->user()->isAdmin())
                            <th width="200" class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($wisatas as $wisata)
                        <tr class="fade-in-up">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong class="text-maroon">{{ $wisata->nama_tempat }}</strong>
                            </td>
                            <td>{{ $wisata->lokasi }}</td>
                            <td>
                                <span class="badge badge-{{ $wisata->kategori }}">
                                    {{ ucfirst($wisata->kategori) }}
                                </span>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 200px;">
                                    {{ $wisata->deskripsi }}
                                </span>
                            </td>
                            <td>
                                @if($wisata->foto)
                                    <img src="{{ asset('storage/' . $wisata->foto) }}" 
                                         alt="{{ $wisata->nama_tempat }}" 
                                         class="img-thumbnail" width="60" height="60">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            @if(auth()->user()->isAdmin())
                            <td class="actions-column text-center">
                                <a href="{{ route('wisatas.show', $wisata) }}" class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('wisatas.edit', $wisata) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('wisatas.destroy', $wisata) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus wisata ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                            @else
                            <td class="text-center">
                                <a href="{{ route('wisatas.show', $wisata) }}" class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                            @endif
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