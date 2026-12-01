<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Paket katering yang dijual. */
    public function up(): void
    {
        Schema::create('paket_diets', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_id')->constrained('kategoris')->restrictOnDelete();
            $t->string('nama');
            $t->text('deskripsi')->nullable();
            $t->decimal('harga_per_hari', 12, 2);            // sudah termasuk ongkos kirim
            $t->unsignedInteger('kalori')->nullable();
            $t->unsignedSmallInteger('durasi_default')->default(7);
            $t->string('gambar')->nullable();
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_diets');
    }
};
