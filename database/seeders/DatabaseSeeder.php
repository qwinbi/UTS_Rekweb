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

        // Data Wisata - BASIC DATA
        Wisata::create([
            'nama_tempat' => 'Malioboro',
            'slug' => 'malioboro',
            'lokasi' => 'Jl. Malioboro, Yogyakarta',
            'deskripsi' => 'Jalan shopping terkenal di Yogyakarta',
            'kategori' => 'modern',
            'foto' => 'wisatas/malioboro.jpg',
            'rating' => 4.5,
            'harga_tiket' => 0,
            'is_active' => true,
        ]);

        // Data Paket - BASIC DATA
        PaketPerjalanan::create([
            'nama_paket' => 'Paket 1 Hari',
            'slug' => 'paket-1-hari',
            'harga' => 500000,
            'durasi' => 1,
            'min_orang' => 2,
            'fasilitas' => 'Transportasi, Guide, Tiket Masuk',
            'deskripsi' => 'Paket wisata 1 hari',
            'is_popular' => true,
            'is_active' => true,
        ]);

        // Data Penginapan - BASIC DATA
        Penginapan::create([
            'nama_penginapan' => 'Hotel Contoh',
            'slug' => 'hotel-contoh',
            'alamat' => 'Jl. Contoh No. 123',
            'kontak' => '(0274) 123456',
            'email' => 'info@hotelcontoh.com',
            'harga_per_malam' => 450000,
            'tipe' => 'hotel',
            'bintang' => 3,
            'fasilitas' => 'AC, WiFi, Breakfast',
            'deskripsi' => 'Hotel contoh untuk testing',
            'foto' => 'penginapans/hotel-contoh.jpg',
            'rating' => 4.2,
            'is_rekomendasi' => true,
            'is_active' => true,
        ]);
    }
}