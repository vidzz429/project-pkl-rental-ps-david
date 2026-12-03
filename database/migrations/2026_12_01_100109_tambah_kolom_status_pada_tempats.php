
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom status pada tabel tempat.
     */
    public function up(): void
    {
        Schema::table('tempats', function (Blueprint $table) {
            $table->string('status', 20)
                ->default('aktif')
                ->after('nama_tempat')
                ->index();
        });
    }

    /**
     * Menghapus kolom status.
     */
    public function down(): void
    {
        Schema::table('tempats', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
