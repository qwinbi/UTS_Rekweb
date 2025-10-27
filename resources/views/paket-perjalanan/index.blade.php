@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Paket Perjalanan</h2>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('paket-perjalanan.create') }}" class="btn btn-primary">Tambah Paket</a>
    @endif
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pakets as $paket)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $paket->nama_paket }}</td>
                        <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                        <td>{{ $paket->durasi }}</td>
                        <td>
                            <a href="{{ route('paket-perjalanan.show', $paket->id) }}" class="btn btn-sm btn-info">Lihat</a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('paket-perjalanan.edit', $paket->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('paket-perjalanan.destroy', $paket->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Hapus paket ini?')">Hapus</button>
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