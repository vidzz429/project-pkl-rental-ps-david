<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('penyewaans', function (Blueprint $table) {
        $table->enum('metode_pembayaran', ['cash', 'qris'])
            ->after('total_harga');
    });
}

public function down(): void
{
    Schema::table('penyewaans', function (Blueprint $table) {
        $table->dropColumn('metode_pembayaran');
    });
}
};
