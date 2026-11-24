<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'kode_penyewaan',
    'nama_pelanggan',
    'no_hp',
    'jenis_sewa',
    'lama_sewa',
    'tempat_id',
    'unit_ps_id',
    'unit_tv_id',
    'harga_sewa_id',
    'harga_satuan',
    'harga_tv_satuan',
    'total_harga',
    'metode_pembayaran',
    'uang_dibayar',
    'uang_kembalian',
    'metode_pembayaran_denda',
    'uang_dibayar_denda',
    'uang_kembalian_denda',
    'mulai_pada',
    'batas_kembali',
    'selesai_pada',
    'status_ktp',
    'tarif_denda_per_jam',
    'toleransi_denda_menit',
    'denda',
    'keterangan_denda',
    'status_denda',
    'kasir_id',
    'status_penyewaan',
])]
class Penyewaan extends Model
{
    protected $table = 'penyewaans';

    public function tempat(): BelongsTo
    {
        return $this->belongsTo(Tempat::class, 'tempat_id');
    }

    public function unitPs(): BelongsTo
    {
        return $this->belongsTo(UnitPs::class, 'unit_ps_id');
    }

    public function unitTv(): BelongsTo
    {
        return $this->belongsTo(UnitTv::class, 'unit_tv_id');
    }

    public function hargaSewa(): BelongsTo
    {
        return $this->belongsTo(HargaSewa::class, 'harga_sewa_id');
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    protected function casts(): array
    {
        return [
            'lama_sewa' => 'integer',
            'harga_satuan' => 'decimal:2',
            'harga_tv_satuan' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'uang_dibayar' => 'decimal:2',
            'uang_kembalian' => 'decimal:2',
            'uang_dibayar_denda' => 'decimal:2',
            'uang_kembalian_denda' => 'decimal:2',
            'tarif_denda_per_jam' => 'integer',
            'toleransi_denda_menit' => 'integer',
            'denda' => 'integer',
            'mulai_pada' => 'datetime',
            'batas_kembali' => 'datetime',
            'selesai_pada' => 'datetime',
        ];
    }
}
