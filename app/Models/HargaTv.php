<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'ukuran_inci',
    'harga'
])]
class HargaTv extends Model
{
    // Menggunakan tabel harga_tvs
    protected $table = 'harga_tvs';

    // Mengubah ukuran TV menjadi angka
    protected function casts(): array
    {
        return [
            'ukuran_inci' => 'integer',
            'harga' => 'decimal:2',
        ];
    }
}