<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    // Data KTP dan dokumentasi lama
    'ktp_path',
    'foto_sebelum',
    'foto_sesudah',
    'dokumen_diupload_oleh',

    // Data pengembalian
    'waktu_pengembalian_sebenarnya',
    'waktu_dicatat_kembali',
    'alasan_perbedaan_waktu',
    'pengembalian_dicatat_oleh',

    // Data denda
    'status_ktp',
    'tarif_denda_per_jam',
    'toleransi_denda_menit',
    'denda',
    'denda_kerusakan',
    'tingkat_kerusakan',
    'keterangan_denda',
    'barang_bermasalah',
    'keterangan_kerusakan',
    'status_denda',
    'denda_dibayar_pada',
    'denda_dibayar_oleh',

    // Data kasir dan status
    'kasir_id',
    'status_penyewaan',
])]
class Penyewaan extends Model
{
    protected $table = 'penyewaans';

    // Relasi tempat
    public function tempat(): BelongsTo
    {
        return $this->belongsTo(Tempat::class, 'tempat_id');
    }

    // Relasi unit PS
    public function unitPs(): BelongsTo
    {
        return $this->belongsTo(UnitPs::class, 'unit_ps_id');
    }

    // Relasi unit TV
    public function unitTv(): BelongsTo
    {
        return $this->belongsTo(UnitTv::class, 'unit_tv_id');
    }

    // Relasi harga sewa
    public function hargaSewa(): BelongsTo
    {
        return $this->belongsTo(HargaSewa::class, 'harga_sewa_id');
    }

    // Relasi kasir yang membuat penyewaan
    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    // Relasi dokumentasi penyewaan
    public function dokumentasi(): HasMany
    {
        return $this->hasMany(
            DokumentasiPenyewaan::class,
            'penyewaan_id'
        );
    }

    // Relasi petugas yang mengunggah dokumen lama
    public function dokumenDiuploadOleh(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'dokumen_diupload_oleh'
        );
    }

    // Relasi pembayaran denda
    public function dendaDibayarOleh(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'denda_dibayar_oleh'
        );
    }

    // Relasi petugas yang mencatat pengembalian
    public function pengembalianDicatatOleh(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'pengembalian_dicatat_oleh'
        );
    }

    // Relasi perpanjangan penyewaan
    public function perpanjangan(): HasMany
    {
        return $this->hasMany(
            PerpanjanganPenyewaan::class,
            'penyewaan_id'
        );
    }

    // Casting tipe data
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
            'denda_kerusakan' => 'integer',

            'barang_bermasalah' => 'array',

            'mulai_pada' => 'datetime',
            'batas_kembali' => 'datetime',
            'selesai_pada' => 'datetime',
            'waktu_pengembalian_sebenarnya' => 'datetime',
            'waktu_dicatat_kembali' => 'datetime',
            'denda_dibayar_pada' => 'datetime',
        ];
    }
}