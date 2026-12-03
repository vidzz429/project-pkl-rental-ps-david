<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan status Nonaktif pada unit PS.
        DB::statement("
            ALTER TABLE unit_ps
            MODIFY status ENUM(
                'tersedia',
                'disewa',
                'perbaikan',
                'nonaktif'
            ) NOT NULL DEFAULT 'tersedia'
        ");

        // Menambahkan status Nonaktif pada unit TV.
        DB::statement("
            ALTER TABLE unit_tvs
            MODIFY status ENUM(
                'tersedia',
                'disewa',
                'perbaikan',
                'nonaktif'
            ) NOT NULL DEFAULT 'tersedia'
        ");

        // Membuat tabel riwayat perubahan harga.
        Schema::create('riwayat_hargas', function (Blueprint $table) {
            $table->id();

            $table->enum('jenis_barang', ['PS', 'TV']);
            $table->string('nama_barang');
            $table->string('jenis_sewa')->nullable();

            $table->decimal('harga_lama', 10, 2)->nullable();
            $table->decimal('harga_baru', 10, 2)->nullable();

            $table->string('aksi', 20);

            $table->foreignId('diubah_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('created_at');
            $table->index('jenis_barang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_hargas');

        DB::table('unit_ps')
            ->where('status', 'nonaktif')
            ->update(['status' => 'perbaikan']);

        DB::table('unit_tvs')
            ->where('status', 'nonaktif')
            ->update(['status' => 'perbaikan']);

        DB::statement("
            ALTER TABLE unit_ps
            MODIFY status ENUM(
                'tersedia',
                'disewa',
                'perbaikan'
            ) NOT NULL DEFAULT 'tersedia'
        ");

        DB::statement("
            ALTER TABLE unit_tvs
            MODIFY status ENUM(
                'tersedia',
                'disewa',
                'perbaikan'
            ) NOT NULL DEFAULT 'tersedia'
        ");
    }
};