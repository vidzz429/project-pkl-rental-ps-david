<?php

namespace App\Models;

use App\Models\UnitTv;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable([
    'kode_tempat',
    'nama_tempat',
    'unit_ps_id',
    'unit_tv_id'
])]

class Tempat extends Model
{
    protected $table = 'tempats';

    //relasi ke unit_ps
    public function unitPs(): BelongsTo
    {
        return $this->belongsTo(UnitPs::class, 'unit_ps_id');
    }

    //relasi ke unit_tv
    public function unitTv(): BelongsTo
    {
        return $this->belongsTo(UnitTv::class, 'unit_tv_id');
    }
}
