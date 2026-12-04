<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Selisih kalori (kkal) per porsi terhadap menu standar. Boleh negatif (mis. porsi nasi dikurangi).
        Schema::table('opsi_kustomisasi', function (Blueprint $table) {
            $table->integer('tambahan_kalori')->default(0)->after('tambahan_harga');
        });

        // Snapshot kalori opsi pada saat pesanan dibuat.
        Schema::table('kustomisasi_menu', function (Blueprint $table) {
            $table->integer('tambahan_kalori')->default(0)->after('tambahan_harga');
        });
    }

    public function down(): void
    {
        Schema::table('kustomisasi_menu', fn (Blueprint $t) => $t->dropColumn('tambahan_kalori'));
        Schema::table('opsi_kustomisasi', fn (Blueprint $t) => $t->dropColumn('tambahan_kalori'));
    }
};
