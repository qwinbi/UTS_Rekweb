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
    public function run(): void
    {
        // === USERS ===
        User::updateOrCreate(
            ['email' => 'admin@email.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('54321'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'guest@email.com'],
            [
                'name' => 'Guest',
                'password' => Hash::make('12345'),
                'role' => 'guest',
                'email_verified_at' => now(),
            ]
        );

        // === WISATA ===
        Wisata::create([
            'nama_tempat' => 'Malioboro',
            'lokasi' => 'Jl. Malioboro, Yogyakarta',
            'deskripsi' => 'Jalan shopping terkenal di Yogyakarta dengan berbagai toko dan kuliner khas.',
            'harga_tiket' => 0,
            'foto' => 'wisatas/malioboro.jpg',
            'is_active' => true,
        ]);

        Wisata::create([
            'nama_tempat' => 'Candi Prambanan',
            'lokasi' => 'Jl. Raya Solo - Yogyakarta No.16',
            'deskripsi' => 'Candi Hindu terbesar di Indonesia dengan arsitektur yang megah.',
            'harga_tiket' => 50000,
            'foto' => 'wisatas/prambanan.jpg',
            'is_active' => true,
        ]);

        // === PAKET PERJALANAN ===
        PaketPerjalanan::create([
            'nama_paket' => 'Paket 1 Hari Jogja Ekspres',
            'harga' => 500000,
            'durasi' => 1,
            'min_orang' => 2,
            'max_orang' => 6,
            'fasilitas' => 'Transportasi AC, Guide, Tiket masuk 3 wisata, Makan siang 1x',
            'deskripsi' => 'Paket wisata 1 hari mengunjungi tempat-tempat ikonik Jogja.',
            'itinerary' => "08:00 - Penjemputan\n09:00 - Candi Prambanan\n12:00 - Makan siang\n13:30 - Keraton\n15:30 - Malioboro\n17:00 - Pengantaran",
            'syarat_ketentuan' => 'Harga sudah termasuk fasilitas, tidak termasuk pengeluaran pribadi.',
            'is_popular' => true,
            'is_active' => true,
        ]);

        // === PENGINAPAN ===
        Penginapan::create([
            'nama_penginapan' => 'Hotel Grand Inna Malioboro',
            'alamat' => 'Jl. Malioboro No.60, Yogyakarta',
            'kontak' => '0274-123456',
            'harga_per_malam' => 450000,
            'tipe' => 'hotel',
            'fasilitas' => 'AC, WiFi, Breakfast, Swimming pool',
            'deskripsi' => 'Hotel bersejarah di jantung kota Yogyakarta.',
            'foto' => 'penginapans/hotel-malioboro.jpg',
            'is_rekomendasi' => true,
            'is_active' => true,
        ]);
    }
}
