<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\unitTv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;


class PengelolaanUnitTvController extends Controller
{
    public function daftar(): View
    {
        //menampilkan daftar tv
        $daftar_tv = unitTv::orderBy('kode_tv')->get();

        return view('admin.unit-tv.index', compact('daftar_tv'));
    }

    public function formulirTambah(): View
    {
        //menampilkan tambah tv 
        return view('admin.unit-tv.tambah');
    }

    public function simpan(Request $request): RedirectResponse
    {
        $nomor = 1;

        do {
            $kodeTv = 'TV-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
            $nomor++;
        } while (unitTv::where('kode_tv', $kodeTv)->exists());

        unitTv::create([
            'kode_tv' => $kodeTv,
            'status' => 'tersedia',
        ]);

        return redirect()->route('admin.unit-tv.index')
            ->with('success', "TV berhasil ditambahkan dengan kode {$kodeTv}.");
    }

    public function formulirUbah(unitTv $unitTv): View
    {
        //menampilkan ubah status tv 
        if ($unitTv->status === "disewa") {
            abort(403, 'TV sedang di sewa dan tidak dapat diubah.');
        }
        return view('admin.unit-tv.ubah', compact('unitTv'));
    }

    public function perbarui(Request $request, unitTv $unitTv): RedirectResponse
    {
        //memperbarui status tv
        if ($unitTv->status === "disewa") {
            abort(403, 'TV sedang di sewa dan tidak dapat diubah.');
        }

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['tersedia', 'perbaikan']),
            ],
        ]);

        $unitTv->update($data);

        return redirect()->route('admin.unit-tv.index')
            ->with('success', "Status TV berhasil diperbarui.");
    }
}
