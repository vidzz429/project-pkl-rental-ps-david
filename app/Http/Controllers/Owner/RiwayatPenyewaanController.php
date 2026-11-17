<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use Illuminate\View\View;

class RiwayatPenyewaanController extends Controller
{
    public function daftar(): View
    {
        $daftar_penyewaan = Penyewaan::with([
            'unitPs',
            'unitTv',
            'tempat',
            'kasir',
        ])
            ->orderByDesc('mulai_pada')
            ->paginate(15);

        return view(
            'owner.penyewaan.index',
            compact('daftar_penyewaan')
        );
    }
}