<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Penghubung paket dengan menu. */
    public function up(): void
    {
        Schema::create('detail_paket', function (Blueprint $t) {
            $t->id();
            $t->foreignId('paket_diet_id')->constrained('paket_diets')->cascadeOnDelete();
            $t->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $t->unique(['paket_diet_id', 'menu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_paket');
    }
};
