<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Kategori biaya operasional. */
    public function up(): void
    {
        Schema::create('kategori_pengeluaran', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_pengeluaran');
    }
};
