<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('jenis_item', 10);                       // paket | makanan | minuman
            $table->foreignId('paket_diet_id')->nullable()->constrained('paket_diets')->cascadeOnDelete();
            $table->foreignId('menu_id')->nullable()->constrained('menus')->cascadeOnDelete();
            $table->string('nama_item', 150);                       // snapshot nama
            // Hash jenis + id + id opsi terurut. Kombinasi sama => satu baris (qty bertambah).
            $table->string('kunci_item', 40);
            $table->unsignedSmallInteger('qty')->default(1);        // porsi (paket: porsi per hari)
            $table->integer('kalori_satuan')->nullable();           // snapshot kkal per porsi (dasar + opsi)
            $table->json('opsi_terpilih')->nullable();              // [{id,kelompok,nama,tambahan_harga,tambahan_kalori}]
            $table->timestamps();

            $table->unique(['user_id', 'kunci_item']);
            $table->index('jenis_item');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang_items');
    }
};
