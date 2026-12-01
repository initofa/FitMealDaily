<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** Kategori diet: Weight Loss, High Protein, Vegetarian. */
    public function up(): void
    {
        Schema::create('kategoris', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->text('deskripsi')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};
