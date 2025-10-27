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
        ]);

        // User Guest
        User::create([
            'name' => 'Guest',
            'email' => 'guest@mail.com',
            'password' => Hash::make('12345'),
            'role' => 'guest',
        ]);

        // Data Wisata
        Wisata::create([
            'nama_tempat' => 'Malioboro',
            'lokasi' => 'Jl. Malioboro, Yogyakarta',
            'deskripsi' => 'Jalan shopping terkenal di Yogyakarta dengan berbagai toko dan kuliner khas',
            'kategori' => 'modern',
            'foto' => 'malioboro.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Candi Prambanan',
            'lokasi' => 'Jl. Raya Solo - Yogyakarta No.16',
            'deskripsi' => 'Candi Hindu terbesar di Indonesia dengan arsitektur yang megah',
            'kategori' => 'budaya',
            'foto' => 'prambanan.jpg'
        ]);

        // Data Paket Perjalanan
        PaketPerjalanan::create([
            'nama_paket' => 'Paket 1 Hari',
            'harga' => 500000,
            'durasi' => 1,
            'fasilitas' => 'Transportasi, Guide, Tiket Masuk 3 Wisata, Makan 2x',
            'deskripsi' => 'Paket wisata 1 hari mengunjungi tempat-tempat ikonik Jogja'
        ]);

        PaketPerjalanan::create([
            'nama_paket' => 'Paket 2 Hari',
            'harga' => 900000,
            'durasi' => 2,
            'fasilitas' => 'Transportasi, Guide, Tiket Masuk 5 Wisata, Penginapan 1 Malam, Makan 4x',
            'deskripsi' => 'Paket wisata 2 hari dengan pengalaman lebih lengkap'
        ]);

        // Data Penginapan
        Penginapan::create([
            'nama_penginapan' => 'Hotel Grand Inna Malioboro',
            'alamat' => 'Jl. Malioboro No.60, Yogyakarta',
            'kontak' => '(0274) 583000',
            'harga_per_malam' => 450000,
            'fasilitas' => 'AC, WiFi, Breakfast, Swimming Pool',
            'foto' => 'hotel_malioboro.jpg'
        ]);
    }
}