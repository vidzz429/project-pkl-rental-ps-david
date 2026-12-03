
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $kolomDenda = [
            'denda_kerusakan_ringan',
            'denda_kerusakan_sedang',
            'denda_kerusakan_berat',
        ];

        foreach ($kolomDenda as $namaKolom) {
            if (!Schema::hasColumn('pengaturan_dendas', $namaKolom)) {
                Schema::table('pengaturan_dendas', function (Blueprint $table) use ($namaKolom) {
                    $table->unsignedBigInteger($namaKolom)
                        ->default(0);
                });
            }
        }
    }

    public function down(): void
    {
        /*
         * Kolom tidak dihapus saat rollback karena sebagian kolom
         * mungkin sudah tersedia sebelum migration ini dijalankan.
         * Ini untuk menjaga data pengaturan denda yang sudah ada.
         */
    }
};
