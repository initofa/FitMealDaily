<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Menu makanan dan minuman beserta panduan resep. */
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('jenis', 20)->default('makanan')->index(); // makanan | minuman
            $t->text('deskripsi')->nullable();
            $t->text('bahan_takaran')->nullable();                   // panduan resep untuk Dapur
            $t->text('langkah_pembuatan')->nullable();
            $t->unsignedSmallInteger('estimasi_waktu_masak')->nullable(); // menit
            $t->text('catatan_koki')->nullable();
            $t->unsignedInteger('kalori')->nullable();
            $t->decimal('harga', 12, 2)->default(0);
            $t->string('foto')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
