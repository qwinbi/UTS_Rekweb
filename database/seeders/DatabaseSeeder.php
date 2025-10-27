<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wisata;
use App\Models\PaketPerjalanan;
use App\Models\Penginapan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Users
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('041102'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Guest',
            'email' => 'guest@mail.com',
            'password' => Hash::make('12345'),
            'role' => 'guest'
        ]);

        // Wisata dengan foto dari Unsplash
        Wisata::create([
            'nama_tempat' => 'Malioboro',
            'lokasi' => 'Jl. Malioboro, Yogyakarta',
            'deskripsi' => 'Jalan shopping terkenal di Yogyakarta dengan berbagai pedagang kaki lima dan toko souvenir. Menjadi ikon kota Yogyakarta yang selalu ramai dikunjungi wisatawan.',
            'kategori' => 'Belanja',
            'foto' => 'malioboro.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Candi Prambanan',
            'lokasi' => 'Bokoharjo, Prambanan, Sleman',
            'deskripsi' => 'Candi Hindu terbesar di Indonesia yang merupakan Situs Warisan Dunia UNESCO. Memiliki arsitektur yang megah dengan relief cerita Ramayana.',
            'kategori' => 'Sejarah',
            'foto' => 'prambanan.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Pantai Parangtritis',
            'lokasi' => 'Parangtritis, Kretek, Bantul',
            'deskripsi' => 'Pantai indah dengan ombak besar dan pemandangan sunset yang menakjubkan. Dikelilingi oleh bukit-bukit pasir yang eksotis.',
            'kategori' => 'Alam',
            'foto' => 'parangtritis.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Taman Sari',
            'lokasi' => 'Patehan, Kraton, Yogyakarta',
            'deskripsi' => 'Kompleks bekas taman kerajaan dari Kesultanan Yogyakarta yang memiliki nilai sejarah tinggi. Terdapat kolam pemandian, gedung, dan lorong bawah tanah.',
            'kategori' => 'Sejarah',
            'foto' => 'taman_sari.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'HeHa Sky View',
            'lokasi' => 'Jl. Dlingo, Patuk, Gunungkidul',
            'deskripsi' => 'Destinasi wisata modern dengan berbagai spot foto menarik dan pemandangan kota Yogyakarta dari ketinggian. Cocok untuk keluarga dan anak muda.',
            'kategori' => 'Modern',
            'foto' => 'heha_sky.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Keraton Yogyakarta',
            'lokasi' => 'Jl. Rotowijayan, Yogyakarta',
            'deskripsi' => 'Istana resmi Kesultanan Yogyakarta yang masih berfungsi hingga sekarang. Menyimpan berbagai koleksi budaya dan sejarah Jawa.',
            'kategori' => 'Budaya',
            'foto' => 'keraton.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Candi Borobudur',
            'lokasi' => 'Borobudur, Magelang',
            'deskripsi' => 'Candi Buddha terbesar di dunia yang merupakan warisan budaya UNESCO. Memiliki 504 patung Buddha dan 2.672 panel relief.',
            'kategori' => 'Sejarah',
            'foto' => 'borobudur.jpg'
        ]);

        Wisata::create([
            'nama_tempat' => 'Jalan Sosrowijayan',
            'lokasi' => 'Sosrowijayan, Yogyakarta',
            'deskripsi' => 'Kawasan kuliner dan penginapan murah di dekat Malioboro. Menyediakan berbagai makanan khas Jogja dengan harga terjangkau.',
            'kategori' => 'Kuliner',
            'foto' => 'sosrowijayan.jpg'
        ]);

        // Paket Perjalanan dengan foto
        PaketPerjalanan::create([
            'nama_paket' => 'Paket 1 Hari - Jelajah Ikon Jogja',
            'harga' => 500000,
            'durasi' => '1 Hari',
            'fasilitas' => 'Transportasi AC, Guide profesional, Tiket masuk 2 wisata, Makan siang 1x, Air mineral, Dokumentasi foto',
            'deskripsi' => 'Paket wisata sehari menelusuri keindahan ikon Yogyakarta. Mengunjungi destinasi utama dengan waktu yang optimal.'
        ]);

        PaketPerjalanan::create([
            'nama_paket' => 'Paket 2 Hari - Eksplorasi Budaya',
            'harga' => 900000,
            'durasi' => '2 Hari 1 Malam',
            'fasilitas' => 'Transportasi AC, Guide profesional, Tiket masuk 4 wisata, Penginapan bintang 3 (1 malam), Makan 4x, Snack, Asuransi perjalanan',
            'deskripsi' => 'Paket wisata 2 hari dengan pengalaman lebih lengkap. Menjelajahi kekayaan budaya dan sejarah Yogyakarta secara mendalam.'
        ]);

        PaketPerjalanan::create([
            'nama_paket' => 'Paket 3 Hari - Experience Complete',
            'harga' => 1200000,
            'durasi' => '3 Hari 2 Malam',
            'fasilitas' => 'Transportasi AC, Guide profesional, Tiket masuk 6 wisata, Penginapan bintang 3 (2 malam), Makan 6x, Snack, Souvenir khas, Asuransi perjalanan, Welcome drink',
            'deskripsi' => 'Paket wisata komprehensif untuk menikmati Yogyakarta secara maksimal. Kombinasi wisata alam, budaya, dan kuliner terbaik.'
        ]);

        PaketPerjalanan::create([
            'nama_paket' => 'Paket Hemat - Backpacker',
            'harga' => 300000,
            'durasi' => '1 Hari',
            'fasilitas' => 'Transportasi umum, Tiket masuk 2 wisata, Peta wisata, Rekomendasi kuliner',
            'deskripsi' => 'Paket ekonomis untuk backpacker yang ingin menjelajahi Jogja dengan budget terbatas.'
        ]);

        PaketPerjalanan::create([
            'nama_paket' => 'Paket Keluarga - Fun Experience',
            'harga' => 1500000,
            'durasi' => '2 Hari 1 Malam',
            'fasilitas' => 'Transportasi AC besar, Guide ramah anak, Tiket masuk 5 wisata keluarga, Penginapan keluarga, Makan 4x, Aktivitas anak, Asuransi keluarga',
            'deskripsi' => 'Paket khusus keluarga dengan destinasi yang cocok untuk semua usia. Pengalaman berwisata yang menyenangkan dan edukatif.'
        ]);

        // Penginapan dengan foto
        Penginapan::create([
            'nama_penginapan' => 'Hotel Grand Inna Malioboro',
            'alamat' => 'Jl. Malioboro No.60, Yogyakarta 55213',
            'kontak' => '(0274) 515255',
            'harga_per_malam' => 600000,
            'fasilitas' => 'AC, WiFi gratis, Kolam renang, Restoran 24 jam, Room service, Parkir gratis, Business center, Laundry',
            'foto' => 'hotel_malioboro.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'The Alana Yogyakarta',
            'alamat' => 'Jl. Bintang No.1, Yogyakarta 55232',
            'kontak' => '(0274) 566555',
            'harga_per_malam' => 750000,
            'fasilitas' => 'AC, WiFi gratis, Gym, Spa, Restoran mewah, Bar, Kolam renang indoor, Concierge, Airport shuttle',
            'foto' => 'hotel_alana.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Omah Ndeso Villa',
            'alamat' => 'Jl. Parangtritis Km.12, Bantul, Yogyakarta',
            'kontak' => '(0274) 123456',
            'harga_per_malam' => 450000,
            'fasilitas' => 'AC, WiFi gratis, Dapur lengkap, Terrace pribadi, Parkir gratis, Garden, BBQ area, Bicycle rental',
            'foto' => 'villa_omah.jpg'
        ]);

        // Penginapan dengan foto
        Penginapan::create([
            'nama_penginapan' => 'Hotel Grand Inna Malioboro',
            'alamat' => 'Jl. Malioboro No.60, Yogyakarta 55213',
            'kontak' => '(0274) 515255',
            'harga_per_malam' => 600000,
            'fasilitas' => 'AC, WiFi gratis, Kolam renang, Restoran 24 jam, Room service, Parkir gratis, Business center, Laundry',
            'foto' => 'hotel_malioboro.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'The Alana Yogyakarta',
            'alamat' => 'Jl. Bintang No.1, Yogyakarta 55232',
            'kontak' => '(0274) 566555',
            'harga_per_malam' => 750000,
            'fasilitas' => 'AC, WiFi gratis, Gym, Spa, Restoran mewah, Bar, Kolam renang indoor, Concierge, Airport shuttle',
            'foto' => 'hotel_alana.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Omah Ndeso Villa',
            'alamat' => 'Jl. Parangtritis Km.12, Bantul, Yogyakarta',
            'kontak' => '(0274) 123456',
            'harga_per_malam' => 450000,
            'fasilitas' => 'AC, WiFi gratis, Dapur lengkap, Terrace pribadi, Parkir gratis, Garden, BBQ area, Bicycle rental',
            'foto' => 'villa_omah.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Phoenix Hotel Yogyakarta',
            'alamat' => 'Jl. Jend. Sudirman No.9, Yogyakarta',
            'kontak' => '(0274) 566617',
            'harga_per_malam' => 800000,
            'fasilitas' => 'AC, WiFi gratis, Kolam renang, Fitness center, 2 Restoran, Bar, Meeting rooms, Airport transfer',
            'foto' => 'hotel_phoenix.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Greenhost Boutique Hotel',
            'alamat' => 'Jl. Prawirotaman No.10, Yogyakarta',
            'kontak' => '(0274) 388111',
            'harga_per_malam' => 550000,
            'fasilitas' => 'AC, WiFi gratis, Rooftop garden, Vegan restaurant, Co-working space, Yoga deck, Art gallery, Eco-friendly',
            'foto' => 'hotel_greenhost.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Hotel Santika Premiere Yogyakarta',
            'alamat' => 'Jl. Jend. Sudirman No.19, Yogyakarta',
            'kontak' => '(0274) 563036',
            'harga_per_malam' => 700000,
            'fasilitas' => 'AC, WiFi gratis, Kolam renang, Spa, Restoran, Cafe, Ballroom, Executive lounge, Kids club',
            'foto' => 'hotel_santika.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Crystal Lotus Hotel',
            'alamat' => 'Jl. Kh Wahid Hasyim No.36, Yogyakarta',
            'kontak' => '(0274) 585333',
            'harga_per_malam' => 480000,
            'fasilitas' => 'AC, WiFi gratis, Restoran, Meeting room, Roof top bar, Laundry service, Tour desk, 24-hour front desk',
            'foto' => 'hotel_crystal.jpg'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Jambuluwuk Malioboro Hotel',
            'alamat' => 'Jl. Gajah Mada No.67, Yogyakarta',
            'kontak' => '(0274) 548888',
            'harga_per_malam' => 650000,
            'fasilitas' => 'AC, WiFi gratis, 2 Swimming pools, 3 Restaurants, Fitness center, Spa, Kids playground, Business center',
            'foto' => 'hotel_jambuluwuk.jpg'
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Login: admin@mail.com / 041102');
        $this->command->info('Guest Login: guest@mail.com / 12345');
    }
}