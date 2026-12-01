<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Pengeluaran operasional, termasuk biaya pengantaran. */
    public function up(): void
    {
        Schema::create('pengeluarans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_pengeluaran_id')->constrained('kategori_pengeluaran')->restrictOnDelete();
            $t->string('nama_biaya');
            $t->decimal('nominal', 12, 2);
            $t->date('tanggal')->index();
            $t->text('deskripsi')->nullable();
            $t->string('bukti')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
