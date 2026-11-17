<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable([
    'jenis_sewa',
    'jenis_ps',
    'paket_jam',
    'dengan_tv',
    'harga'
])]
class HargaSewa extends Model
{
    protected $table = 'harga_sewas';

    protected function casts() : array
    {
        return [
            'paket_jam' => 'integer',
            'dengan_tv' => 'boolean'
        ];
    }
}
