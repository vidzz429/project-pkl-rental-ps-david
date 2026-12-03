
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Pengaturan denda yang berlaku saat ini.
        Schema::create('pengaturan_dendas', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tarif_per_jam')->default(2000);
            $table->unsignedSmallInteger('toleransi_menit')->default(20);

            $table->timestamps();
        });

        // Membuat pengaturan awal.
        DB::table('pengaturan_dendas')->insert([
            'id' => 1,
            'tarif_per_jam' => 2000,
            'toleransi_menit' => 20,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Riwayat perubahan pengaturan denda.
        Schema::create('riwayat_pengaturan_dendas', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tarif_per_jam');
            $table->unsignedSmallInteger('toleransi_menit');

            $table->foreignId('diubah_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('created_at');
        });

        // Tabel transaksi penyewaan.
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();

            // Identitas pelanggan dan transaksi.
            $table->string('kode_penyewaan')->unique();
            $table->string('nama_pelanggan');
            $table->string('no_hp', 20)->nullable();

            // Jenis dan lama penyewaan.
            $table->enum('jenis_sewa', [
                'di_tempat',
                'dibawa_pulang',
            ]);

            $table->unsignedSmallInteger('lama_sewa');

            // Tempat yang digunakan.
            $table->foreignId('tempat_id')
                ->nullable()
                ->constrained('tempats')
                ->restrictOnDelete();

            // Unit PS.
            $table->foreignId('unit_ps_id')
                ->constrained('unit_ps')
                ->restrictOnDelete();

            // Unit TV.
            $table->foreignId('unit_tv_id')
                ->nullable()
                ->constrained('unit_tvs')
                ->restrictOnDelete();

            // Harga PS.
            $table->foreignId('harga_sewa_id')
                ->constrained('harga_sewas')
                ->restrictOnDelete();

            $table->decimal('harga_satuan', 10, 2);
            $table->decimal('harga_tv_satuan', 10, 2)->default(0);
            $table->decimal('total_harga', 10, 2);

            // Pembayaran awal.
            $table->enum('metode_pembayaran', [
                'cash',
                'qris',
            ]);

            $table->decimal('uang_dibayar', 10, 2)->default(0);
            $table->decimal('uang_kembalian', 10, 2)->default(0);

            // Pembayaran denda.
            $table->enum('metode_pembayaran_denda', [
                'cash',
                'qris',
            ])->nullable();

            $table->decimal('uang_dibayar_denda', 10, 2)->nullable();
            $table->decimal('uang_kembalian_denda', 10, 2)->nullable();

            // Waktu penyewaan.
            $table->dateTime('mulai_pada');
            $table->dateTime('batas_kembali');
            $table->dateTime('selesai_pada')->nullable();

            // Status KTP.
            $table->enum('status_ktp', [
                'tidak_diperlukan',
                'ditahan',
                'dikembalikan',
            ])->default('tidak_diperlukan');

            // Salinan pengaturan denda ketika transaksi dibuat.
            $table->unsignedBigInteger('tarif_denda_per_jam')->default(2000);
            $table->unsignedSmallInteger('toleransi_denda_menit')->default(20);

            // Denda dalam rupiah bulat.
            $table->unsignedBigInteger('denda')->default(0);
            $table->text('keterangan_denda')->nullable();

            // Catatan barang yang rusak atau hilang.
            $table->json('barang_bermasalah')->nullable();
            $table->text('keterangan_kerusakan')->nullable();

            // Status pembayaran denda.
            $table->enum('status_denda', [
                'tidak_ada',
                'belum_dibayar',
                'lunas',
            ])->default('tidak_ada');

            // Kasir yang melayani.
            $table->foreignId('kasir_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Status penyewaan.
            $table->enum('status_penyewaan', [
                'berjalan',
                'selesai',
            ])->default('berjalan');

            $table->timestamps();

            $table->index([
                'jenis_sewa',
                'status_penyewaan',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
        Schema::dropIfExists('riwayat_pengaturan_dendas');
        Schema::dropIfExists('pengaturan_dendas');
    }
};
