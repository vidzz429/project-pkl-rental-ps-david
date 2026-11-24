<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kode_ps',
    'jenis_ps',
    'penempatan',
    'status',
])]
class UnitPs extends Model
{
    protected $table = 'unit_ps';
}
