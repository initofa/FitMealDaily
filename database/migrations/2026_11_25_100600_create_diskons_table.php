<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Diskon harian atau kode promo yang diatur Admin. */
    public function up(): void
    {
        Schema::create('diskons', function (Blueprint $t) {
            $t->id();
            $t->string('nama_promo');
            $t->string('kode_promo')->nullable()->unique();
            $t->string('tipe_diskon', 10);                   // persen | nominal
            $t->decimal('nilai_diskon', 12, 2);
            $t->decimal('maksimal_diskon', 12, 2)->nullable(); // batas potongan untuk tipe persen
            $t->decimal('minimal_transaksi', 12, 2)->default(0);
            $t->unsignedInteger('kuota_pesanan')->nullable(); // batas maksimal pesanan/pemakaian (null = tanpa batas)
            $t->unsignedInteger('jumlah_terpakai')->default(0);
            $t->unsignedInteger('batas_per_pelanggan')->nullable();
            $t->boolean('is_otomatis')->default(true);
            $t->date('tanggal_mulai');
            $t->date('tanggal_selesai');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diskons');
    }
};
