@extends('layouts.app')

@section('title', 'Tentang - Vielunaid')

@section('content')
<div class="row mb-4 fade-in-down">
    <div class="col-12">
        <h1 class="text-gradient">Tentang Vielunaid</h1>
        <p class="lead">Platform untuk eksplorasi wisata dan perjalanan di Jogja</p>
    </div>
</div>

<div class="row justify-content-center stagger-item">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">
            <!-- Banner Section -->
            <div class="about-hero" style="height: 250px;">
                <div class="position-absolute top-100 start-50 translate-middle">
                    <div class="profile-avatar rounded-circle d-flex align-items-center justify-content-center text-white fs-2 fw-bold">
                        PV
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="card-body" style="padding-top: 80px;">
                <!-- Biodata -->
                <div class="text-center mb-5">
                    <h3 class="text-maroon mb-3">Biodata Pembuat</h3>
                    <p class="text-muted">Developer & Creator</p>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="bio-item">
                            <div class="bio-label">
                                <i class="bi bi-person"></i> Nama Pembuat
                            </div>
                            <div class="bio-value">[Nama Lengkap]</div>
                        </div>
                        
                        <div class="bio-item">
                            <div class="bio-label">
                                <i class="bi bi-id-card"></i> NIM
                            </div>
                            <div class="bio-value">[Nomor Induk Mahasiswa]</div>
                        </div>
                        
                        <div class="bio-item">
                            <div class="bio-label">
                                <i class="bi bi-mortarboard"></i> Kelas
                            </div>
                            <div class="bio-value">[Nama Kelas]</div>
                        </div>
                        
                        <div class="bio-item">
                            <div class="bio-label">
                                <i class="bi bi-laptop"></i> Tema Website
                            </div>
                            <div class="bio-value">Vielunaid – Platform untuk eksplorasi wisata dan perjalanan di Jogja</div>
                        </div>

                        <div class="bio-item">
                            <div class="bio-label">
                                <i class="bi bi-tools"></i> Teknologi yang Digunakan
                            </div>
                            <div class="bio-value">
                                <span class="badge bg-maroon me-1">Laravel 10</span>
                                <span class="badge bg-ucla-blue me-1">Bootstrap 5</span>
                                <span class="badge bg-parrot-pink me-1">MySQL</span>
                                <span class="badge bg-milk-chocolate me-1">JavaScript</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi Project -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card border-0 bg-lumber">
                            <div class="card-body">
                                <h4 class="text-maroon mb-3">
                                    <i class="bi bi-info-square"></i> Tentang Project
                                </h4>
                                <p class="mb-3">
                                    Vielunaid adalah platform web yang dikembangkan menggunakan framework Laravel 10 
                                    dengan UI Framework Bootstrap 5. Platform ini menyediakan informasi lengkap 
                                    tentang wisata, paket perjalanan, dan penginapan di Yogyakarta.
                                </p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-milk-chocolate">Fitur Utama:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle text-success"></i> Manajemen Data Wisata</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Paket Perjalanan Lengkap</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Informasi Penginapan</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Sistem Role Admin & Guest</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-milk-chocolate">Fitur Teknis:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle text-success"></i> CRUD Operations</li>
                                            <li><i class="bi bi-check-circle text-success"></i> File Upload</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Search & Filter</li>
                                            <li><i class="bi bi-check-circle text-success"></i> Responsive Design</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Kembali -->
                <div class="text-center mt-5">
                    <a href="{{ route('dashboard') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection