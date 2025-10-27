@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2>Dashboard</h2>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <h5 class="card-title">Total Wisata</h5>
                <h2 class="text-primary">{{ $totalWisata }}</h2>
                <a href="{{ route('wisata.index') }}" class="btn btn-sm btn-outline-primary">Lihat Wisata</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <h5 class="card-title">Total Paket</h5>
                <h2 class="text-success">{{ $totalPaket }}</h2>
                <a href="{{ route('paket-perjalanan.index') }}" class="btn btn-sm btn-outline-success">Lihat Paket</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <h5 class="card-title">Total Penginapan</h5>
                <h2 class="text-warning">{{ $totalPenginapan }}</h2>
                <a href="{{ route('penginapan.index') }}" class="btn btn-sm btn-outline-warning">Lihat Penginapan</a>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('wisata.create') }}" class="btn btn-primary me-2">Tambah Wisata</a>
                <a href="{{ route('paket-perjalanan.create') }}" class="btn btn-success me-2">Tambah Paket</a>
                <a href="{{ route('penginapan.create') }}" class="btn btn-warning">Tambah Penginapan</a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection