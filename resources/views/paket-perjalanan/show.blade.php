@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Detail Paket Perjalanan</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Paket</th>
                        <td>{{ $paketPerjalanan->nama_paket }}</td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td>Rp {{ number_format($paketPerjalanan->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>{{ $paketPerjalanan->durasi }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Fasilitas</th>
                        <td>{{ $paketPerjalanan->fasilitas }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $paketPerjalanan->deskripsi ?? '-' }}</td>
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