<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_pengaturan_dendas', function (Blueprint $table) {
            if (!Schema::hasColumn('riwayat_pengaturan_dendas', 'denda_kerusakan_ringan')) {
                $table->unsignedBigInteger('denda_kerusakan_ringan')
                    ->default(0);
            }

            if (!Schema::hasColumn('riwayat_pengaturan_dendas', 'denda_kerusakan_sedang')) {
                $table->unsignedBigInteger('denda_kerusakan_sedang')
                    ->default(0);
            }

            if (!Schema::hasColumn('riwayat_pengaturan_dendas', 'denda_kerusakan_berat')) {
                $table->unsignedBigInteger('denda_kerusakan_berat')
                    ->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_pengaturan_dendas', function (Blueprint $table) {
            $columns = [
                'denda_kerusakan_ringan',
                'denda_kerusakan_sedang',
                'denda_kerusakan_berat',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('riwayat_pengaturan_dendas', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};