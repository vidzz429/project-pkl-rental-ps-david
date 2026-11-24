<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_sewas', function (Blueprint $table) {
            $table->id();

            // Jenis penyewaan
            $table->enum('jenis_sewa', [
                'di_tempat',
                'dibawa_pulang'
            ]);

            // Jenis PS, misalnya PS3, PS4, PS5
            $table->string('jenis_ps');

            // Harga sewa PS
            $table->decimal('harga', 10, 2);

            // Mencegah harga ganda untuk jenis sewa dan PS yang sama
            $table->unique(['jenis_sewa', 'jenis_ps']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_sewas');
    }
};