<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Dokumentasi dan pengembalian penyewaan
        |--------------------------------------------------------------------------
        */

        Schema::table('penyewaans', function (Blueprint $table) {
            $table->string('ktp_path')->nullable();

            $table->json('foto_sebelum')->nullable();
            $table->json('foto_sesudah')->nullable();

            $table->foreignId('dokumen_diupload_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('waktu_pengembalian_sebenarnya')
                ->nullable();

            $table->dateTime('waktu_dicatat_kembali')
                ->nullable();

            $table->text('alasan_perbedaan_waktu')
                ->nullable();

            $table->foreignId('pengembalian_dicatat_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('tingkat_kerusakan', [
                'ringan',
                'sedang',
                'berat',
            ])->nullable();

            $table->unsignedBigInteger('denda_kerusakan')
                ->default(0);
        });

        /*
        |--------------------------------------------------------------------------
        | Pengaturan tarif kerusakan
        |--------------------------------------------------------------------------
        */

        Schema::table('pengaturan_dendas', function (Blueprint $table) {
            $table->unsignedBigInteger('denda_kerusakan_ringan')
                ->default(0);

            $table->unsignedBigInteger('denda_kerusakan_sedang')
                ->default(0);

            $table->unsignedBigInteger('denda_kerusakan_berat')
                ->default(0);
        });

        /*
        |--------------------------------------------------------------------------
        | Riwayat perpanjangan penyewaan Di Tempat
        |--------------------------------------------------------------------------
        */

        Schema::create('perpanjangan_penyewaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penyewaan_id')
                ->constrained('penyewaans')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('tambahan_jam');

            // Tarif disimpan sebagai snapshot.
            $table->decimal('tarif_per_jam', 10, 2);
            $table->decimal('biaya_tambahan', 12, 2);

            $table->dateTime('batas_sebelumnya');
            $table->dateTime('batas_baru');

            $table->enum('metode_pembayaran', [
                'cash',
                'qris',
            ]);

            $table->decimal('uang_dibayar', 12, 2)->default(0);
            $table->decimal('uang_kembalian', 12, 2)->default(0);

            $table->foreignId('dicatat_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('penyewaan_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perpanjangan_penyewaans');

        Schema::table('pengaturan_dendas', function (Blueprint $table) {
            $table->dropColumn([
                'denda_kerusakan_ringan',
                'denda_kerusakan_sedang',
                'denda_kerusakan_berat',
            ]);
        });

        Schema::table('penyewaans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dokumen_diupload_oleh');
            $table->dropConstrainedForeignId('pengembalian_dicatat_oleh');

            $table->dropColumn([
                'ktp_path',
                'foto_sebelum',
                'foto_sesudah',
                'waktu_pengembalian_sebenarnya',
                'waktu_dicatat_kembali',
                'alasan_perbedaan_waktu',
                'tingkat_kerusakan',
                'denda_kerusakan',
            ]);
        });
    }
};