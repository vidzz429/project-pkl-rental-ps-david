<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HargaSewa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PengaturanHargaSewaController extends Controller
{
    // Menampilkan daftar harga sewa
    public function daftar(): View
    {
        $daftar_harga = HargaSewa::orderBy('jenis_sewa')
            ->orderBy('jenis_ps')
            ->orderBy('dengan_tv')
            ->get();

        return view('owner.harga-sewa.index', compact('daftar_harga'));
    }

    // Menampilkan formulir tambah harga
    public function formulirTambah(): View
    {
        return view('owner.harga-sewa.tambah');
    }

    // Menyimpan harga baru
    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_sewa' => [
                'required',
                Rule::in(['di_tempat', 'dibawa_pulang']),
            ],

            'jenis_ps' => [
                'required',
                Rule::in(['PS3', 'PS4']),
            ],

            'dengan_tv' => [
                'nullable',
                'boolean',
            ],

            'harga' => [
                'required',
                'numeric',
                'min:1',
            ],
        ]);

        // Sewa di tempat selalu menggunakan TV
        if ($data['jenis_sewa'] === 'di_tempat') {
            $data['dengan_tv'] = true;
        } else {
            $data['dengan_tv'] = (bool) ($data['dengan_tv'] ?? false);
        }

        // Kolom paket_jam tidak digunakan lagi
        $data['paket_jam'] = null;

        // Memeriksa agar pilihan harga tidak dimasukkan dua kali
        $cekHarga = HargaSewa::where('jenis_sewa', $data['jenis_sewa'])
            ->where('jenis_ps', $data['jenis_ps'])
            ->where('dengan_tv', $data['dengan_tv'])
            ->whereNull('paket_jam');

        if ($cekHarga->exists()) {
            return back()->withInput()->withErrors([
                'jenis_ps' => 'Harga untuk pilihan sewa tersebut sudah tersedia.',
            ]);
        }

        HargaSewa::create($data);

        return redirect()->route('owner.harga-sewa.index')
            ->with('success', 'Harga sewa berhasil ditambahkan.');
    }

    // Menampilkan formulir ubah harga
    public function formulirUbah(HargaSewa $hargaSewa): View
    {
        return view('owner.harga-sewa.ubah', compact('hargaSewa'));
    }

    // Memperbarui harga
    public function perbarui(Request $request, HargaSewa $hargaSewa): RedirectResponse
    {
        $data = $request->validate([
            'harga' => [
                'required',
                'numeric',
                'min:1',
            ],
        ]);

        $hargaSewa->update($data);

        return redirect()->route('owner.harga-sewa.index')
            ->with('success', 'Harga sewa berhasil diperbarui.');
    }
}
