<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'tarif_per_jam',
    'toleransi_menit',
])]
class PengaturanDenda extends Model
{
    protected $table = 'pengaturan_dendas';

    protected function casts(): array
    {
        return [
            'tarif_per_jam' => 'integer',
            'toleransi_menit' => 'integer',
        ];
    }
}