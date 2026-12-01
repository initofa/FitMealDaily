<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Pilihan pengganti yang bisa dipilih pelanggan. */
    public function up(): void
    {
        Schema::create('opsi_kustomisasi', function (Blueprint $t) {
            $t->id();
            $t->string('kelompok');                          // Karbohidrat / Protein / Sayuran / Lainnya
            $t->string('nama');
            $t->decimal('tambahan_harga', 12, 2)->default(0); // per hari
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opsi_kustomisasi');
    }
};
