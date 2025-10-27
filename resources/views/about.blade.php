@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <!-- Header Banner -->
            <div class="card-header p-0" style="height: 150px; background: linear-gradient(135deg, var(--maroon), var(--ucla-blue));">
            </div>
            
            <!-- Profile Photo -->
            <div class="text-center" style="margin-top: -75px;">
                <img src="https://ui-avatars.com/api/?name=Vielunaid&background=B83556&color=fff&size=150" 
                     class="rounded-circle border-4 border-white" 
                     alt="Profile Photo" 
                     style="width: 150px; height: 150px; border: 4px solid white;">
            </div>

            <div class="card-body text-center mt-4">
                <h2 class="card-title">Vielunaid</h2>
                <p class="text-muted">Travel & Wisata Jogja</p>
                
                <div class="row mt-4 text-start">
                    <div class="col-md-8 mx-auto">
                        <h4 class="mb-3" style="color: var(--maroon);">Tentang Website</h4>
                        <p class="mb-4">
                            Vielunaid adalah platform travel dan wisata yang menyediakan informasi lengkap 
                            tentang destinasi wisata, paket perjalanan, dan penginapan di Yogyakarta. 
                            Kami berkomitmen untuk memberikan pengalaman wisata yang tak terlupakan 
                            di Kota Gudeg yang penuh dengan keindahan budaya dan alam.
                        </p>

                        <h5 class="mb-3" style="color: var(--ucla-blue);">Informasi Pembuat</h5>
                        <div class="mb-3">
                            <strong>Nama:</strong> Syarifatul Azkiya Alganjari<br>
                            <strong>NIM:</strong> 241011701321<br>
                            <strong>Tema Web:</strong> Travelling<br>
                            <strong>Mata Kuliah:</strong> Rekayasa Web
                        </div>

                        <h5 class="mb-3 mt-4" style="color: var(--milk-chocolate);">Fitur Website</h5>
                        <ul>
                            <li>Informasi lengkap wisata Yogyakarta</li>
                            <li>Paket perjalanan dengan berbagai pilihan</li>
                            <li>Rekomendasi penginapan terbaik</li>
                            <li>Manajemen data untuk administrator</li>
                            <li>Antarmuka yang user-friendly</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
                    @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Ke Dashboard</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection