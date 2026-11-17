
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            $table->enum('metode_pembayaran_denda', [
                'cash',
                'qris',
            ])->nullable()->after('status_denda');

            $table->decimal('uang_dibayar_denda', 10, 2)
                ->nullable()
                ->after('metode_pembayaran_denda');

            $table->decimal('uang_kembalian_denda', 10, 2)
                ->nullable()
                ->after('uang_dibayar_denda');
        });
    }

    public function down(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran_denda',
                'uang_dibayar_denda',
                'uang_kembalian_denda',
            ]);
        });
    }
};
