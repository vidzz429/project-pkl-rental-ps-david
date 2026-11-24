<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_tvs', function (Blueprint $table) {
            $table->id();

            // Kode TV otomatis dan tidak boleh sama
            $table->string('kode_tv')->unique();

            // Merek TV yang diketik sendiri
            $table->string('merek_tv');

            // Ukuran TV dalam inci
            $table->unsignedSmallInteger('ukuran_inci');

            // Menentukan penggunaan TV
            $table->enum('penempatan', [
                'di_tempat',
                'dibawa_pulang'
            ]);

            // Status ketersediaan TV
            $table->enum('status', [
                'tersedia',
                'disewa',
                'perbaikan'
            ])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_tvs');
    }
};