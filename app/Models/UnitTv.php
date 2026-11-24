<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kode_tv',
    'merek_tv',
    'ukuran_inci',
    'penempatan',
    'status'
])]
class UnitTv extends Model
{
    // Menggunakan tabel unit_tvs
    protected $table = 'unit_tvs';

    // Mengatur tipe data ukuran TV
    protected function casts(): array
    {
        return [
            'ukuran_inci' => 'integer',
        ];
    }
}