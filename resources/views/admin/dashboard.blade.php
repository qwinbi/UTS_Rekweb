<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TravelGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-user"></i> User View
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Wisata Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <i class="fas fa-mountain text-blue-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-700">Total Wisata</h3>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalWisata }}</p>
                        <p class="text-sm text-green-600">{{ $activeWisata }} Active</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.wisatas.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Kelola Wisata <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Paket Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <i class="fas fa-suitcase text-green-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-700">Total Paket</h3>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalPaket }}</p>
                        <p class="text-sm text-green-600">{{ $activePaket }} Active</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.paket-perjalanans.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Kelola Paket <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Penginapan Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <i class="fas fa-hotel text-purple-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-700">Total Penginapan</h3>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalPenginapan }}</p>
                        <p class="text-sm text-green-600">{{ $activePenginapan }} Active</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.penginapans.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Kelola Penginapan <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('admin.wisatas.create') }}" class="bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-4 text-center transition duration-200">
                    <i class="fas fa-plus-circle text-blue-600 text-2xl mb-2"></i>
                    <h3 class="font-semibold text-blue-800">Tambah Wisata</h3>
                </a>
                <a href="{{ route('admin.paket-perjalanans.create') }}" class="bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-4 text-center transition duration-200">
                    <i class="fas fa-plus-circle text-green-600 text-2xl mb-2"></i>
                    <h3 class="font-semibold text-green-800">Tambah Paket</h3>
                </a>
                <a href="{{ route('admin.penginapans.create') }}" class="bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg p-4 text-center transition duration-200">
                    <i class="fas fa-plus-circle text-purple-600 text-2xl mb-2"></i>
                    <h3 class="font-semibold text-purple-800">Tambah Penginapan</h3>
                </a>
            </div>
        </div>

        <!-- Recent Data -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Wisata -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Wisata Terbaru</h3>
                    <a href="{{ route('admin.wisatas.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Lihat Semua</a>
                </div>
                <div class="space-y-3">
                    @forelse($recentWisata as $wisata)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-medium text-gray-900">{{ $wisata->nama }}</h4>
                            <p class="text-sm text-gray-600">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full {{ $wisata->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $wisata->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada wisata</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Paket -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Paket Terbaru</h3>
                    <a href="{{ route('admin.paket-perjalanans.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Lihat Semua</a>
                </div>
                <div class="space-y-3">
                    @forelse($recentPaket as $paket)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-medium text-gray-900">{{ $paket->nama_paket }}</h4>
                            <p class="text-sm text-gray-600">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex space-x-2">
                            @if($paket->is_popular)
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">Popular</span>
                            @endif
                            <span class="px-2 py-1 text-xs rounded-full {{ $paket->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $paket->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada paket</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Penginapan -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Penginapan Terbaru</h3>
                    <a href="{{ route('admin.penginapans.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Lihat Semua</a>
                </div>
                <div class="space-y-3">
                    @forelse($recentPenginapan as $penginapan)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-medium text-gray-900">{{ $penginapan->nama }}</h4>
                            <p class="text-sm text-gray-600">Rp {{ number_format($penginapan->harga_per_malam, 0, ',', '.') }}/malam</p>
                        </div>
                        <div class="flex space-x-2">
                            @if($penginapan->is_rekomendasi)
                            <span class="px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded-full">Recommended</span>
                            @endif
                            <span class="px-2 py-1 text-xs rounded-full {{ $penginapan->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $penginapan->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada penginapan</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <p class="text-center text-gray-600 text-sm">
                &copy; {{ date('Y') }} TravelGo Admin Dashboard. All rights reserved.
            </p>
        </div>
    </footer>
</body>
</html>