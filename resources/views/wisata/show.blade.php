@extends('layouts.app')

@section('content')
<div class="card fade-in-up">
    <div class="card-header">
        <h4><i class="fas fa-info-circle me-2"></i>Detail Wisata</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%" class="bg-light">Nama Tempat</th>
                            <td>{{ $wisata->nama_tempat }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Lokasi</th>
                            <td>{{ $wisata->lokasi }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kategori</th>
                            <td>
                                <span class="badge bg-primary">
                                    @switch($wisata->kategori)
                                        @case('Alam') 🌿 Alam @break
                                        @case('Sejarah') 🏛️ Sejarah @break
                                        @case('Budaya') 🎭 Budaya @break
                                        @case('Belanja') 🛍️ Belanja @break
                                        @case('Kuliner') 🍜 Kuliner @break
                                        @case('Modern') 🏙️ Modern @break
                                        @default {{ $wisata->kategori }}
                                    @endswitch
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Deskripsi</th>
                            <td>{{ $wisata->deskripsi }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="col-md-4">
                @if($wisata->foto)
                    <div class="text-center">
                        <img src="{{ asset('images/wisata/' . $wisata->foto) }}" 
                             alt="{{ $wisata->nama_tempat }}" 
                             class="img-fluid rounded shadow" style="max-height: 300px;">
                        <div class="mt-2">
                            <small class="text-muted">Foto: {{ $wisata->foto }}</small>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-image fa-4x mb-3"></i>
                        <p>Tidak ada foto</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ route('wisata.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Wisata
        </a>
        
        @if(auth()->user()->isAdmin())
        <div class="float-end">
            <a href="{{ route('wisata.edit', $wisata->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
        </div>
        @endif
    </div>
</div>
@endsection