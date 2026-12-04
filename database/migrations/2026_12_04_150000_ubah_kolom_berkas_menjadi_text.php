<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Ubah kolom berkas agar muat menyimpan gambar/bukti base64 di database (serverless-friendly). */
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $t) {
            $t->text('foto')->nullable()->change();
        });

        Schema::table('paket_diets', function (Blueprint $t) {
            $t->text('gambar')->nullable()->change();
        });

        Schema::table('pengeluarans', function (Blueprint $t) {
            $t->text('bukti')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $t) {
            $t->string('foto')->nullable()->change();
        });

        Schema::table('paket_diets', function (Blueprint $t) {
            $t->string('gambar')->nullable()->change();
        });

        Schema::table('pengeluarans', function (Blueprint $t) {
            $t->string('bukti')->nullable()->change();
        });
    }
};
