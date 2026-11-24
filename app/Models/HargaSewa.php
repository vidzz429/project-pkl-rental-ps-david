<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'jenis_sewa',
    'jenis_ps',
    'harga'
])]
class HargaSewa extends Model
{
    // Menggunakan tabel harga_sewas
    protected $table = 'harga_sewas';

    // Mengatur tipe data kolom
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }
}