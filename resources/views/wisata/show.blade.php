@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Detail Wisata</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Tempat</th>
                        <td>{{ $wisata->nama_tempat }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $wisata->lokasi }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $wisata->kategori }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $wisata->deskripsi }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-4">
                @if($wisata->foto)
                    <div class="text-center">
                        <img src="{{ asset('images/wisata/' . $wisata->foto) }}" 
                             alt="{{ $wisata->nama_tempat }}" 
                             class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                @else
                    <div class="text-center text-muted">
                        <p>Tidak ada foto</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection