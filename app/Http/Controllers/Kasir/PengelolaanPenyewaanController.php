<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\HargaSewa;
use App\Models\HargaTv;
use App\Models\Penyewaan;
use App\Models\PengaturanDenda;
use App\Models\Tempat;
use App\Models\UnitPs;
use App\Models\UnitTv;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengelolaanPenyewaanController extends Controller
{
    // Menampilkan daftar transaksi penyewaan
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

    // Menampilkan formulir transaksi baru
    public function formulirTambah(): View
    {
        // Mengambil tempat yang PS dan TV-nya tersedia
        $daftar_tempat = Tempat::with(['unitPs', 'unitTv'])
            ->whereHas('unitPs', function ($query) {
                $query->where('status', 'tersedia')
                    ->where('penempatan', 'di_tempat');
            })
            ->whereHas('unitTv', function ($query) {
                $query->where('status', 'tersedia')
                    ->where('penempatan', 'di_tempat');
            })
            ->orderBy('kode_tempat')
            ->get();

        // Mengambil PS yang khusus dibawa pulang
        $daftar_ps = UnitPs::where('status', 'tersedia')
            ->where('penempatan', 'dibawa_pulang')
            ->orderBy('kode_ps')
            ->get();

        // Mengambil TV yang khusus dibawa pulang
        $daftar_tv = UnitTv::where('status', 'tersedia')
            ->where('penempatan', 'dibawa_pulang')
            ->orderBy('kode_tv')
            ->get();

        // Mengambil daftar harga PS
        $daftar_harga = HargaSewa::orderBy('jenis_sewa')
            ->orderBy('jenis_ps')
            ->get();

        // Mengambil daftar harga tambahan TV
        $daftar_harga_tv = HargaTv::orderBy('ukuran_inci')->get();

        return view('kasir.penyewaan.tambah', compact(
            'daftar_tempat',
            'daftar_ps',
            'daftar_tv',
            'daftar_harga',
            'daftar_harga_tv'
        ));
    }

    // Menyimpan transaksi penyewaan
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

            'lama_sewa' => [
                'required',
                'integer',
                'min:1',
                'max:999',
            ],

            'tempat_id' => [
                'required_if:jenis_sewa,di_tempat',
                'nullable',
                'exists:tempats,id',
            ],

            'unit_ps_id' => [
                'required_if:jenis_sewa,dibawa_pulang',
                'nullable',
                'exists:unit_ps,id',
            ],

            'unit_tv_id' => [
                'nullable',
                'exists:unit_tvs,id',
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

            // QRIS wajib dikonfirmasi Kasir.
            'konfirmasi_qris' => [
                'exclude_unless:metode_pembayaran,qris',
                'required',
                'accepted',
            ],
        ], [
            'nama_pelanggan.regex' =>
                'Nama pelanggan hanya boleh berisi huruf dan tanda baca yang sesuai.',

            'no_hp.regex' =>
                'Nomor HP hanya boleh berisi angka dan format nomor telepon.',

            'lama_sewa.max' =>
                'Lama penyewaan maksimal 999 jam atau 999 hari.',

            'uang_dibayar.required_if' =>
                'Masukkan jumlah uang yang diterima.',

            'konfirmasi_qris.required' =>
                'Kasir harus memastikan pembayaran QRIS sudah diterima.',

            'konfirmasi_qris.accepted' =>
                'Pembayaran QRIS harus dikonfirmasi terlebih dahulu.',
        ]);

        DB::transaction(function () use ($data) {
            $tempatId = null;
            $unitPsId = null;
            $unitTvId = null;
            $tv = null;

            // Mengambil pengaturan denda yang sedang berlaku.
            $pengaturanDenda = PengaturanDenda::query()
                ->lockForUpdate()
                ->first();

            if (!$pengaturanDenda) {
                throw ValidationException::withMessages([
                    'pengaturan_denda' => 'Pengaturan denda belum tersedia. Silakan hubungi Owner atau Admin.',
                ]);
            }

            // PENYEWAAN DI TEMPAT
            if ($data['jenis_sewa'] === 'di_tempat') {
                $tempat = Tempat::whereKey($data['tempat_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$tempat->unit_ps_id || !$tempat->unit_tv_id) {
                    throw ValidationException::withMessages([
                        'tempat_id' => 'Tempat belum memiliki PS dan TV.',
                    ]);
                }

                $ps = UnitPs::whereKey($tempat->unit_ps_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $tv = UnitTv::whereKey($tempat->unit_tv_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $ps->status !== 'tersedia'
                    || $ps->penempatan !== 'di_tempat'
                    || $tv->status !== 'tersedia'
                    || $tv->penempatan !== 'di_tempat'
                ) {
                    throw ValidationException::withMessages([
                        'tempat_id' => 'PS, TV, atau tempat sedang tidak tersedia.',
                    ]);
                }

                $tempatId = $tempat->id;
                $unitPsId = $ps->id;
                $unitTvId = $tv->id;
            } else {

                // PENYEWAAN DIBAWA PULANG
                $ps = UnitPs::whereKey($data['unit_ps_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $ps->status !== 'tersedia'
                    || $ps->penempatan !== 'dibawa_pulang'
                    || Tempat::where('unit_ps_id', $ps->id)->exists()
                ) {
                    throw ValidationException::withMessages([
                        'unit_ps_id' => 'PS tersebut tidak tersedia untuk dibawa pulang.',
                    ]);
                }

                $unitPsId = $ps->id;

                // TV bersifat pilihan untuk penyewaan dibawa pulang.
                if (!empty($data['unit_tv_id'])) {
                    $tv = UnitTv::whereKey($data['unit_tv_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        $tv->status !== 'tersedia'
                        || $tv->penempatan !== 'dibawa_pulang'
                        || Tempat::where('unit_tv_id', $tv->id)->exists()
                    ) {
                        throw ValidationException::withMessages([
                            'unit_tv_id' => 'TV tersebut tidak tersedia untuk dibawa pulang.',
                        ]);
                    }

                    $unitTvId = $tv->id;
                }
            }

            // MENCARI HARGA PS
            $harga = HargaSewa::where('jenis_sewa', $data['jenis_sewa'])
                ->where('jenis_ps', $ps->jenis_ps)
                ->first();

            if (!$harga) {
                throw ValidationException::withMessages([
                    'jenis_sewa' => 'Harga PS belum diatur oleh Owner.',
                ]);
            }

            // HARGA TAMBAHAN TV
            $hargaTvSatuan = 0;

            if (
                $data['jenis_sewa'] === 'dibawa_pulang'
                && $tv !== null
            ) {
                $hargaTv = HargaTv::where(
                    'ukuran_inci',
                    $tv->ukuran_inci
                )->first();

                if (!$hargaTv) {
                    throw ValidationException::withMessages([
                        'unit_tv_id' => 'Harga tambahan untuk ukuran TV tersebut belum diatur.',
                    ]);
                }

                $hargaTvSatuan = (float) $hargaTv->harga;
            }

            // MENGHITUNG WAKTU PENYEWAAN
            $lamaSewa = (int) $data['lama_sewa'];
            $mulaiPada = now();

            // Di tempat menggunakan jam, dibawa pulang menggunakan hari.
            $batasKembali = $data['jenis_sewa'] === 'di_tempat'
                ? $mulaiPada->copy()->addHours($lamaSewa)
                : $mulaiPada->copy()->addDays($lamaSewa);

            // MENGHITUNG TOTAL HARGA
            $hargaPsSatuan = (float) $harga->harga;

            $totalHarga = ($hargaPsSatuan + $hargaTvSatuan) * $lamaSewa;

            // MEMERIKSA PEMBAYARAN
            if ($data['metode_pembayaran'] === 'cash') {
                $uangDibayar = (float) $data['uang_dibayar'];

                if ($uangDibayar < $totalHarga) {
                    throw ValidationException::withMessages([
                        'uang_dibayar' => 'Uang yang diterima kurang dari total pembayaran.',
                    ]);
                }

                $uangKembalian = $uangDibayar - $totalHarga;
            } else {
                // QRIS hanya dapat diproses setelah dikonfirmasi Kasir.
                $uangDibayar = $totalHarga;
                $uangKembalian = 0;
            }

            // MEMBUAT KODE SEMENTARA
            $kodeSementara = 'TMP-' . bin2hex(random_bytes(16));

            // MENYIMPAN TRANSAKSI
            $penyewaan = Penyewaan::create([
                'kode_penyewaan' => $kodeSementara,
                'nama_pelanggan' => $data['nama_pelanggan'],
                'no_hp' => $data['no_hp'] ?? null,
                'jenis_sewa' => $data['jenis_sewa'],
                'lama_sewa' => $lamaSewa,

                'tempat_id' => $tempatId,
                'unit_ps_id' => $unitPsId,
                'unit_tv_id' => $unitTvId,

                'harga_sewa_id' => $harga->id,
                'harga_satuan' => $hargaPsSatuan,
                'harga_tv_satuan' => $hargaTvSatuan,
                'total_harga' => $totalHarga,

                'metode_pembayaran' => $data['metode_pembayaran'],
                'uang_dibayar' => $uangDibayar,
                'uang_kembalian' => $uangKembalian,

                'mulai_pada' => $mulaiPada,
                'batas_kembali' => $batasKembali,

                'status_ktp' => $data['jenis_sewa'] === 'dibawa_pulang'
                    ? 'ditahan'
                    : 'tidak_diperlukan',

                // Menyimpan tarif dan toleransi ketika transaksi dibuat.
                'tarif_denda_per_jam' => $pengaturanDenda->tarif_per_jam,
                'toleransi_denda_menit' => $pengaturanDenda->toleransi_menit,

                'kasir_id' => auth()->id(),
            ]);

            // MENGUBAH KODE MENJADI TRX-001, TRX-002, DAN SETERUSNYA
            $penyewaan->update([
                'kode_penyewaan' => 'TRX-' . str_pad(
                    (string) $penyewaan->id,
                    3,
                    '0',
                    STR_PAD_LEFT
                ),
            ]);

            // MENGUBAH STATUS PS
            $ps->update([
                'status' => 'disewa',
            ]);

            // MENGUBAH STATUS TV JIKA ADA
            if ($tv !== null) {
                $tv->update([
                    'status' => 'disewa',
                ]);
            }
        });

        return redirect()
            ->route('kasir.penyewaan.index')
            ->with(
                'success',
                'Transaksi penyewaan berhasil disimpan dan pembayaran tercatat lunas.'
            );
    }

    // Menampilkan formulir pengembalian untuk sewa dibawa pulang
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

    // Memproses pengembalian barang dan menghitung denda
    public function prosesPengembalian(
        Request $request,
        Penyewaan $penyewaan
    ): RedirectResponse {
        $data = $request->validate([
            'denda_kerusakan' => [
                'nullable',
                'integer',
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

            'konfirmasi_qris_denda' => [
                'exclude_unless:pembayaran_denda,sekarang',
                'exclude_unless:metode_pembayaran_denda,qris',
                'required',
                'accepted',
            ],
        ]);

        $dendaKerusakan = (int) ($data['denda_kerusakan'] ?? 0);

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

            // Menghitung selisih waktu keterlambatan.
            $selisihDetik = max(
                0,
                $waktuPengembalian->getTimestamp()
                    - $transaksi->batas_kembali->getTimestamp()
            );

            // Mengambil toleransi dari transaksi saat dibuat.
            $detikToleransi = (int) $transaksi->toleransi_denda_menit * 60;

            // Mengurangi keterlambatan dengan waktu toleransi.
            $detikSetelahToleransi = max(
                0,
                $selisihDetik - $detikToleransi
            );

            // Membulatkan keterlambatan ke atas menjadi jam.
            $jamTerlambat = $detikSetelahToleransi > 0
                ? (int) ceil($detikSetelahToleransi / 3600)
                : 0;

            // Mengambil tarif denda dari transaksi.
            $dendaPerJam = (int) $transaksi->tarif_denda_per_jam;

            // Menghitung denda keterlambatan dalam rupiah bulat.
            $dendaKeterlambatan = $jamTerlambat * $dendaPerJam;

            // Menggabungkan denda keterlambatan dan kerusakan.
            $totalDenda = $dendaKeterlambatan + $dendaKerusakan;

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

            // MENGATUR PEMBAYARAN DENDA DAN STATUS KTP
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
                        // QRIS wajib dipastikan diterima Kasir.
                        if (empty($data['konfirmasi_qris_denda'])) {
                            throw ValidationException::withMessages([
                                'konfirmasi_qris_denda' => 'Pastikan pembayaran QRIS denda sudah diterima.',
                            ]);
                        }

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

            // MEMPERBARUI TRANSAKSI SETELAH PENGEMBALIAN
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

            // MENGEMBALIKAN STATUS PS MENJADI TERSEDIA
            UnitPs::whereKey($transaksi->unit_ps_id)->update([
                'status' => 'tersedia',
            ]);

            // MENGEMBALIKAN STATUS TV JIKA PELANGGAN MEMBAWA TV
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

    // Menampilkan formulir pembayaran denda yang belum lunas
    public function formulirBayarDenda(
        Penyewaan $penyewaan
    ): View|RedirectResponse {
        if (
            $penyewaan->status_penyewaan !== 'selesai'
            || $penyewaan->status_denda !== 'belum_dibayar'
            || (int) $penyewaan->denda <= 0
        ) {
            return redirect()
                ->route('kasir.penyewaan.index')
                ->with('error', 'Tidak ada denda yang perlu dibayar.');
        }

        return view('kasir.penyewaan.bayar-denda', compact('penyewaan'));
    }

    // Melunasi denda pelanggan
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

            'konfirmasi_qris_denda' => [
                'exclude_unless:metode_pembayaran_denda,qris',
                'required',
                'accepted',
            ],
        ]);

        DB::transaction(function () use ($penyewaan, $data) {
            $transaksi = Penyewaan::whereKey($penyewaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $transaksi->status_penyewaan !== 'selesai'
                || $transaksi->status_denda !== 'belum_dibayar'
                || (int) $transaksi->denda <= 0
            ) {
                throw ValidationException::withMessages([
                    'denda' => 'Denda tidak dapat dilunasi.',
                ]);
            }

            $totalDenda = (int) $transaksi->denda;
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

            // MEMPERBARUI STATUS PEMBAYARAN DENDA DAN KTP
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

    // Mengakhiri penyewaan di tempat jika waktunya sudah habis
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

                // Mengembalikan PS menjadi tersedia
                UnitPs::whereKey($penyewaan->unit_ps_id)->update([
                    'status' => 'tersedia',
                ]);

                // Mengembalikan TV di tempat menjadi tersedia
                if ($penyewaan->unit_tv_id !== null) {
                    UnitTv::whereKey($penyewaan->unit_tv_id)->update([
                        'status' => 'tersedia',
                    ]);
                }
            }
        });
    }

    // Memeriksa dan mengakhiri penyewaan di tempat secara otomatis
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