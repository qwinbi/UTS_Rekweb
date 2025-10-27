<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Add user_id to wisatas table
        if (Schema::hasTable('wisatas') && !Schema::hasColumn('wisatas', 'user_id')) {
            Schema::table('wisatas', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            });
        }

        // Add user_id to penginapans table
        if (Schema::hasTable('penginapans') && !Schema::hasColumn('penginapans', 'user_id')) {
            Schema::table('penginapans', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            });
        }

        // Add user_id to paket_perjalanans table
        if (Schema::hasTable('paket_perjalanans') && !Schema::hasColumn('paket_perjalanans', 'user_id')) {
            Schema::table('paket_perjalanans', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        // Remove user_id from tables
        Schema::table('wisatas', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('penginapans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('paket_perjalanans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};