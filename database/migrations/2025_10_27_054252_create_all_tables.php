<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel Users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('guest');
            $table->timestamps();
        });

        // Tabel Wisatas
        Schema::create('wisatas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tempat');
            $table->string('lokasi');
            $table->text('deskripsi');
            $table->string('kategori');
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        // Tabel Paket Perjalanans
        Schema::create('paket_perjalanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->integer('harga');
            $table->string('durasi');
            $table->text('fasilitas');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // Tabel Penginapans - UPDATE: tambah kolom foto
        Schema::create('penginapans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penginapan');
            $table->string('alamat');
            $table->string('kontak');
            $table->integer('harga_per_malam');
            $table->text('fasilitas')->nullable();
            $table->string('foto')->nullable(); // TAMBAHKAN INI
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penginapans');
        Schema::dropIfExists('paket_perjalanans');
        Schema::dropIfExists('wisatas');
        Schema::dropIfExists('users');
    }
};