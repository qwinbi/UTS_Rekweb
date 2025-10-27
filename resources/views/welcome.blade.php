@extends('layouts.app')

@section('content')
<div class="row justify-content-center min-vh-100 align-items-center">
    <div class="col-md-8">
        <div class="vielunaid-card vielunaid-glass vielunaid-fade-in-up">
            <div class="card-body text-center py-5">
                <div class="vielunaid-brand display-4 mb-4">Vielunaid</div>
                <p class="lead mb-4 vielunaid-gradient-text fw-bold">Platform Travel & Wisata Jogja Terlengkap</p>
                
                <div class="row mb-5">
                    <div class="col-md-4 mb-3">
                        <div class="vielunaid-stats-card">
                            <div class="card-body">
                                <i class="fas fa-map-marked-alt fa-3x vielunaid-gradient-text mb-3"></i>
                                <h5 class="vielunaid-gradient-text fw-bold">Destinasi Wisata</h5>
                                <p class="mb-0">Temukan tempat wisata terbaik di Jogja</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="vielunaid-stats-card">
                            <div class="card-body">
                                <i class="fas fa-suitcase-rolling fa-3x vielunaid-gradient-text mb-3"></i>
                                <h5 class="vielunaid-gradient-text fw-bold">Paket Perjalanan</h5>
                                <p class="mb-0">Paket wisata dengan harga terbaik</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="vielunaid-stats-card">
                            <div class="card-body">
                                <i class="fas fa-hotel fa-3x vielunaid-gradient-text mb-3"></i>
                                <h5 class="vielunaid-gradient-text fw-bold">Penginapan</h5>
                                <p class="mb-0">Hotel dan villa recomended</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="vielunaid-btn vielunaid-btn-primary btn-lg me-3">
                            <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="vielunaid-btn vielunaid-btn-primary btn-lg me-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="{{ route('about') }}" class="vielunaid-btn vielunaid-btn-outline-primary btn-lg">
                            <i class="fas fa-info-circle me-2"></i>Tentang Kami
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection