<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'tarif_per_jam',
    'toleransi_menit',
    'denda_kerusakan_ringan',
    'denda_kerusakan_sedang',
    'denda_kerusakan_berat',
])]
class PengaturanDenda extends Model
{
    protected $table = 'pengaturan_dendas';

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
}
