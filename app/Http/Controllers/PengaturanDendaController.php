<?php

namespace App\Http\Controllers;

use App\Models\PengaturanDenda;
use App\Models\RiwayatPengaturanDenda;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengaturanDendaController extends Controller
{
    // Menampilkan pengaturan denda.
    public function daftar(): View
    {
        $pengaturanDenda = PengaturanDenda::findOrFail(1);

        $riwayatPerubahan = RiwayatPengaturanDenda::with('pengubah')
            ->latest()
            ->take(10)
            ->get();

        $bisaMengubah = in_array(
            auth()->user()->peran,
            ['owner', 'admin'],
            true
        );

        return view('pengaturan-denda.index', compact(
            'pengaturanDenda',
            'riwayatPerubahan',
            'bisaMengubah'
        ));
    }

    // Menyimpan pengaturan denda.
    public function perbarui(Request $request): RedirectResponse
    {
        $peran = auth()->user()->peran;

        abort_unless(
            in_array($peran, ['owner', 'admin'], true),
            403
        );

        $data = $request->validate([
            'tarif_per_jam' => [
                'required',
                'integer',
                'min:0',
                'max:10000000',
            ],

            'toleransi_menit' => [
                'required',
                'integer',
                'min:0',
                'max:1440',
            ],

            'denda_kerusakan_ringan' => [
                'required',
                'integer',
                'min:0',
                'max:1000000000',
            ],

            'denda_kerusakan_sedang' => [
                'required',
                'integer',
                'min:0',
                'max:1000000000',
            ],

            'denda_kerusakan_berat' => [
                'required',
                'integer',
                'min:0',
                'max:1000000000',
            ],
        ], [
            'tarif_per_jam.required' =>
                'Tarif denda per jam wajib diisi.',

            'toleransi_menit.required' =>
                'Toleransi keterlambatan wajib diisi.',

            'denda_kerusakan_ringan.required' =>
                'Denda kerusakan ringan wajib diisi.',

            'denda_kerusakan_sedang.required' =>
                'Denda kerusakan sedang wajib diisi.',

            'denda_kerusakan_berat.required' =>
                'Denda kerusakan berat wajib diisi.',

            '*.integer' =>
                'Nominal denda harus berupa angka bulat.',
        ]);

        $adaPerubahan = false;

        DB::transaction(function () use ($data, &$adaPerubahan) {
            $pengaturan = PengaturanDenda::whereKey(1)
                ->lockForUpdate()
                ->firstOrFail();

            $berubah = false;

            foreach ($data as $kolom => $nilai) {
                if ((int) $pengaturan->{$kolom} !== (int) $nilai) {
                    $berubah = true;
                    break;
                }
            }

            if (!$berubah) {
                return;
            }

            $pengaturan->update($data);

            RiwayatPengaturanDenda::create(array_merge(
                $data,
                [
                    'diubah_oleh' => auth()->id(),
                ]
            ));

            $adaPerubahan = true;
        });

        $pesan = $adaPerubahan
            ? 'Pengaturan denda berhasil diperbarui.'
            : 'Tidak ada perubahan pengaturan denda.';

        return redirect()
            ->route($peran . '.pengaturan-denda.index')
            ->with('success', $pesan);
    }
}
