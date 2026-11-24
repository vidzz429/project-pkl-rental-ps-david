<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_tvs', function (Blueprint $table) {
            $table->id();

            // Ukuran TV dalam inci
            $table->unsignedSmallInteger('ukuran_inci')->unique();

            // Harga tambahan TV per hari
            $table->decimal('harga', 10, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_tvs');
    }
};