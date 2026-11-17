
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();

            // kode transaksi
            $table->string('kode_penyewaan')->unique();

            // data pelanggan
            $table->string('nama_pelanggan');
            $table->string('no_hp')->nullable();

            // jenis penyewaan
            $table->enum('jenis_sewa', [
                'di_tempat',
                'dibawa_pulang'
            ]);

            // durasi sewa dalam jam atau hari
            $table->unsignedSmallInteger('lama_sewa');

            // relasi tempat bermain
            $table->foreignId('tempat_id')
                ->nullable()
                ->constrained('tempats')
                ->restrictOnDelete();

            // relasi unit PS
            $table->foreignId('unit_ps_id')
                ->constrained('unit_ps')
                ->restrictOnDelete();

            // relasi unit TV (boleh kosong)
            $table->foreignId('unit_tv_id')
                ->nullable()
                ->constrained('unit_tvs')
                ->restrictOnDelete();

            // relasi harga sewa
            $table->foreignId('harga_sewa_id')
                ->constrained('harga_sewas')
                ->restrictOnDelete();

            // harga saat transaksi
            $table->decimal('harga_satuan', 10, 2);
            $table->decimal('total_harga', 10, 2);

            // waktu penyewaan
            $table->dateTime('mulai_pada');
            $table->dateTime('batas_kembali');
            $table->dateTime('selesai_pada')->nullable();

            // status KTP
            $table->enum('status_ktp', [
                'tidak_diperlukan',
                'ditahan',
                'dikembalikan'
            ])->default('tidak_diperlukan');

            // dnda keterlambatan atau kerusakan
            $table->decimal('denda', 10, 2)->default(0);
            $table->text('keterangan_denda')->nullable();

            $table->enum('status_denda', [
                'tidak_ada',
                'belum_dibayar',
                'lunas'
            ])->default('tidak_ada');

            // kasir yng mencatat transaksi
            $table->foreignId('kasir_id')
                ->constrained('users')
                ->restrictOnDelete();

            // status penyewaan
            $table->enum('status_penyewaan', [
                'berjalan',
                'selesai'
            ])->default('berjalan');

            $table->timestamps();

            $table->index([
                'jenis_sewa',
                'status_penyewaan'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};
