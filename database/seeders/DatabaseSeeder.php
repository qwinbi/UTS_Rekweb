<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wisata;
use App\Models\PaketPerjalanan;
use App\Models\Penginapan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Users
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => bcrypt('041102'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Guest',
            'email' => 'guest@mail.com',
            'password' => bcrypt('12345'),
            'role' => 'guest'
        ]);

        // Wisata
        Wisata::create([
            'nama_tempat' => 'Malioboro',
            'lokasi' => 'Jl. Malioboro, Yogyakarta',
            'deskripsi' => 'Jalan shopping terkenal di Yogyakarta dengan berbagai pedagang kaki lima dan toko souvenir.',
            'kategori' => 'Belanja',
            'foto' => 'malioboro.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Candi Prambanan',
            'lokasi' => 'Bokoharjo, Prambanan, Sleman',
            'deskripsi' => 'Candi Hindu terbesar di Indonesia yang merupakan Situs Warisan Dunia UNESCO.',
            'kategori' => 'Sejarah',
            'foto' => 'prambanan.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Pantai Parangtritis',
            'lokasi' => 'Parangtritis, Kretek, Bantul',
            'deskripsi' => 'Pantai indah dengan ombak besar dan pemandangan sunset yang menakjubkan.',
            'kategori' => 'Alam',
            'foto' => 'parangtritis.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Taman Sari',
            'lokasi' => 'Patehan, Kraton, Yogyakarta',
            'deskripsi' => 'Kompleks bekas taman kerajaan dari Kesultanan Yogyakarta yang memiliki nilai sejarah tinggi.',
            'kategori' => 'Sejarah',
            'foto' => 'taman_sari.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'HeHa Sky View',
            'lokasi' => 'Jl. Dlingo, Patuk, Gunungkidul',
            'deskripsi' => 'Destinasi wisata modern dengan berbagai spot foto menarik dan pemandangan kota Yogyakarta.',
            'kategori' => 'Modern',
            'foto' => 'heha_sky.jpg'
        ]);

        // Paket Perjalanan
        PaketPerjalanan::create([
            'nama_paket' => 'Paket 1 Hari',
            'harga' => 500000,
            'durasi' => '1 Hari',
            'fasilitas' => 'Transportasi, Guide, Tiket Masuk 2 Wisata, Makan 2x',
            'deskripsi' => 'Paket wisata sehari menelusuri keindahan Yogyakarta'
        ]);

        PaketPerjalanan::create([
            'nama_paket' => 'Paket 2 Hari',
            'harga' => 900000,
            'durasi' => '2 Hari 1 Malam',
            'fasilitas' => 'Transportasi, Guide, Tiket Masuk 4 Wisata, Penginapan 1 Malam, Makan 4x',
            'deskripsi' => 'Paket wisata 2 hari dengan pengalaman lebih lengkap'
        ]);

        PaketPerjalanan::create([
            'nama_paket' => 'Paket 3 Hari',
            'harga' => 1200000,
            'durasi' => '3 Hari 2 Malam',
            'fasilitas' => 'Transportasi, Guide, Tiket Masuk 6 Wisata, Penginapan 2 Malam, Makan 6x, Souvenir',
            'deskripsi' => 'Paket wisata komprehensif untuk menikmati Yogyakarta secara maksimal'
        ]);

        // Penginapan
        Penginapan::create([
            'nama_penginapan' => 'Hotel Grand Inna Malioboro',
            'alamat' => 'Jl. Malioboro No.60, Yogyakarta',
            'kontak' => '(0274) 515255',
            'harga_per_malam' => 600000,
            'fasilitas' => 'AC, WiFi, Kolam Renang, Restoran, Parkir'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'The Alana Yogyakarta',
            'alamat' => 'Jl. Bintang No.1, Yogyakarta',
            'kontak' => '(0274) 566555',
            'harga_per_malam' => 750000,
            'fasilitas' => 'AC, WiFi, Gym, Spa, Restoran, Room Service'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Omah Ndeso Villa',
            'alamat' => 'Jl. Parangtritis Km.12, Bantul',
            'kontak' => '(0274) 123456',
            'harga_per_malam' => 450000,
            'fasilitas' => 'AC, WiFi, Dapur, Terrace, Parkir, Garden'
        ]);
    }
}