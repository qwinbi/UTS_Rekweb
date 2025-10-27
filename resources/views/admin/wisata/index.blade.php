@extends('layouts.app')

@section('title', 'Kelola Wisata - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-geo-alt"></i> Kelola Wisata
        </h1>
        <a href="{{ route('admin.wisatas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Wisata
        </a>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Wisata</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Wisata</th>
                            <th>Lokasi</th>
                            <th>Harga Tiket</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($wisatas as $wisata)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($wisata->gambar)
                                    <img src="{{ asset('storage/' . $wisata->gambar) }}" 
                                         alt="{{ $wisata->nama }}" 
                                         class="rounded me-3" 
                                         width="50" height="50" style="object-fit: cover;">
                                    @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center me-3" 
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-white"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <strong>{{ $wisata->nama }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($wisata->deskripsi, 50) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $wisata->lokasi }}</td>
                            <td>Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $wisata->is_active ? 'success' : 'danger' }}">
                                    {{ $wisata->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $wisata->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('wisatas.show', $wisata) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.wisatas.edit', $wisata) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.wisatas.destroy', $wisata) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus wisata ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
                                <span class="text-muted">Belum ada data wisata</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($wisatas->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Menampilkan {{ $wisatas->firstItem() }} - {{ $wisatas->lastItem() }} dari {{ $wisatas->total() }} wisata
                </div>
                {{ $wisatas->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection