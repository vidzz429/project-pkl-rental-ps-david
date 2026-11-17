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
        Schema::create('harga_sewas', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_sewa', [
                'di_tempat',
                'dibawa_pulang'
            ]);
            $table->string('jenis_ps');
            $table->unsignedTinyInteger('paket_jam')->nullable();
            $table->boolean('dengan_tv')->default(false);
            $table->decimal('harga',10,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harga_sewas');
    }
};
