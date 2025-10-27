@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Wisata Jogja</h2>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('wisata.create') }}" class="btn btn-primary">Tambah Wisata</a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <form method="GET" action="{{ route('wisata.index') }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari wisata..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">Cari</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tempat</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wisatas as $wisata)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $wisata->nama_tempat }}</td>
                        <td>{{ $wisata->lokasi }}</td>
                        <td>{{ $wisata->kategori }}</td>
                        <td>
                            <a href="{{ route('wisata.show', $wisata->id) }}" class="btn btn-sm btn-info">Lihat</a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('wisata.edit', $wisata->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('wisata.destroy', $wisata->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Hapus wisata ini?')">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection