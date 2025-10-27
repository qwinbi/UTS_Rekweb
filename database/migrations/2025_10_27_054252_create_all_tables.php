<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'guest'])->default('guest');
            $table->timestamps();
        });

        // Tabel wisatas
        Schema::create('wisatas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tempat');
            $table->string('lokasi');
            $table->text('deskripsi');
            $table->enum('kategori', ['alam', 'budaya', 'kuliner', 'modern']);
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        // Tabel paket_perjalanans
        Schema::create('paket_perjalanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->decimal('harga', 12, 2);
            $table->integer('durasi');
            $table->text('fasilitas');
            $table->text('deskripsi');
            $table->timestamps();
        });

        // Tabel penginapans
        Schema::create('penginapans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penginapan');
            $table->text('alamat');
            $table->string('kontak');
            $table->decimal('harga_per_malam', 12, 2);
            $table->text('fasilitas');
            $table->string('foto')->nullable();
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