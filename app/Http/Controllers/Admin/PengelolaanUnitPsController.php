<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitPs;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PengelolaanUnitPsController extends Controller
{
    // Menampilkan daftar unit PS
    public function daftar(): View
    {
        $daftar_ps = UnitPs::orderBy('jenis_ps')
            ->orderBy('kode_ps')
            ->get();

        return view('admin.unit-ps.index', compact('daftar_ps'));
    }

    // Menampilkan formulir tambah PS
    public function formulirTambah(): View
    {
        return view('admin.unit-ps.tambah');
    }

    // Menyimpan unit PS baru

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_ps' => [
                'required',
                Rule::in(['PS3', 'PS4']),
            ],
        ]);

        // Membuat kode PS secara otomatis
        $prefix = $data['jenis_ps'];

        $kodeTerakhir = UnitPs::where('jenis_ps', $prefix)
            ->orderByDesc('id')
            ->value('kode_ps');

        $nomor = $kodeTerakhir
            ? ((int) substr($kodeTerakhir, strlen($prefix) + 1)) + 1
            : 1;

        do {
            $kodePs = $prefix . '-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
            $nomor++;
        } while (UnitPs::where('kode_ps', $kodePs)->exists());

        $data['kode_ps'] = $kodePs;
        $data['status'] = 'tersedia';

        UnitPs::create($data);

        return redirect()->route('admin.unit-ps.index')
            ->with('success', "Unit PS berhasil ditambahkan dengan kode {$kodePs}.");
    }


    // Memperbarui data PS
    public function formulirUbah(UnitPs $unitPs): View
    {
        if ($unitPs->status === 'disewa') {
            abort(403, 'Unit PS sedang disewa dan tidak dapat diubah.');
        }

        return view('admin.unit-ps.ubah', compact('unitPs'));
    }

    // Memperbarui status unit PS
    public function perbarui(Request $request, UnitPs $unitPs): RedirectResponse
    {
        if ($unitPs->status === 'disewa') {
            abort(403, 'Unit PS sedang disewa dan tidak dapat diubah.');
        }

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['tersedia', 'perbaikan']),
            ],
        ]);

        $unitPs->update($data);

        return redirect()->route('admin.unit-ps.index')
            ->with('success', 'Status PS berhasil diperbarui.');
    }
}
