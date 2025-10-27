@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-map-marked-alt me-2"></i>Data Wisata Jogja</h2>
        <p class="text-muted mb-0">Kelola destinasi wisata di Yogyakarta</p>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('wisata.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Wisata
    </a>
    @endif
</div>

<div class="card fade-in-up">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form method="GET" action="{{ route('wisata.index') }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari wisata..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <span class="text-muted">Total: {{ $wisatas->count() }} wisata</span>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($wisatas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="60px">Foto</th>
                            <th>Nama Tempat</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th width="200px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($wisatas as $wisata)
                        <tr class="fade-in-up" style="animation-delay: {{ $loop->index * 0.1 }}s">
                            <td>
                                @if($wisata->foto)
                                    <img src="{{ asset('images/wisata/' . $wisata->foto) }}" 
                                         alt="{{ $wisata->nama_tempat }}" 
                                         class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $wisata->nama_tempat }}</div>
                                <small class="text-muted">{{ Str::limit($wisata->deskripsi, 50) }}</small>
                            </td>
                            <td>{{ $wisata->lokasi }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    @switch($wisata->kategori)
                                        @case('Alam') 🌿 @break
                                        @case('Sejarah') 🏛️ @break
                                        @case('Budaya') 🎭 @break
                                        @case('Belanja') 🛍️ @break
                                        @case('Kuliner') 🍜 @break
                                        @case('Modern') 🏙️ @break
                                    @endswitch
                                    {{ $wisata->kategori }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('wisata.show', $wisata->id) }}" class="btn btn-info" 
                                       data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                    <a href="{{ route('wisata.edit', $wisata->id) }}" class="btn btn-warning"
                                       data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('wisata.destroy', $wisata->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Hapus wisata {{ $wisata->nama_tempat }}?')"
                                                data-bs-toggle="tooltip" title="Hapus">
                                            <i class="fas fa-trash"></i>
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
            <div class="text-center py-5">
                <i class="fas fa-map-marker-alt fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">Tidak ada data wisata</h5>
                <p class="text-muted">Mulai tambahkan wisata pertama Anda</p>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('wisata.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah Wisata Pertama
                </a>
                @endif
            </div>
        @endif
    </div>
    <div class="card-footer">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<script>
// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
});
</script>
@endsection