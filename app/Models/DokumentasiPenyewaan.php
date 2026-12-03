<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'penyewaan_id',
    'jenis_dokumentasi',
    'path',
    'nama_asli',
    'mime_type',
    'ukuran_byte',
    'uploaded_by',
])]
class DokumentasiPenyewaan extends Model
{
    protected $table = 'dokumentasi_penyewaans';

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(
            Penyewaan::class,
            'penyewaan_id'
        );
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'uploaded_by'
        );
    }

    protected function casts(): array
    {
        return [
            'ukuran_byte' => 'integer',
        ];
    }
}
