<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tarif_per_jam',
    'toleransi_menit',
    'denda_kerusakan_ringan',
    'denda_kerusakan_sedang',
    'denda_kerusakan_berat',
    'diubah_oleh',
])]
class RiwayatPengaturanDenda extends Model
{
    protected $table = 'riwayat_pengaturan_dendas';

    protected function casts(): array
    {
        return [
            'tarif_per_jam' => 'integer',
            'toleransi_menit' => 'integer',
            'denda_kerusakan_ringan' => 'integer',
            'denda_kerusakan_sedang' => 'integer',
            'denda_kerusakan_berat' => 'integer',
        ];
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}
