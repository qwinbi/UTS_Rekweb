@extends('layouts.app')

@section('title', 'Kelola Penginapan - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-house"></i> Kelola Penginapan
        </h1>
        <a href="{{ route('admin.penginapans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Penginapan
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
            <h6 class="m-0 font-weight-bold text-primary">Daftar Penginapan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Penginapan</th>
                            <th>Lokasi</th>
                            <th>Harga/Malam</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Rekomendasi</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penginapans as $penginapan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($penginapan->gambar)
                                    <img src="{{ asset('storage/' . $penginapan->gambar) }}" 
                                         alt="{{ $penginapan->nama }}" 
                                         class="rounded me-3" 
                                         width="50" height="50" style="object-fit: cover;">
                                    @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center me-3" 
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-white"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <strong>{{ $penginapan->nama }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($penginapan->deskripsi, 50) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $penginapan->lokasi }}</td>
                            <td>Rp {{ number_format($penginapan->harga_per_malam, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $tipeLabels = [
                                        'hotel' => 'Hotel',
                                        'villa' => 'Villa', 
                                        'guest_house' => 'Guest House',
                                        'resort' => 'Resort'
                                    ];
                                @endphp
                                <span class="badge bg-info">{{ $tipeLabels[$penginapan->tipe] ?? $penginapan->tipe }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $penginapan->is_active ? 'success' : 'danger' }}">
                                    {{ $penginapan->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $penginapan->is_rekomendasi ? 'warning text-dark' : 'secondary' }}">
                                    {{ $penginapan->is_rekomendasi ? 'Recommended' : 'Regular' }}
                                </span>
                            </td>
                            <td>{{ $penginapan->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('penginapans.show', $penginapan) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.penginapans.edit', $penginapan) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.penginapans.destroy', $penginapan) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus penginapan ini?')">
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
                                <span class="text-muted">Belum ada data penginapan</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($penginapans->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Menampilkan {{ $penginapans->firstItem() }} - {{ $penginapans->lastItem() }} dari {{ $penginapans->total() }} penginapan
                </div>
                {{ $penginapans->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection