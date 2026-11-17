<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            $table->decimal('uang_dibayar', 10, 2)
                ->nullable()
                ->after('metode_pembayaran');

            $table->decimal('uang_kembalian', 10, 2)
                ->nullable()
                ->after('uang_dibayar');
        });
    }

    public function down(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            $table->dropColumn([
                'uang_dibayar',
                'uang_kembalian',
            ]);
        });
    }
};