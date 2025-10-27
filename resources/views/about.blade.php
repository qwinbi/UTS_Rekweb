@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="vielunaid-card vielunaid-fade-in-up">
            <div class="vielunaid-card-header text-center">
                <h4><i class="fas fa-info-circle me-2"></i>Tentang Vielunaid</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="https://ui-avatars.com/api/?name=Vielunaid&background=B83556&color=fff&size=200" 
                             class="vielunaid-img mb-4" alt="Vielunaid">
                        <h4 class="vielunaid-gradient-text fw-bold">Vielunaid</h4>
                        <p class="text-muted">Travel & Wisata Jogja</p>
                    </div>
                    <div class="col-md-8">
                        <div class="vielunaid-card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="vielunaid-gradient-text"><i class="fas fa-globe me-2"></i>Tentang Website</h5>
                                <p class="mb-0">
                                    Vielunaid adalah platform travel dan wisata yang menyediakan informasi lengkap 
                                    tentang destinasi wisata, paket perjalanan, dan penginapan di Yogyakarta.
                                </p>
                            </div>
                        </div>
                        
                        <div class="vielunaid-card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="vielunaid-gradient-text"><i class="fas fa-user me-2"></i>Informasi Pembuat</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Nama:</strong> [Nama Lengkap]<br>
                                        <strong>NIM:</strong> [NIM Anda]<br>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Kelas:</strong> [Kelas Anda]<br>
                                        <strong>Mata Kuliah:</strong> Rekayasa Web
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="vielunaid-card bg-light">
                            <div class="card-body">
                                <h5 class="vielunaid-gradient-text"><i class="fas fa-star me-2"></i>Fitur Website</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success me-2"></i> Informasi wisata lengkap</li>
                                            <li><i class="fas fa-check text-success me-2"></i> Paket perjalanan</li>
                                            <li><i class="fas fa-check text-success me-2"></i> Rekomendasi penginapan</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success me-2"></i> Manajemen data admin</li>
                                            <li><i class="fas fa-check text-success me-2"></i> Antarmuka user-friendly</li>
                                            <li><i class="fas fa-check text-success me-2"></i> Responsive design</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="{{ url('/') }}" class="vielunaid-btn vielunaid-btn-primary">
                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                </a>
                @auth
                <a href="{{ url('/dashboard') }}" class="vielunaid-btn vielunaid-btn-outline-primary">
                    <i class="fas fa-tachometer-alt me-2"></i>Ke Dashboard
                </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection