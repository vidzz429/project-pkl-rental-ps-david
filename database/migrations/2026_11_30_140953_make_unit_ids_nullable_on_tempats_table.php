
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lepaskan foreign key lama.
        Schema::table('tempats', function (Blueprint $table) {
            $table->dropForeign(['unit_ps_id']);
            $table->dropForeign(['unit_tv_id']);
        });

        // Izinkan pasangan PS dan TV bernilai NULL.
        Schema::table('tempats', function (Blueprint $table) {
            $table->unsignedBigInteger('unit_ps_id')
                ->nullable()
                ->change();

            $table->unsignedBigInteger('unit_tv_id')
                ->nullable()
                ->change();
        });

        // Pasang kembali foreign key.
        Schema::table('tempats', function (Blueprint $table) {
            $table->foreign('unit_ps_id')
                ->references('id')
                ->on('unit_ps')
                ->restrictOnDelete();

            $table->foreign('unit_tv_id')
                ->references('id')
                ->on('unit_tvs')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Periksa apakah masih ada pasangan unit yang kosong.
        $adaUnitKosong = DB::table('tempats')
            ->whereNull('unit_ps_id')
            ->orWhereNull('unit_tv_id')
            ->exists();

        if ($adaUnitKosong) {
            throw new \RuntimeException(
                'Rollback gagal. Pasangkan kembali seluruh PS dan TV yang masih kosong sebelum membatalkan migration.'
            );
        }

        // Lepaskan foreign key.
        Schema::table('tempats', function (Blueprint $table) {
            $table->dropForeign(['unit_ps_id']);
            $table->dropForeign(['unit_tv_id']);
        });

        // Kembalikan kolom menjadi wajib diisi.
        Schema::table('tempats', function (Blueprint $table) {
            $table->unsignedBigInteger('unit_ps_id')
                ->nullable(false)
                ->change();

            $table->unsignedBigInteger('unit_tv_id')
                ->nullable(false)
                ->change();
        });

        // Pasang kembali foreign key.
        Schema::table('tempats', function (Blueprint $table) {
            $table->foreign('unit_ps_id')
                ->references('id')
                ->on('unit_ps')
                ->restrictOnDelete();

            $table->foreign('unit_tv_id')
                ->references('id')
                ->on('unit_tvs')
                ->restrictOnDelete();
        });
    }
};
