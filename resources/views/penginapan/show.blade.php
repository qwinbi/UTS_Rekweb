@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Detail Penginapan</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Penginapan</th>
                        <td>{{ $penginapan->nama_penginapan }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $penginapan->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Kontak</th>
                        <td>{{ $penginapan->kontak }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Harga per Malam</th>
                        <td>Rp {{ number_format($penginapan->harga_per_malam, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Fasilitas</th>
                        <td>{{ $penginapan->fasilitas ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection