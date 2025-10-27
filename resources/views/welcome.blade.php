@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body text-center py-5">
                <h1 class="display-4 mb-4" style="color: var(--maroon);">Vielunaid</h1>
                <p class="lead mb-4">Platform Travel & Wisata Jogja Terlengkap</p>
                
                <div class="row mb-5">
                    <div class="col-md-4 mb-3">
                        <div class="card stats-card">
                            <div class="card-body">
                                <h5>Destinasi Wisata</h5>
                                <p class="mb-0">Temukan tempat wisata terbaik di Jogja</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card stats-card">
                            <div class="card-body">
                                <h5>Paket Perjalanan</h5>
                                <p class="mb-0">Paket wisata dengan harga terbaik</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card stats-card">
                            <div class="card-body">
                                <h5>Penginapan</h5>
                                <p class="mb-0">Hotel dan villa recomended</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
                        <a href="{{ route('about') }}" class="btn btn-outline-secondary btn-lg">Tentang Kami</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection