
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_ps', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ps')->unique();
            $table->string('jenis_ps');

            // Penempatan PS
            $table->enum('penempatan', [
                'di_tempat',
                'dibawa_pulang',
            ]);

            // Kondisi unit PS
            $table->enum('status', [
                'tersedia',
                'disewa',
                'perbaikan',
            ])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_ps');
    }
};
