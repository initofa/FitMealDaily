<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Transaksi Midtrans: satu pembayaran lunas 100% per pesanan. */
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $t->string('midtrans_order_id')->unique();
            $t->string('midtrans_transaction_id')->nullable();
            $t->decimal('nominal', 12, 2);                   // = total_harga pesanan
            $t->string('metode')->nullable();
            $t->string('status', 15)->default('pending');    // pending | berhasil | gagal | expire
            $t->string('snap_token')->nullable();
            $t->timestamp('paid_at')->nullable()->index();
            $t->json('respons')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
