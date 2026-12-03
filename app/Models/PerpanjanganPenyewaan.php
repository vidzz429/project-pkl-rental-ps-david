<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class PerpanjanganPenyewaan extends Model
{
    protected $table = 'perpanjangan_penyewaans';

    protected $fillable = [
        'penyewaan_id',
        'tambahan_jam',
        'tarif_per_jam',
        'biaya_tambahan',
        'batas_sebelumnya',
        'batas_baru',
        'metode_pembayaran',
        'uang_dibayar',
        'uang_kembalian',
        'dicatat_oleh',
    ];

    /**
     * Ketika perpanjangan berhasil disimpan,
     * perbarui durasi dan total harga transaksi induk.
     */
    protected static function booted(): void
    {
        static::created(function (self $perpanjangan): void {
            DB::transaction(function () use ($perpanjangan) {
                $penyewaan = Penyewaan::query()
                    ->whereKey($perpanjangan->penyewaan_id)
                    ->lockForUpdate()
                    ->first();

                if (!$penyewaan) {
                    return;
                }

                // Perpanjangan ini hanya untuk penyewaan di tempat.
                if ($penyewaan->jenis_sewa !== 'di_tempat') {
                    return;
                }

                // Tambahkan jumlah jam.
                $penyewaan->increment(
                    'lama_sewa',
                    (int) $perpanjangan->tambahan_jam
                );

                // Tambahkan biaya perpanjangan ke total transaksi.
                $penyewaan->increment(
                    'total_harga',
                    (float) $perpanjangan->biaya_tambahan
                );
            });
        });
    }

    protected function casts(): array
    {
        return [
            'tambahan_jam' => 'integer',
            'tarif_per_jam' => 'decimal:2',
            'biaya_tambahan' => 'decimal:2',

            'batas_sebelumnya' => 'datetime',
            'batas_baru' => 'datetime',

            'uang_dibayar' => 'decimal:2',
            'uang_kembalian' => 'decimal:2',
        ];
    }

    // Relasi ke transaksi penyewaan.
    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(
            Penyewaan::class,
            'penyewaan_id'
        );
    }

    // Kasir yang mencatat perpanjangan.
    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'dicatat_oleh'
        );
    }
}