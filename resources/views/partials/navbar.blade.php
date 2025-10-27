<nav class="navbar navbar-expand-lg navbar-light vielunaid-navbar">
    <div class="container">
        <a class="navbar-brand vielunaid-brand" href="/">Vielunaid</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @auth
                <li class="nav-item">
                    <a class="nav-link vielunaid-nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="/dashboard">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link vielunaid-nav-link {{ Request::is('wisata*') ? 'active' : '' }}" href="/wisata">
                        <i class="fas fa-map-marked-alt me-2"></i>Wisata
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link vielunaid-nav-link {{ Request::is('paket-perjalanan*') ? 'active' : '' }}" href="/paket-perjalanan">
                        <i class="fas fa-suitcase-rolling me-2"></i>Paket
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link vielunaid-nav-link {{ Request::is('penginapan*') ? 'active' : '' }}" href="/penginapan">
                        <i class="fas fa-hotel me-2"></i>Penginapan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link vielunaid-nav-link {{ Request::is('about') ? 'active' : '' }}" href="/about">
                        <i class="fas fa-info-circle me-2"></i>Tentang
                    </a>
                </li>
                @endauth
            </ul>
            <ul class="navbar-nav">
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center vielunaid-nav-link" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="vielunaid-badge vielunaid-badge-primary me-2" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <small class="text-muted">{{ auth()->user()->role }}</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link vielunaid-nav-link" href="/login">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>