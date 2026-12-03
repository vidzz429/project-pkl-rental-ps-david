<?php

namespace App\Http\Controllers;

use App\Models\Tempat;
use App\Models\UnitPs;
use App\Models\UnitTv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengelolaanTempatController extends Controller
{
    /**
     * Menentukan prefix route berdasarkan peran pengguna.
     */
    private function routeDaftar(): string
    {
        return auth()->user()->peran === 'owner'
            ? 'owner.tempat.index'
            : 'admin.tempat.index';
    }

    /**
     * Menampilkan daftar tempat.
     */
    public function daftar(): View
    {
        $daftar_tempat = Tempat::with(['unitPs', 'unitTv'])
            ->orderBy('kode_tempat')
            ->get();

        return view('tempat.index', compact('daftar_tempat'));
    }

    /**
     * Form tambah tempat.
     */
    public function formulirTambah(): View
    {
        $daftar_ps = UnitPs::where('penempatan', 'di_tempat')
            ->where('status', 'tersedia')
            ->whereNotIn(
                'id',
                Tempat::whereNotNull('unit_ps_id')
                    ->select('unit_ps_id')
            )
            ->orderBy('kode_ps')
            ->get();

        $daftar_tv = UnitTv::where('penempatan', 'di_tempat')
            ->where('status', 'tersedia')
            ->whereNotIn(
                'id',
                Tempat::whereNotNull('unit_tv_id')
                    ->select('unit_tv_id')
            )
            ->orderBy('kode_tv')
            ->get();

        return view('tempat.tambah', compact(
            'daftar_ps',
            'daftar_tv'
        ));
    }

    /**
     * Menyimpan tempat baru.
     */
    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_tempat' => [
                'required',
                'string',
                'max:100',
            ],

            'unit_ps_id' => [
                'required',
                'integer',
                'exists:unit_ps,id',
            ],

            'unit_tv_id' => [
                'required',
                'integer',
                'exists:unit_tvs,id',
            ],
        ]);

        DB::transaction(function () use ($data) {

            $ps = UnitPs::whereKey($data['unit_ps_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $tv = UnitTv::whereKey($data['unit_tv_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $ps->penempatan !== 'di_tempat'
                || $ps->status !== 'tersedia'
                || Tempat::where('unit_ps_id', $ps->id)->exists()
            ) {
                throw ValidationException::withMessages([
                    'unit_ps_id' =>
                        'PS harus berpenempatan Di Tempat, berstatus Tersedia, dan belum dipasangkan ke tempat lain.',
                ]);
            }

            if (
                $tv->penempatan !== 'di_tempat'
                || $tv->status !== 'tersedia'
                || Tempat::where('unit_tv_id', $tv->id)->exists()
            ) {
                throw ValidationException::withMessages([
                    'unit_tv_id' =>
                        'TV harus berpenempatan Di Tempat, berstatus Tersedia, dan belum dipasangkan ke tempat lain.',
                ]);
            }

            // Kode tempat dibuat otomatis.
            $nomor = 1;

            do {
                $kodeTempat = 'TMP-' . str_pad(
                    $nomor,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $nomor++;
            } while (
                Tempat::where('kode_tempat', $kodeTempat)->exists()
            );

            // Tempat baru otomatis aktif.
            Tempat::create([
                'kode_tempat' => $kodeTempat,
                'nama_tempat' => $data['nama_tempat'],
                'unit_ps_id' => $ps->id,
                'unit_tv_id' => $tv->id,
                'status' => 'aktif',
            ]);
        });

        return redirect()
            ->route($this->routeDaftar())
            ->with('success', 'Tempat berhasil ditambahkan.');
    }

    /**
     * Menampilkan form ubah pasangan unit.
     */
    public function formulirUbah(Tempat $tempat): View
    {
        $this->pastikanTidakSedangDigunakan($tempat);

        $daftar_ps = UnitPs::where('penempatan', 'di_tempat')
            ->where(function ($query) use ($tempat) {

                $query->where(function ($subQuery) use ($tempat) {
                    $subQuery->where('status', 'tersedia')
                        ->whereNotIn(
                            'id',
                            Tempat::where('id', '!=', $tempat->id)
                                ->whereNotNull('unit_ps_id')
                                ->select('unit_ps_id')
                        );
                });

                if ($tempat->unit_ps_id !== null) {
                    $query->orWhere('id', $tempat->unit_ps_id);
                }
            })
            ->orderBy('kode_ps')
            ->get();

        $daftar_tv = UnitTv::where('penempatan', 'di_tempat')
            ->where(function ($query) use ($tempat) {

                $query->where(function ($subQuery) use ($tempat) {
                    $subQuery->where('status', 'tersedia')
                        ->whereNotIn(
                            'id',
                            Tempat::where('id', '!=', $tempat->id)
                                ->whereNotNull('unit_tv_id')
                                ->select('unit_tv_id')
                        );
                });

                if ($tempat->unit_tv_id !== null) {
                    $query->orWhere('id', $tempat->unit_tv_id);
                }
            })
            ->orderBy('kode_tv')
            ->get();

        return view('tempat.ubah', compact(
            'tempat',
            'daftar_ps',
            'daftar_tv'
        ));
    }

    /**
     * Memperbarui pasangan PS dan TV.
     * Nama dan kode tempat tidak dapat diubah.
     */
    public function perbarui(
        Request $request,
        Tempat $tempat
    ): RedirectResponse {
        $data = $request->validate([
            'unit_ps_id' => [
                'required',
                'integer',
                'exists:unit_ps,id',
            ],

            'unit_tv_id' => [
                'required',
                'integer',
                'exists:unit_tvs,id',
            ],
        ]);

        DB::transaction(function () use ($data, $tempat) {

            $lokasi = Tempat::whereKey($tempat->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->pastikanTidakSedangDigunakan($lokasi);

            $psLama = $lokasi->unit_ps_id
                ? UnitPs::whereKey($lokasi->unit_ps_id)
                    ->lockForUpdate()
                    ->first()
                : null;

            $tvLama = $lokasi->unit_tv_id
                ? UnitTv::whereKey($lokasi->unit_tv_id)
                    ->lockForUpdate()
                    ->first()
                : null;

            if (
                $psLama?->status === 'disewa'
                || $tvLama?->status === 'disewa'
            ) {
                throw ValidationException::withMessages([
                    'tempat' =>
                        'Tempat sedang digunakan pelanggan dan tidak dapat diubah.',
                ]);
            }

            $ps = UnitPs::whereKey($data['unit_ps_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $tv = UnitTv::whereKey($data['unit_tv_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $psBerubah = (int) $ps->id !==
                (int) ($lokasi->unit_ps_id ?? 0);

            $tvBerubah = (int) $tv->id !==
                (int) ($lokasi->unit_tv_id ?? 0);

            // Validasi PS.
            if ($ps->penempatan !== 'di_tempat') {
                throw ValidationException::withMessages([
                    'unit_ps_id' =>
                        'PS yang dipasangkan ke tempat harus berpenempatan Di Tempat.',
                ]);
            }

            if (
                $psBerubah
                && (
                    $ps->status !== 'tersedia'
                    || Tempat::where('unit_ps_id', $ps->id)
                        ->where('id', '!=', $lokasi->id)
                        ->exists()
                )
            ) {
                throw ValidationException::withMessages([
                    'unit_ps_id' =>
                        'PS pengganti harus tersedia dan belum dipasangkan ke tempat lain.',
                ]);
            }

            // Validasi TV.
            if ($tv->penempatan !== 'di_tempat') {
                throw ValidationException::withMessages([
                    'unit_tv_id' =>
                        'TV yang dipasangkan ke tempat harus berpenempatan Di Tempat.',
                ]);
            }

            if (
                $tvBerubah
                && (
                    $tv->status !== 'tersedia'
                    || Tempat::where('unit_tv_id', $tv->id)
                        ->where('id', '!=', $lokasi->id)
                        ->exists()
                )
            ) {
                throw ValidationException::withMessages([
                    'unit_tv_id' =>
                        'TV pengganti harus tersedia dan belum dipasangkan ke tempat lain.',
                ]);
            }

            // Nama dan kode tempat sengaja tidak diperbarui.
            $lokasi->forceFill([
                'unit_ps_id' => $ps->id,
                'unit_tv_id' => $tv->id,
            ])->save();
        });

        return redirect()
            ->route($this->routeDaftar())
            ->with('success', 'Pasangan unit tempat berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan tempat.
     */
    public function ubahStatus(Tempat $tempat): RedirectResponse
    {
        $hasil = DB::transaction(function () use ($tempat) {

            $lokasi = Tempat::whereKey($tempat->id)
                ->lockForUpdate()
                ->firstOrFail();

            // ---------------------------------------------
            // NONAKTIFKAN TEMPAT
            // ---------------------------------------------

            if ($lokasi->status === 'aktif') {

                $ps = $lokasi->unit_ps_id
                    ? UnitPs::whereKey($lokasi->unit_ps_id)
                        ->lockForUpdate()
                        ->first()
                    : null;

                $tv = $lokasi->unit_tv_id
                    ? UnitTv::whereKey($lokasi->unit_tv_id)
                        ->lockForUpdate()
                        ->first()
                    : null;

                if (
                    $ps?->status === 'disewa'
                    || $tv?->status === 'disewa'
                ) {
                    return [
                        'jenis' => 'error',
                        'pesan' =>
                            'Tempat sedang digunakan pelanggan. Tunggu sampai penyewaan selesai sebelum menonaktifkannya.',
                    ];
                }

                // Lepaskan PS dan TV dari tempat.
                // Unit fisik dan riwayatnya tidak dihapus.
                $lokasi->forceFill([
                    'status' => 'nonaktif',
                    'unit_ps_id' => null,
                    'unit_tv_id' => null,
                ])->save();

                return [
                    'jenis' => 'success',
                    'pesan' =>
                        'Tempat berhasil dinonaktifkan. PS dan TV telah dilepaskan dan dapat dipasangkan ke tempat lain.',
                ];
            }

            // ---------------------------------------------
            // AKTIFKAN KEMBALI TEMPAT
            // ---------------------------------------------

            if (
                !$lokasi->unit_ps_id
                || !$lokasi->unit_tv_id
            ) {
                return [
                    'jenis' => 'error',
                    'pesan' =>
                        'Tempat belum memiliki pasangan PS dan TV. Gunakan menu Ubah Tempat untuk memasangkan unit terlebih dahulu.',
                ];
            }

            $ps = UnitPs::whereKey($lokasi->unit_ps_id)
                ->lockForUpdate()
                ->first();

            $tv = UnitTv::whereKey($lokasi->unit_tv_id)
                ->lockForUpdate()
                ->first();

            if (!$ps || !$tv) {
                return [
                    'jenis' => 'error',
                    'pesan' =>
                        'PS atau TV tidak ditemukan. Atur ulang pasangan unit terlebih dahulu.',
                ];
            }

            // Pastikan PS tersedia.
            if (
                $ps->penempatan !== 'di_tempat'
                || $ps->status !== 'tersedia'
                || Tempat::where('unit_ps_id', $ps->id)
                    ->where('id', '!=', $lokasi->id)
                    ->exists()
            ) {
                return [
                    'jenis' => 'error',
                    'pesan' =>
                        'PS belum tersedia atau sudah dipasangkan ke tempat lain.',
                ];
            }

            // Pastikan TV tersedia.
            if (
                $tv->penempatan !== 'di_tempat'
                || $tv->status !== 'tersedia'
                || Tempat::where('unit_tv_id', $tv->id)
                    ->where('id', '!=', $lokasi->id)
                    ->exists()
            ) {
                return [
                    'jenis' => 'error',
                    'pesan' =>
                        'TV belum tersedia atau sudah dipasangkan ke tempat lain.',
                ];
            }

            $lokasi->forceFill([
                'status' => 'aktif',
            ])->save();

            return [
                'jenis' => 'success',
                'pesan' => 'Tempat berhasil diaktifkan kembali.',
            ];
        });

        return redirect()
            ->route($this->routeDaftar())
            ->with($hasil['jenis'], $hasil['pesan']);
    }

    /**
     * Memeriksa apakah tempat sedang digunakan pelanggan.
     */
    private function pastikanTidakSedangDigunakan(
        Tempat $tempat
    ): void {
        $tempat->loadMissing(['unitPs', 'unitTv']);

        if (
            $tempat->unitPs?->status === 'disewa'
            || $tempat->unitTv?->status === 'disewa'
        ) {
            throw ValidationException::withMessages([
                'tempat' =>
                    'Tempat sedang digunakan dan tidak dapat diubah.',
            ]);
        }
    }
}
