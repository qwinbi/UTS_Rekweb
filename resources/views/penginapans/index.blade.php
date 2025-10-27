<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penginapan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Daftar Penginapan</h1>
                <p class="text-gray-600 mt-2">Temukan penginapan terbaik untuk perjalanan Anda</p>
            </div>
            @can('admin')
            <a href="{{ route('penginapans.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Tambah Penginapan
            </a>
            @endcan
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Penginapan Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($penginapans as $penginapan)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <!-- Badge Rekomendasi -->
                    @if($penginapan->is_rekomendasi)
                        <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold z-10">
                            <i class="fas fa-star mr-1"></i>Rekomendasi
                        </div>
                    @endif

                    <!-- Gambar -->
                    @if($penginapan->foto)
                        <img src="{{ asset('storage/' . $penginapan->foto) }}" alt="{{ $penginapan->nama_penginapan }}" 
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                            <i class="fas fa-hotel text-white text-4xl"></i>
                        </div>
                    @endif
                    
                    <!-- Content -->
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-gray-800">{{ $penginapan->nama_penginapan }}</h3>
                            @if($penginapan->bintang)
                                <div class="flex text-yellow-400">
                                    @for($i = 0; $i < $penginapan->bintang; $i++)
                                        <i class="fas fa-star text-sm"></i>
                                    @endfor
                                </div>
                            @endif
                        </div>

                        <!-- Tipe dan Lokasi -->
                        <div class="flex items-center text-gray-600 mb-3">
                            <i class="fas fa-tag mr-2 text-blue-500"></i>
                            <span class="capitalize">{{ str_replace('_', ' ', $penginapan->tipe) }}</span>
                            <i class="fas fa-map-marker-alt ml-4 mr-2 text-blue-500"></i>
                            <span class="truncate">{{ Str::limit($penginapan->alamat, 30) }}</span>
                        </div>

                        <!-- Rating -->
                        @if($penginapan->rating > 0)
                            <div class="flex items-center mb-3">
                                <div class="flex text-yellow-400 mr-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $penginapan->rating ? 'text-yellow-400' : 'text-gray-300' }} text-sm"></i>
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-600">({{ number_format($penginapan->rating, 1) }})</span>
                            </div>
                        @endif

                        <!-- Fasilitas -->
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 line-clamp-2">
                                <i class="fas fa-wifi mr-1 text-blue-500"></i>
                                {{ Str::limit($penginapan->fasilitas, 60) }}
                            </p>
                        </div>

                        <!-- Harga dan Action -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                            <div>
                                <p class="text-2xl font-bold text-blue-600">
                                    Rp {{ number_format($penginapan->harga_per_malam, 0, ',', '.') }}
                                </p>
                                <p class="text-sm text-gray-500">per malam</p>
                            </div>
                            
                            <div class="flex space-x-2">
                                <a href="{{ route('penginapans.show', $penginapan) }}" 
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition duration-200">
                                    Detail
                                </a>
                                @can('admin')
                                <a href="{{ route('penginapans.edit', $penginapan) }}" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition duration-200">
                                    Edit
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <i class="fas fa-hotel text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada penginapan tersedia</h3>
                    <p class="text-gray-500 mb-6">Silakan tambahkan penginapan untuk memulai</p>
                    @can('admin')
                    <a href="{{ route('penginapans.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Penginapan Pertama
                    </a>
                    @endcan
                </div>
            @endforelse
        </div>

        <!-- PAGINATION YANG BENAR -->
        @if($penginapans->hasPages())
            <div class="mt-8 bg-white px-6 py-4 rounded-lg shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Menampilkan 
                            <span class="font-semibold">{{ $penginapans->firstItem() }}</span>
                            sampai 
                            <span class="font-semibold">{{ $penginapans->lastItem() }}</span>
                            dari 
                            <span class="font-semibold">{{ $penginapans->total() }}</span>
                            penginapan
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        @if($penginapans->onFirstPage())
                            <span class="px-4 py-2 bg-gray-200 text-gray-500 rounded-lg cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ $penginapans->previousPageUrl() }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">Sebelumnya</a>
                        @endif

                        @if($penginapans->hasMorePages())
                            <a href="{{ $penginapans->nextPageUrl() }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">Selanjutnya</a>
                        @else
                            <span class="px-4 py-2 bg-gray-200 text-gray-500 rounded-lg cursor-not-allowed">Selanjutnya</span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</body>
</html>