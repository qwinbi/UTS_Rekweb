<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $penginapan->nama }} - Detail Penginapan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($penginapan->gambar)
                <img src="{{ asset('storage/' . $penginapan->gambar) }}" alt="{{ $penginapan->nama }}" class="w-full h-64 object-cover">
            @else
                <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-500">No Image</span>
                </div>
            @endif>
            
            <div class="p-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $penginapan->nama }}</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-700">Lokasi</h3>
                        <p class="text-gray-600">{{ $penginapan->lokasi }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700">Harga per Malam</h3>
                        <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($penginapan->harga_per_malam, 0, ',', '.') }}</p>
                    </div>
                </div>

                @if($penginapan->deskripsi)
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $penginapan->deskripsi }}</p>
                    </div>
                @endif

                @if($penginapan->fasilitas)
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2">Fasilitas</h3>
                        <p class="text-gray-600">{{ $penginapan->fasilitas }}</p>
                    </div>
                @endif

                <div class="flex justify-between items-center pt-4 border-t">
                    <a href="{{ route('penginapans.index') }}" class="text-blue-500 hover:text-blue-700">
                        ← Kembali ke Daftar
                    </a>
                    
                    @can('admin')
                    <div class="flex space-x-4">
                        <a href="{{ route('penginapans.edit', $penginapan) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                            Edit
                        </a>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</body>
</html>