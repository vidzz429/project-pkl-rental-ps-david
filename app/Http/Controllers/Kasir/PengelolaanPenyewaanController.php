<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\HargaSewa;
use App\Models\Penyewaan;
use App\Models\Tempat;
use App\Models\UnitPs;
use App\Models\UnitTv;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengelolaanPenyewaanController extends Controller
{
    public function daftar(): View
    {
        $this->selesaikanPenyewaanDiTempatYangHabis();

        $daftar_penyewaan = Penyewaan::with([
            'tempat',
            'unitPs',
            'unitTv',
            'hargaSewa',
            'kasir',
        ])
            ->orderByDesc('id')
            ->get();

        return view('kasir.penyewaan.index', compact('daftar_penyewaan'));
    }

    public function formulirTambah(): View
    {
        $daftar_tempat = Tempat::with(['unitPs', 'unitTv'])
            ->whereHas('unitPs', function ($query) {
                $query->where('status', 'tersedia');
            })
            ->whereHas('unitTv', function ($query) {
                $query->where('status', 'tersedia');
            })
            ->orderBy('kode_tempat')
            ->get();

        $daftar_ps = UnitPs::where('status', 'tersedia')
            ->whereNotIn('id', Tempat::select('unit_ps_id'))
            ->orderBy('kode_ps')
            ->get();

        $daftar_harga = HargaSewa::whereNull('paket_jam')
            ->orderBy('jenis_sewa')
            ->orderBy('jenis_ps')
            ->get();

        return view('kasir.penyewaan.tambah', compact(
            'daftar_tempat',
            'daftar_ps',
            'daftar_harga'
        ));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_pelanggan' => [
                'required',
                'string',
                'max:255',
                "regex:/^[\p{L}\s.'’-]+$/u",
            ],
            'no_hp' => [
                'required_if:jenis_sewa,dibawa_pulang',
                'nullable',
                'string',
                'max:20',
                'regex:/^\+?[0-9\s()-]+$/',
            ],
            'jenis_sewa' => [
                'required',
                'in:di_tempat,dibawa_pulang',
            ],
            'pilihan_bawa_pulang' => [
                'required_if:jenis_sewa,dibawa_pulang',
                'nullable',
                'in:ps_saja,paket_tempat',
            ],
            'lama_sewa' => [
                'required',
                'integer',
                'min:1',
            ],
            'tempat_id' => [
                Rule::requiredIf(function () use ($request) {
                    return $request->jenis_sewa === 'di_tempat'
                        || (
                            $request->jenis_sewa === 'dibawa_pulang'
                            && $request->pilihan_bawa_pulang === 'paket_tempat'
                        );
                }),
                'nullable',
                'exists:tempats,id',
            ],
            'unit_ps_id' => [
                Rule::requiredIf(function () use ($request) {
                    return $request->jenis_sewa === 'dibawa_pulang'
                        && $request->pilihan_bawa_pulang === 'ps_saja';
                }),
                'nullable',
                'exists:unit_ps,id',
            ],
            'metode_pembayaran' => [
                'required',
                'in:cash,qris',
            ],
            'uang_dibayar' => [
                'required_if:metode_pembayaran,cash',
                'nullable',
                'numeric',
                'min:0',
            ],
        ], [
            'nama_pelanggan.regex' => 'Nama pelanggan hanya boleh berisi huruf dan tanda baca yang sesuai.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka dan format nomor telepon.',
        ]);

        DB::transaction(function () use ($data) {
            $tempatId = null;
            $unitPsId = null;
            $unitTvId = null;

            if (
                $data['jenis_sewa'] === 'di_tempat'
                || (
                    $data['jenis_sewa'] === 'dibawa_pulang'
                    && $data['pilihan_bawa_pulang'] === 'paket_tempat'
                )
            ) {
                $tempat = Tempat::whereKey($data['tempat_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $ps = UnitPs::whereKey($tempat->unit_ps_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $tv = UnitTv::whereKey($tempat->unit_tv_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $ps->status !== 'tersedia'
                    || $tv->status !== 'tersedia'
                ) {
                    throw ValidationException::withMessages([
                        'tempat_id' => 'Tempat atau unit sedang tidak tersedia.',
                    ]);
                }

                $tempatId = $tempat->id;
                $unitPsId = $ps->id;
                $unitTvId = $tv->id;
                $jenisPs = $ps->jenis_ps;
                $denganTv = true;
            } else {
                $ps = UnitPs::whereKey($data['unit_ps_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $ps->status !== 'tersedia'
                    || Tempat::where('unit_ps_id', $ps->id)->exists()
                ) {
                    throw ValidationException::withMessages([
                        'unit_ps_id' => 'PS tidak tersedia untuk disewa.',
                    ]);
                }

                $unitPsId = $ps->id;
                $jenisPs = $ps->jenis_ps;
                $denganTv = false;
            }

            $harga = HargaSewa::where('jenis_sewa', $data['jenis_sewa'])
                ->where('jenis_ps', $jenisPs)
                ->where('dengan_tv', $denganTv)
                ->whereNull('paket_jam')
                ->first();

            if (!$harga) {
                throw ValidationException::withMessages([
                    'jenis_sewa' => 'Harga untuk pilihan penyewaan tersebut belum diatur oleh Owner.',
                ]);
            }

            $lamaSewa = (int) $data['lama_sewa'];
            $mulaiPada = now();

            $batasKembali = $data['jenis_sewa'] === 'di_tempat'
                ? $mulaiPada->copy()->addHours($lamaSewa)
                : $mulaiPada->copy()->addDays($lamaSewa);

            $totalHarga = (float) $harga->harga * $lamaSewa;

            if ($data['metode_pembayaran'] === 'cash') {
                $uangDibayar = (float) $data['uang_dibayar'];

                if ($uangDibayar < $totalHarga) {
                    throw ValidationException::withMessages([
                        'uang_dibayar' => 'Uang yang diterima kurang dari total pembayaran.',
                    ]);
                }

                $uangKembalian = $uangDibayar - $totalHarga;
            } else {
                $uangDibayar = $totalHarga;
                $uangKembalian = 0;
            }

            do {
                $kodePenyewaan = 'TRX-' . now()->format('YmdHis')
                    . '-' . random_int(100, 999);
            } while (
                Penyewaan::where('kode_penyewaan', $kodePenyewaan)->exists()
            );

            Penyewaan::create([
                'kode_penyewaan' => $kodePenyewaan,
                'nama_pelanggan' => $data['nama_pelanggan'],
                'no_hp' => $data['no_hp'] ?? null,
                'jenis_sewa' => $data['jenis_sewa'],
                'lama_sewa' => $lamaSewa,
                'tempat_id' => $tempatId,
                'unit_ps_id' => $unitPsId,
                'unit_tv_id' => $unitTvId,
                'harga_sewa_id' => $harga->id,
                'harga_satuan' => $harga->harga,
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'uang_dibayar' => $uangDibayar,
                'uang_kembalian' => $uangKembalian,
                'mulai_pada' => $mulaiPada,
                'batas_kembali' => $batasKembali,
                'status_ktp' => $data['jenis_sewa'] === 'dibawa_pulang'
                    ? 'ditahan'
                    : 'tidak_diperlukan',
                'kasir_id' => auth()->id(),
            ]);

            UnitPs::whereKey($unitPsId)->update([
                'status' => 'disewa',
            ]);

            if ($unitTvId !== null) {
                UnitTv::whereKey($unitTvId)->update([
                    'status' => 'disewa',
                ]);
            }
        });

        return redirect()
            ->route('kasir.penyewaan.index')
            ->with('success', 'Transaksi penyewaan berhasil disimpan dan pembayaran tercatat lunas.');
    }

    public function formulirPengembalian(
        Penyewaan $penyewaan
    ): View|RedirectResponse {
        if ($penyewaan->jenis_sewa !== 'dibawa_pulang') {
            abort(404);
        }

        if ($penyewaan->status_penyewaan === 'selesai') {
            return redirect()
                ->route('kasir.penyewaan.index')
                ->with('error', 'Penyewaan ini sudah dikembalikan.');
        }

        $penyewaan->load(['unitPs', 'unitTv']);

        return view('kasir.penyewaan.pengembalian', compact('penyewaan'));
    }

    public function prosesPengembalian(
        Request $request,
        Penyewaan $penyewaan
    ): RedirectResponse {
        $data = $request->validate([
            'denda_kerusakan' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'keterangan_kerusakan' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'pembayaran_denda' => [
                'required',
                'in:sekarang,nanti',
            ],
            'metode_pembayaran_denda' => [
                'nullable',
                'in:cash,qris',
            ],
            'uang_dibayar_denda' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $dendaKerusakan = (float) ($data['denda_kerusakan'] ?? 0);

        if (
            $dendaKerusakan > 0
            && blank($data['keterangan_kerusakan'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'keterangan_kerusakan' => 'Keterangan kerusakan wajib diisi.',
            ]);
        }

        DB::transaction(function () use (
            $penyewaan,
            $data,
            $dendaKerusakan
        ) {
            $transaksi = Penyewaan::whereKey($penyewaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $transaksi->jenis_sewa !== 'dibawa_pulang'
                || $transaksi->status_penyewaan !== 'berjalan'
            ) {
                throw ValidationException::withMessages([
                    'pengembalian' => 'Penyewaan tidak dapat diproses.',
                ]);
            }

            $waktuPengembalian = now();

            $selisihDetik = max(
                0,
                $waktuPengembalian->getTimestamp()
                    - $transaksi->batas_kembali->getTimestamp()
            );

            $detikSetelahToleransi = max(
                0, $selisihDetik - 1200
            );

            $jamTerlambat = $detikSetelahToleransi > 0 ? (int) ceil($detikSetelahToleransi / 3600) : 0;

            $hargaHarian = (float) $transaksi->harga_satuan;

            $dendaPerJam = $hargaHarian / 24;

            $dendaKeterlambatan = round(
                $jamTerlambat * $dendaPerJam,
                2
            );

            $totalDenda = round(
                $dendaKeterlambatan + $dendaKerusakan,
                2
            );

            $rincianDenda = [];

            if ($jamTerlambat > 0) {
                $rincianDenda[] = "Keterlambatan {$jamTerlambat} jam.";
            }

            if ($dendaKerusakan > 0) {
                $rincianDenda[] = 'Kerusakan: '
                    . $data['keterangan_kerusakan']
                    . ' (Rp'
                    . number_format($dendaKerusakan, 0, ',', '.')
                    . ').';
            }

            $metodeDenda = null;
            $uangDibayarDenda = null;
            $uangKembalianDenda = null;
            $statusDenda = 'tidak_ada';
            $statusKtp = 'dikembalikan';

            if ($totalDenda > 0) {
                if ($data['pembayaran_denda'] === 'sekarang') {
                    $metodeDenda = $data['metode_pembayaran_denda'] ?? null;

                    if (!$metodeDenda) {
                        throw ValidationException::withMessages([
                            'metode_pembayaran_denda' => 'Pilih metode pembayaran denda.',
                        ]);
                    }

                    if ($metodeDenda === 'cash') {
                        if (!isset($data['uang_dibayar_denda'])) {
                            throw ValidationException::withMessages([
                                'uang_dibayar_denda' => 'Masukkan uang yang diterima.',
                            ]);
                        }

                        $uangDibayarDenda = (float) $data['uang_dibayar_denda'];

                        if ($uangDibayarDenda < $totalDenda) {
                            throw ValidationException::withMessages([
                                'uang_dibayar_denda' => 'Uang yang diterima kurang dari total denda.',
                            ]);
                        }

                        $uangKembalianDenda = $uangDibayarDenda - $totalDenda;
                    } else {
                        $uangDibayarDenda = $totalDenda;
                        $uangKembalianDenda = 0;
                    }

                    $statusDenda = 'lunas';
                    $statusKtp = 'dikembalikan';
                } else {
                    $statusDenda = 'belum_dibayar';
                    $statusKtp = 'ditahan';
                }
            }

            $transaksi->update([
                'selesai_pada' => $waktuPengembalian,
                'status_penyewaan' => 'selesai',
                'denda' => $totalDenda,
                'keterangan_denda' => count($rincianDenda) > 0
                    ? implode(' ', $rincianDenda)
                    : null,
                'status_denda' => $statusDenda,
                'status_ktp' => $statusKtp,
                'metode_pembayaran_denda' => $metodeDenda,
                'uang_dibayar_denda' => $uangDibayarDenda,
                'uang_kembalian_denda' => $uangKembalianDenda,
            ]);

            UnitPs::whereKey($transaksi->unit_ps_id)->update([
                'status' => 'tersedia',
            ]);

            if ($transaksi->unit_tv_id !== null) {
                UnitTv::whereKey($transaksi->unit_tv_id)->update([
                    'status' => 'tersedia',
                ]);
            }
        });

        return redirect()
            ->route('kasir.penyewaan.index')
            ->with('success', 'Pengembalian berhasil diproses.');
    }

    public function formulirBayarDenda(
        Penyewaan $penyewaan
    ): View|RedirectResponse {
        if (
            $penyewaan->status_penyewaan !== 'selesai'
            || $penyewaan->status_denda !== 'belum_dibayar'
            || (float) $penyewaan->denda <= 0
        ) {
            return redirect()
                ->route('kasir.penyewaan.index')
                ->with('error', 'Tidak ada denda yang perlu dibayar.');
        }

        return view('kasir.penyewaan.bayar-denda', compact('penyewaan'));
    }

    public function lunasiDenda(
        Request $request,
        Penyewaan $penyewaan
    ): RedirectResponse {
        $data = $request->validate([
            'metode_pembayaran_denda' => [
                'required',
                'in:cash,qris',
            ],
            'uang_dibayar_denda' => [
                'required_if:metode_pembayaran_denda,cash',
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        DB::transaction(function () use ($penyewaan, $data) {
            $transaksi = Penyewaan::whereKey($penyewaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $transaksi->status_penyewaan !== 'selesai'
                || $transaksi->status_denda !== 'belum_dibayar'
                || (float) $transaksi->denda <= 0
            ) {
                throw ValidationException::withMessages([
                    'denda' => 'Denda tidak dapat dilunasi.',
                ]);
            }

            $totalDenda = (float) $transaksi->denda;
            $metodeDenda = $data['metode_pembayaran_denda'];

            if ($metodeDenda === 'cash') {
                $uangDibayarDenda = (float) $data['uang_dibayar_denda'];

                if ($uangDibayarDenda < $totalDenda) {
                    throw ValidationException::withMessages([
                        'uang_dibayar_denda' => 'Uang yang diterima kurang dari total denda.',
                    ]);
                }

                $uangKembalianDenda = $uangDibayarDenda - $totalDenda;
            } else {
                $uangDibayarDenda = $totalDenda;
                $uangKembalianDenda = 0;
            }

            $transaksi->update([
                'status_denda' => 'lunas',
                'status_ktp' => 'dikembalikan',
                'metode_pembayaran_denda' => $metodeDenda,
                'uang_dibayar_denda' => $uangDibayarDenda,
                'uang_kembalian_denda' => $uangKembalianDenda,
            ]);
        });

        return redirect()
            ->route('kasir.penyewaan.index')
            ->with(
                'success',
                'Denda berhasil dilunasi. KTP dapat dikembalikan kepada pelanggan.'
            );
    }

    private function selesaikanPenyewaanDiTempatYangHabis(): void
    {
        DB::transaction(function () {
            $daftar = Penyewaan::where('jenis_sewa', 'di_tempat')
                ->where('status_penyewaan', 'berjalan')
                ->where('batas_kembali', '<=', now())
                ->lockForUpdate()
                ->get();

            foreach ($daftar as $penyewaan) {
                $penyewaan->update([
                    'status_penyewaan' => 'selesai',
                    'selesai_pada' => $penyewaan->batas_kembali,
                ]);

                UnitPs::whereKey($penyewaan->unit_ps_id)->update([
                    'status' => 'tersedia',
                ]);

                if ($penyewaan->unit_tv_id !== null) {
                    UnitTv::whereKey($penyewaan->unit_tv_id)->update([
                        'status' => 'tersedia',
                    ]);
                }
            }
        });
    }

    public function akhiriOtomatis(Penyewaan $penyewaan)
    {
        if ($penyewaan->jenis_sewa === 'dibawa_pulang') {
            return response()->json([
                'status' => 'menunggu_pengembalian',
            ]);
        }

        if ($penyewaan->status_penyewaan === 'selesai') {
            return response()->json([
                'status' => 'selesai',
            ]);
        }

        if ($penyewaan->batas_kembali->isFuture()) {
            return response()->json([
                'status' => 'belum_waktunya',
            ], 409);
        }

        $this->selesaikanPenyewaanDiTempatYangHabis();

        $penyewaan->refresh();

        return response()->json([
            'status' => $penyewaan->status_penyewaan,
        ]);
    }
}