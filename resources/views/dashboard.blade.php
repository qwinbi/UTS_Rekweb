<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight text-gradient">
                    Dashboard Vielunaid
                </h2>
                <p class="text-muted mb-0">Platform untuk eksplorasi wisata dan perjalanan di Jogja</p>
            </div>
            <span class="badge bg-{{ Auth::user()->isAdmin() ? 'maroon' : 'ucla-blue' }} fs-6">
                <i class="bi bi-shield-check"></i> 
                {{ Auth::user()->isAdmin() ? 'Admin' : 'Guest' }} Mode
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="row mb-5 stagger-item">
                <!-- Card Wisata -->
                <div class="col-md-4 mb-4 dashboard-card">
                    <div class="card h-100 border-0">
                        <div class="card-header-custom text-center">
                            <i class="bi bi-geo-alt fs-1 mb-2"></i>
                            <h5 class="card-title mb-0">Total Wisata</h5>
                        </div>
                        <div class="card-body-custom text-center py-4">
                            <div class="stat-number">{{ $totalWisata }}</div>
                            <p class="stat-label">Tempat wisata di Yogyakarta</p>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('wisatas.index') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-gear"></i> Kelola Wisata
                                </a>
                            @else
                                <a href="{{ route('wisatas.index') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-eye"></i> Lihat Wisata
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Card Paket Perjalanan -->
                <div class="col-md-4 mb-4 dashboard-card">
                    <div class="card h-100 border-0">
                        <div class="card-header-custom text-center">
                            <i class="bi bi-briefcase fs-1 mb-2"></i>
                            <h5 class="card-title mb-0">Total Paket</h5>
                        </div>
                        <div class="card-body-custom text-center py-4">
                            <div class="stat-number">{{ $totalPaket }}</div>
                            <p class="stat-label">Paket perjalanan tersedia</p>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('paket-perjalanans.index') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-gear"></i> Kelola Paket
                                </a>
                            @else
                                <a href="{{ route('paket-perjalanans.index') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-eye"></i> Lihat Paket
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Card Penginapan -->
                <div class="col-md-4 mb-4 dashboard-card">
                    <div class="card h-100 border-0">
                        <div class="card-header-custom text-center">
                            <i class="bi bi-house fs-1 mb-2"></i>
                            <h5 class="card-title mb-0">Total Penginapan</h5>
                        </div>
                        <div class="card-body-custom text-center py-4">
                            <div class="stat-number">{{ $totalPenginapan }}</div>
                            <p class="stat-label">Tempat menginap di Jogja</p>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('penginapans.index') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-gear"></i> Kelola Penginapan
                                </a>
                            @else
                                <a href="{{ route('penginapans.index') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-eye"></i> Lihat Penginapan
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Popular Packages Section -->
            @if($popularPackages->count() > 0)
            <div class="row mb-5 stagger-item">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header-custom">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-star"></i> Paket Populer
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($popularPackages as $package)
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="card-title text-maroon">{{ $package->nama_paket }}</h6>
                                            <p class="card-text small">{{ Str::limit($package->deskripsi, 100) }}</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-success">{{ $package->formatted_harga }}</span>
                                                <span class="badge bg-info">{{ $package->durasi }} Hari</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Welcome Section -->
            <div class="row stagger-item">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header-custom">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-info-circle"></i> Selamat Datang di Vielunaid
                            </h5>
                        </div>
                        <div class="card-body-custom">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <p class="mb-3">
                                        Vielunaid adalah platform yang membantu Anda menjelajahi keindahan dan kekayaan wisata Yogyakarta. 
                                        Temukan tempat wisata menarik, paket perjalanan lengkap, dan penginapan nyaman untuk pengalaman liburan tak terlupakan.
                                    </p>
                                    
                                    @if(auth()->user()->isAdmin())
                                        <div class="alert alert-info">
                                            <strong><i class="bi bi-shield-check"></i> Hak Akses Admin:</strong> 
                                            Anda memiliki akses penuh untuk mengelola semua data wisata, paket perjalanan, dan penginapan.
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <strong><i class="bi bi-eye"></i> Hak Akses Guest:</strong> 
                                            Anda dapat melihat data wisata, paket perjalanan, dan penginapan yang tersedia.
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="bg-maroon text-white rounded-lg p-4">
                                        <i class="bi bi-compass fs-1"></i>
                                        <h5 class="mt-2">Jelajahi Jogja</h5>
                                        <p class="mb-0">Temukan keindahan istimewa</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions for Admin -->
            @if(auth()->user()->isAdmin())
            <div class="row mt-4 stagger-item">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header-custom">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-lightning"></i> Quick Actions
                            </h5>
                        </div>
                        <div class="card-body-custom">
                            <div class="row text-center">
                                <div class="col-md-3 mb-3">
                                    <a href="{{ route('wisatas.create') }}" class="btn btn-outline-primary btn-lg w-100 h-100 py-3">
                                        <i class="bi bi-plus-circle fs-2 d-block mb-2"></i>
                                        Tambah Wisata
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="{{ route('paket-perjalanans.create') }}" class="btn btn-outline-primary btn-lg w-100 h-100 py-3">
                                        <i class="bi bi-plus-circle fs-2 d-block mb-2"></i>
                                        Tambah Paket
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="{{ route('penginapans.create') }}" class="btn btn-outline-primary btn-lg w-100 h-100 py-3">
                                        <i class="bi bi-plus-circle fs-2 d-block mb-2"></i>
                                        Tambah Penginapan
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="{{ route('about') }}" class="btn btn-outline-info btn-lg w-100 h-100 py-3">
                                        <i class="bi bi-info-circle fs-2 d-block mb-2"></i>
                                        Tentang Kami
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>