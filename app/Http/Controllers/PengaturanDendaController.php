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
    // Owner dan Admin dapat mengubah.
    // Kasir hanya dapat melihat.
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

    // Menyimpan perubahan pengaturan denda.
    public function perbarui(Request $request): RedirectResponse
    {
        $peran = auth()->user()->peran;

        // Hanya Owner dan Admin yang boleh mengubah.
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
        ], [
            'tarif_per_jam.required' =>
            'Tarif denda per jam wajib diisi.',

            'tarif_per_jam.integer' =>
            'Tarif denda harus berupa angka bulat.',

            'tarif_per_jam.min' =>
            'Tarif denda tidak boleh kurang dari nol.',

            'toleransi_menit.required' =>
            'Toleransi keterlambatan wajib diisi.',

            'toleransi_menit.integer' =>
            'Toleransi harus berupa angka bulat.',

            'toleransi_menit.max' =>
            'Toleransi maksimal 1.440 menit.',
        ]);

        $adaPerubahan = false;

        DB::transaction(function () use ($data, &$adaPerubahan) {
            $pengaturanDenda = PengaturanDenda::whereKey(1)
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa apakah tarif atau toleransi benar-benar berubah.
            $tarifSama = (int) $pengaturanDenda->tarif_per_jam
                === (int) $data['tarif_per_jam'];

            $toleransiSama = (int) $pengaturanDenda->toleransi_menit
                === (int) $data['toleransi_menit'];

            // Jika tidak ada perubahan, jangan simpan dan jangan buat riwayat.
            if ($tarifSama && $toleransiSama) {
                return;
            }

            // Memperbarui pengaturan denda.
            $pengaturanDenda->update([
                'tarif_per_jam' => $data['tarif_per_jam'],
                'toleransi_menit' => $data['toleransi_menit'],
            ]);

            // Mencatat satu riwayat untuk satu kali perubahan.
            RiwayatPengaturanDenda::create([
                'tarif_per_jam' => $data['tarif_per_jam'],
                'toleransi_menit' => $data['toleransi_menit'],
                'diubah_oleh' => auth()->id(),
            ]);

            $adaPerubahan = true;
        });

        // Memberikan pesan sesuai hasil penyimpanan.
        if ($adaPerubahan) {
            $pesan = 'Pengaturan denda berhasil diperbarui.';
        } else {
            $pesan = 'Tidak ada perubahan. Riwayat pengaturan tidak ditambahkan.';
        }

        return redirect()
            ->route($peran . '.pengaturan-denda.index')
            ->with('success', $pesan);
    }
}
