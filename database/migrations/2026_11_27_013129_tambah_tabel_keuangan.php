<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            $table->dateTime('denda_dibayar_pada')
                ->nullable()
                ->after('status_denda');

            $table->foreignId('denda_dibayar_oleh')
                ->nullable()
                ->after('denda_dibayar_pada')
                ->constrained('users')
                ->nullOnDelete();
        });

        // Mengisi tanggal untuk denda lama yang sudah lunas.
        // updated_at dipakai sebagai perkiraan waktu pelunasan
        // karena transaksi lama belum menyimpan tanggal khusus.
        DB::table('penyewaans')
            ->where('status_denda', 'lunas')
            ->whereNull('denda_dibayar_pada')
            ->update([
                'denda_dibayar_pada' => DB::raw('updated_at'),
            ]);

        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();

            $table->string('kategori', 100);
            $table->text('keterangan');
            $table->decimal('jumlah', 12, 2);

            $table->dateTime('tanggal_pengeluaran');

            $table->enum('metode_pembayaran', [
                'cash',
                'qris',
                'transfer',
            ]);

            $table->string('bukti_pembayaran')->nullable();

            $table->foreignId('dicatat_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('tanggal_pengeluaran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');

        Schema::table('penyewaans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('denda_dibayar_oleh');
            $table->dropColumn('denda_dibayar_pada');
        });
    }
};