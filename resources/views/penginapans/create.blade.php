<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Wisata Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('wisatas.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Daftar Wisata
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Tambah Wisata Baru</h1>
            <p class="text-gray-600 mt-2">Isi form berikut untuk menambahkan wisata baru</p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <form action="{{ route('wisatas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Wisata -->
                    <div class="md:col-span-2">
                        <label for="nama_wisata" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Wisata *
                        </label>
                        <input type="text" id="nama_wisata" name="nama_wisata" 
                               value="{{ old('nama_wisata') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               required>
                        @error('nama_wisata')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Lokasi -->
                    <div class="md:col-span-2">
                        <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                            Lokasi *
                        </label>
                        <input type="text" id="lokasi" name="lokasi" 
                               value="{{ old('lokasi') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               required>
                        @error('lokasi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Harga Tiket dan Jam Operasional -->
                    <div>
                        <label for="harga_tiket" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga Tiket *
                        </label>
                        <input type="number" id="harga_tiket" name="harga_tiket" 
                               value="{{ old('harga_tiket') }}" min="0" step="1000"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               required>
                        @error('harga_tiket')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_operasional" class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Operasional *
                        </label>
                        <input type="text" id="jam_operasional" name="jam_operasional" 
                               value="{{ old('jam_operasional') }}"
                               placeholder="Contoh: 08:00 - 17:00"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               required>
                        @error('jam_operasional')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori dan Rating -->
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori *
                        </label>
                        <select id="kategori" name="kategori" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                            <option value="">Pilih Kategori</option>
                            <option value="alam" {{ old('kategori') == 'alam' ? 'selected' : '' }}>Alam</option>
                            <option value="budaya" {{ old('kategori') == 'budaya' ? 'selected' : '' }}>Budaya</option>
                            <option value="sejarah" {{ old('kategori') == 'sejarah' ? 'selected' : '' }}>Sejarah</option>
                            <option value="keluarga" {{ old('kategori') == 'keluarga' ? 'selected' : '' }}>Keluarga</option>
                            <option value="petualangan" {{ old('kategori') == 'petualangan' ? 'selected' : '' }}>Petualangan</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">
                            Rating (0-5)
                        </label>
                        <input type="number" id="rating" name="rating" 
                               value="{{ old('rating', 0) }}" min="0" max="5" step="0.1"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        @error('rating')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gambar -->
                    <div class="md:col-span-2">
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-2">
                            Gambar Wisata *
                        </label>
                        <input type="file" id="gambar" name="gambar" 
                               accept="image/jpg,image/jpeg,image/png"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                               required>
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG (Max: 5MB)</p>
                        @error('gambar')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fasilitas -->
                    <div class="md:col-span-2">
                        <label for="fasilitas" class="block text-sm font-medium text-gray-700 mb-2">
                            Fasilitas *
                        </label>
                        <textarea id="fasilitas" name="fasilitas" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                  placeholder="Contoh: Parkir, Toilet, Mushola, Warung makan, Spot foto"
                                  required>{{ old('fasilitas') }}</textarea>
                        @error('fasilitas')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi *
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                  placeholder="Deskripsikan keunikan dan daya tarik wisata ini"
                                  required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Checkbox Rekomendasi -->
                    <div class="md:col-span-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_rekomendasi" value="1" 
                                   {{ old('is_rekomendasi') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Jadikan sebagai wisata rekomendasi</span>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('wisatas.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition duration-200">
                        Batal
                    </a>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Wisata
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>