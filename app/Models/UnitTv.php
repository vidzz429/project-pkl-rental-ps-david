<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kode_tv', 'status'])]
class UnitTv extends Model
{
    protected $table = 'unit_tvs';
}
