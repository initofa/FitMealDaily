<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Pesanan induk: satu transaksi, satu pembayaran lunas. */
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $t) {
            $t->id();
            $t->string('kode_pesanan')->unique();            // sekaligus nomor struk, mis. FM-20261125-001
            $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('paket_diet_id')->nullable()->constrained('paket_diets')->nullOnDelete();
            $t->foreignId('diskon_id')->nullable()->constrained('diskons')->nullOnDelete();
            $t->date('tanggal_mulai');
            $t->unsignedSmallInteger('durasi_hari');
            $t->text('alamat_pengiriman');
            $t->text('catatan')->nullable();
            $t->decimal('subtotal', 12, 2);                  // harga paket + kustomisasi (ongkir sudah termasuk)
            $t->decimal('biaya_ongkir', 12, 2)->default(0);
            $t->decimal('jarak_km', 8, 2)->nullable();
            $t->decimal('lat_tujuan', 10, 7)->nullable();
            $t->decimal('lng_tujuan', 10, 7)->nullable();
            $t->decimal('nominal_diskon', 12, 2)->default(0); // snapshot
            $t->decimal('total_harga', 12, 2);               // total akhir, dibayar lunas 100%
            $t->decimal('total_dibayar', 12, 2)->default(0);
            // menunggu_pembayaran | menunggu_konfirmasi | diproses | selesai | dibatalkan
            $t->string('status_pesanan', 30)->default('menunggu_pembayaran')->index();
            // belum_bayar | lunas | kadaluarsa
            $t->string('status_pembayaran', 30)->default('belum_bayar')->index();
            $t->timestamp('dikonfirmasi_pada')->nullable();  // saat Admin mengonfirmasi pesanan
            $t->timestamp('selesai_pada')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
