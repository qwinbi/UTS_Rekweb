@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Penginapan</h2>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('penginapan.create') }}" class="btn btn-primary">Tambah Penginapan</a>
    @endif
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penginapan</th>
                        <th>Alamat</th>
                        <th>Kontak</th>
                        <th>Harga/Malam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penginapans as $penginapan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $penginapan->nama_penginapan }}</td>
                        <td>{{ Str::limit($penginapan->alamat, 50) }}</td>
                        <td>{{ $penginapan->kontak }}</td>
                        <td>Rp {{ number_format($penginapan->harga_per_malam, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('penginapan.show', $penginapan->id) }}" class="btn btn-sm btn-info">Lihat</a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('penginapan.edit', $penginapan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('penginapan.destroy', $penginapan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Hapus penginapan ini?')">Hapus</button>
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