<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Snapshot paket yang dipesan. */
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $t->foreignId('paket_diet_id')->nullable()->constrained('paket_diets')->nullOnDelete();
            $t->string('nama_item');                         // snapshot nama paket
            $t->text('isi_menu')->nullable();                // snapshot daftar menu
            $t->decimal('harga_satuan', 12, 2);              // snapshot harga paket per hari
            $t->unsignedSmallInteger('qty');                 // jumlah hari
            $t->decimal('subtotal', 12, 2);                  // (harga + tambahan kustomisasi) x hari
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
