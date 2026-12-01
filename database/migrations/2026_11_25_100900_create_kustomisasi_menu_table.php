<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Snapshot kustomisasi yang dipilih pelanggan. */
    public function up(): void
    {
        Schema::create('kustomisasi_menu', function (Blueprint $t) {
            $t->id();
            $t->foreignId('detail_pesanan_id')->constrained('detail_pesanan')->cascadeOnDelete();
            $t->foreignId('opsi_kustomisasi_id')->nullable()->constrained('opsi_kustomisasi')->nullOnDelete();
            $t->string('kelompok');
            $t->string('nama');
            $t->decimal('tambahan_harga', 12, 2)->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kustomisasi_menu');
    }
};
