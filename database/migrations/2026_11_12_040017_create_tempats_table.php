<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tempats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tempat')->unique();
            $table->string('nama_tempat');
            
            $table->foreignId('unit_ps_id')
            ->unique()
            ->constrained('unit_ps')
            ->restrictOnDelete();

            $table->foreignId('unit_tv_id')
            ->unique()
            ->constrained('unit_tvs')
            ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tempats');
    }
};
