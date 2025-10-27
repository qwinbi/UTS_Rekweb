@extends('layouts.app')

@section('title', 'Kelola Paket Perjalanan - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-briefcase"></i> Kelola Paket Perjalanan
        </h1>
        <a href="{{ route('admin.paket-perjalanans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Paket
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
            <h6 class="m-0 font-weight-bold text-primary">Daftar Paket Perjalanan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Paket</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th>Min Orang</th>
                            <th>Status</th>
                            <th>Popular</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pakets as $paket)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($paket->gambar)
                                    <img src="{{ asset('storage/' . $paket->gambar) }}" 
                                         alt="{{ $paket->nama_paket }}" 
                                         class="rounded me-3" 
                                         width="50" height="50" style="object-fit: cover;">
                                    @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center me-3" 
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-white"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <strong>{{ $paket->nama_paket }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($paket->deskripsi, 50) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                            <td>{{ $paket->durasi }} hari</td>
                            <td>{{ $paket->min_orang }} orang</td>
                            <td>
                                <span class="badge bg-{{ $paket->is_active ? 'success' : 'danger' }}">
                                    {{ $paket->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $paket->is_popular ? 'warning text-dark' : 'secondary' }}">
                                    {{ $paket->is_popular ? 'Popular' : 'Regular' }}
                                </span>
                            </td>
                            <td>{{ $paket->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('paket-perjalanans.show', $paket) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.paket-perjalanans.edit', $paket) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.paket-perjalanans.destroy', $paket) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket ini?')">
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
                            <td colspan="9" class="text-center py-4">
                                <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
                                <span class="text-muted">Belum ada data paket perjalanan</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($pakets->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Menampilkan {{ $pakets->firstItem() }} - {{ $pakets->lastItem() }} dari {{ $pakets->total() }} paket
                </div>
                {{ $pakets->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection