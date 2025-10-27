<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Wisata;
use App\Models\PaketPerjalanan;
use App\Models\Penginapan;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // User Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('041102'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // User Guest
        User::create([
            'name' => 'Guest',
            'email' => 'guest@mail.com',
            'password' => Hash::make('12345'),
            'role' => 'guest',
            'email_verified_at' => now(),
        ]);

        // Data Wisata
        Wisata::create([
            'nama_tempat' => 'Malioboro',
            'slug' => 'malioboro',
            'lokasi' => 'Jl. Malioboro, Yogyakarta',
            'deskripsi' => 'Jalan shopping terkenal di Yogyakarta dengan berbagai toko dan kuliner khas. Tempat ini menjadi ikon kota Yogyakarta yang selalu ramai dikunjungi wisatawan.',
            'kategori' => 'modern',
            'foto' => 'wisatas/malioboro.jpg',
            'rating' => 4.5,
            'jam_buka' => '08:00',
            'jam_tutup' => '22:00',
            'harga_tiket' => 0,
            'is_active' => true,
        ]);

        Wisata::create([
            'nama_tempat' => 'Candi Prambanan',
            'slug' => 'candi-prambanan',
            'lokasi' => 'Jl. Raya Solo - Yogyakarta No.16, Kranggan, Bokoharjo, Kec. Prambanan, Kabupaten Sleman',
            'deskripsi' => 'Candi Hindu terbesar di Indonesia dengan arsitektur yang megah. Didedikasikan untuk Trimurti: Brahma, Wisnu, dan Siwa.',
            'kategori' => 'budaya',
            'foto' => 'wisatas/prambanan.jpg',
            'rating' => 4.8,
            'jam_buka' => '06:00',
            'jam_tutup' => '17:00',
            'harga_tiket' => 50000,
            'is_active' => true,
        ]);

        // Data Paket Perjalanan
        PaketPerjalanan::create([
            'nama_paket' => 'Paket 1 Hari Jogja Ekspres',
            'slug' => 'paket-1-hari-jogja-ekspres',
            'harga' => 500000,
            'durasi' => 1,
            'min_orang' => 2,
            'max_orang' => 6,
            'fasilitas' => 'Transportasi AC, Guide profesional, Tiket masuk 3 wisata, Makan siang 1x, Air mineral, Dokumentasi foto',
            'deskripsi' => 'Paket wisata 1 hari mengunjungi tempat-tempat ikonik Jogja. Cocok untuk wisatawan yang memiliki waktu terbatas.',
            'itinerary' => "08:00 - Penjemputan di hotel\n09:00 - Candi Prambanan\n12:00 - Makan siang\n13:30 - Keraton Yogyakarta\n15:30 - Malioboro\n17:00 - Pengantaran ke hotel",
            'syarat_ketentuan' => 'Harga sudah termasuk semua yang tercantum di fasilitas. Tidak termasuk pengeluaran pribadi.',
            'is_popular' => true,
            'is_active' => true,
        ]);

        // Data Penginapan
        Penginapan::create([
            'nama_penginapan' => 'Hotel Grand Inna Malioboro',
            'slug' => 'hotel-grand-inna-malioboro',
            'alamat' => 'Jl. Malioboro No.60, Suryatmajan, Danurejan, Yogyakarta 55213',
            'kontak' => '(0274) 583000',
            'email' => 'info@grandinnamalioboro.com',
            'website' => 'https://www.grandinnamalioboro.com',
            'harga_per_malam' => 450000,
            'tipe' => 'hotel',
            'bintang' => 3,
            'fasilitas' => 'AC, WiFi gratis, Breakfast, Swimming pool, Restaurant, Room service, Parking',
            'deskripsi' => 'Hotel bersejarah yang terletak di jantung kota Yogyakarta, tepat di seberang jalan Malioboro yang terkenal.',
            'foto' => 'penginapans/hotel-malioboro.jpg',
            'rating' => 4.2,
            'is_rekomendasi' => true,
            'is_active' => true,
        ]);

        // Create additional data
        $this->createAdditionalData();
    }

    private function createAdditionalData()
    {
        // Additional wisata
        Wisata::factory(10)->create();
        
        // Additional packages
        PaketPerjalanan::factory(5)->create();
        
        // Additional accommodations
        Penginapan::factory(8)->create();
        
        // Additional users
        User::factory(5)->create(['role' => 'guest']);
    }
}