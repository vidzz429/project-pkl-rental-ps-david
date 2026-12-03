
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi_penyewaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penyewaan_id')
                ->constrained('penyewaans')
                ->cascadeOnDelete();

            $table->enum('jenis_dokumentasi', [
                'ktp',
                'foto_sebelum',
                'foto_sesudah',
            ]);

            $table->string('path', 1024);
            $table->string('nama_asli')->nullable();
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('ukuran_byte')->default(0);

            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index([
                'penyewaan_id',
                'jenis_dokumentasi',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_penyewaans');
    }
};
