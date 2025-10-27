<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Jika tabel users sudah ada (dari Breeze), skip
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->enum('role', ['admin', 'guest'])->default('guest');
                $table->rememberToken();
                $table->timestamps();
                $table->boolean('is_admin')->default(0);
            });
        }

        // Tabel wisatas - buat baru atau alter jika sudah ada
        if (!Schema::hasTable('wisatas')) {
            Schema::create('wisatas', function (Blueprint $table) {
                $table->id();
                $table->string('nama_tempat');
                $table->string('slug')->unique()->nullable();
                $table->string('lokasi');
                $table->text('deskripsi');
                $table->enum('kategori', ['alam', 'budaya', 'kuliner', 'modern']);
                $table->string('foto')->nullable();
                $table->decimal('rating', 3, 1)->default(0);
                $table->time('jam_buka')->nullable();
                $table->time('jam_tutup')->nullable();
                $table->decimal('harga_tiket', 10, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                
                $table->index('kategori');
                $table->index('is_active');
                $table->index('rating');
            });
        } else {
            // Jika tabel sudah ada, tambah kolom yang missing
            Schema::table('wisatas', function (Blueprint $table) {
                if (!Schema::hasColumn('wisatas', 'slug')) {
                    $table->string('slug')->unique()->nullable()->after('nama_tempat');
                }
                if (!Schema::hasColumn('wisatas', 'rating')) {
                    $table->decimal('rating', 3, 1)->default(0)->after('foto');
                }
                if (!Schema::hasColumn('wisatas', 'jam_buka')) {
                    $table->time('jam_buka')->nullable()->after('rating');
                }
                if (!Schema::hasColumn('wisatas', 'jam_tutup')) {
                    $table->time('jam_tutup')->nullable()->after('jam_buka');
                }
                if (!Schema::hasColumn('wisatas', 'harga_tiket')) {
                    $table->decimal('harga_tiket', 10, 2)->default(0)->after('jam_tutup');
                }
                if (!Schema::hasColumn('wisatas', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('harga_tiket');
                }
            });
        }

        // Tabel paket_perjalanans - buat baru atau alter jika sudah ada
        if (!Schema::hasTable('paket_perjalanans')) {
            Schema::create('paket_perjalanans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_paket');
                $table->string('slug')->unique()->nullable();
                $table->decimal('harga', 12, 2);
                $table->integer('durasi');
                $table->integer('min_orang')->default(1);
                $table->integer('max_orang')->nullable();
                $table->text('fasilitas');
                $table->text('deskripsi');
                $table->text('itinerary')->nullable();
                $table->text('syarat_ketentuan')->nullable();
                $table->boolean('is_popular')->default(false);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                
                $table->index('harga');
                $table->index('is_popular');
                $table->index('is_active');
            });
        } else {
            Schema::table('paket_perjalanans', function (Blueprint $table) {
                if (!Schema::hasColumn('paket_perjalanans', 'slug')) {
                    $table->string('slug')->unique()->nullable()->after('nama_paket');
                }
                if (!Schema::hasColumn('paket_perjalanans', 'min_orang')) {
                    $table->integer('min_orang')->default(1)->after('durasi');
                }
                if (!Schema::hasColumn('paket_perjalanans', 'max_orang')) {
                    $table->integer('max_orang')->nullable()->after('min_orang');
                }
                if (!Schema::hasColumn('paket_perjalanans', 'itinerary')) {
                    $table->text('itinerary')->nullable()->after('deskripsi');
                }
                if (!Schema::hasColumn('paket_perjalanans', 'syarat_ketentuan')) {
                    $table->text('syarat_ketentuan')->nullable()->after('itinerary');
                }
                if (!Schema::hasColumn('paket_perjalanans', 'is_popular')) {
                    $table->boolean('is_popular')->default(false)->after('syarat_ketentuan');
                }
                if (!Schema::hasColumn('paket_perjalanans', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('is_popular');
                }
            });
        }

        // Tabel penginapans - buat baru atau alter jika sudah ada
        if (!Schema::hasTable('penginapans')) {
            Schema::create('penginapans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_penginapan');
                $table->string('slug')->unique()->nullable();
                $table->text('alamat');
                $table->string('kontak');
                $table->string('email')->nullable();
                $table->string('website')->nullable();
                $table->decimal('harga_per_malam', 12, 2);
                $table->enum('tipe', ['hotel', 'villa', 'guest_house', 'homestay', 'resort'])->default('hotel');
                $table->integer('bintang')->nullable();
                $table->text('fasilitas');
                $table->text('deskripsi');
                $table->string('foto')->nullable();
                $table->decimal('rating', 3, 1)->default(0);
                $table->boolean('is_rekomendasi')->default(false);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                
                $table->index('tipe');
                $table->index('bintang');
                $table->index('is_rekomendasi');
                $table->index('is_active');
            });
        } else {
            Schema::table('penginapans', function (Blueprint $table) {
                if (!Schema::hasColumn('penginapans', 'slug')) {
                    $table->string('slug')->unique()->nullable()->after('nama_penginapan');
                }
                if (!Schema::hasColumn('penginapans', 'email')) {
                    $table->string('email')->nullable()->after('kontak');
                }
                if (!Schema::hasColumn('penginapans', 'website')) {
                    $table->string('website')->nullable()->after('email');
                }
                if (!Schema::hasColumn('penginapans', 'tipe')) {
                    $table->enum('tipe', ['hotel', 'villa', 'guest_house', 'homestay', 'resort'])->default('hotel')->after('harga_per_malam');
                }
                if (!Schema::hasColumn('penginapans', 'bintang')) {
                    $table->integer('bintang')->nullable()->after('tipe');
                }
                if (!Schema::hasColumn('penginapans', 'rating')) {
                    $table->decimal('rating', 3, 1)->default(0)->after('foto');
                }
                if (!Schema::hasColumn('penginapans', 'is_rekomendasi')) {
                    $table->boolean('is_rekomendasi')->default(false)->after('rating');
                }
                if (!Schema::hasColumn('penginapans', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('is_rekomendasi');
                }
            });
        }
    }

    public function down()
    {
        // Hanya drop jika ingin reset lengkap
        Schema::dropIfExists('penginapans');
        Schema::dropIfExists('paket_perjalanans');
        Schema::dropIfExists('wisatas');
        // Jangan drop users karena ada Breeze
    }
};