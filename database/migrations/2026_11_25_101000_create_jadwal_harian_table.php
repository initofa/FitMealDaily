<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Satu baris per tanggal makan. Dapur memasak dan Admin mengabari per baris ini. */
    public function up(): void
    {
        Schema::create('jadwal_harian', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $t->unsignedSmallInteger('hari_ke');             // 1, 2, 3, ... sampai durasi_hari
            $t->date('tanggal')->index();                    // tanggal makan
            // menunggu | dimasak | siap_diantar | diantar | diterima | dibatalkan
            $t->string('status', 20)->default('menunggu')->index();
            $t->timestamp('mulai_masak_pada')->nullable();   // Dapur menekan Mulai Masak
            $t->timestamp('siap_pada')->nullable();          // Dapur menekan Pesanan Selesai
            $t->timestamp('diantar_pada')->nullable();       // Admin menekan Kabari Pelanggan (WA)
            $t->timestamp('diterima_pada')->nullable();
            $t->timestamps();
            $t->unique(['pesanan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_harian');
    }
};
