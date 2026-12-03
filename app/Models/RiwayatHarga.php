<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatHarga extends Model
{
    protected $table = 'riwayat_hargas';

    protected $fillable = [
        'jenis_barang',
        'nama_barang',
        'jenis_sewa',
        'harga_lama',
        'harga_baru',
        'aksi',
        'diubah_oleh',
    ];

    protected function casts(): array
    {
        return [
            'harga_lama' => 'decimal:2',
            'harga_baru' => 'decimal:2',
        ];
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}