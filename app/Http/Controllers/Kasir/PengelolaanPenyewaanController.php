<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\HargaSewa;
use App\Models\HargaTv;
use App\Models\Penyewaan;
use App\Models\PengaturanDenda;
use App\Models\PerpanjanganPenyewaan;
use App\Models\Tempat;
use App\Models\UnitPs;
use App\Models\UnitTv;
use App\Models\DokumentasiPenyewaan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengelolaanPenyewaanController extends Controller
{
    // =========================================================
    // DAFTAR PENYEWAAN DAN FILTER
    // =========================================================

    public function daftar(Request $request): View
    {
        $this->selesaikanPenyewaanDiTempatYangHabis();

        $data = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],

            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],

            'jenis_sewa' => [
                'nullable',
                'in:di_tempat,dibawa_pulang',
            ],

            'status_penyewaan' => [
                'nullable',
                'in:berjalan,selesai',
            ],
        ]);

        $query = Penyewaan::with([
            'tempat',
            'unitPs',
            'unitTv',
            'hargaSewa',
            'kasir',
            'dendaDibayarOleh',
            'pengembalianDicatatOleh',
            'dokumentasi.pengunggah',
        ]);

        if (!empty($data['tanggal_mulai'])) {
            $query->whereDate(
                'created_at',
                '>=',
                $data['tanggal_mulai']
            );
        }

        if (!empty($data['tanggal_akhir'])) {
            $query->whereDate(
                'created_at',
                '<=',
                $data['tanggal_akhir']
            );
        }

        if (!empty($data['jenis_sewa'])) {
            $query->where(
                'jenis_sewa',
                $data['jenis_sewa']
            );
        }

        if (!empty($data['status_penyewaan'])) {
            $query->where(
                'status_penyewaan',
                $data['status_penyewaan']
            );
        }

        $daftar_penyewaan = $query
            ->orderByDesc('id')
            ->get();

        return view(
            'kasir.penyewaan.index',
            compact('daftar_penyewaan')
        );
    }


    // =========================================================
    // FORM TAMBAH PENYEWAAN
    // =========================================================

    public function formulirTambah(): View
    {
        $daftar_tempat = Tempat::with([
            'unitPs',
            'unitTv',
        ])
            ->where('status', 'aktif')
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

        $daftar_ps = UnitPs::where('status', 'tersedia')
            ->where('penempatan', 'dibawa_pulang')
            ->orderBy('kode_ps')
            ->get();

        $daftar_tv = UnitTv::where('status', 'tersedia')
            ->where('penempatan', 'dibawa_pulang')
            ->orderBy('kode_tv')
            ->get();

        $daftar_harga = HargaSewa::orderBy('jenis_sewa')
            ->orderBy('jenis_ps')
            ->get();

        $daftar_harga_tv = HargaTv::orderBy('ukuran_inci')
            ->get();

        return view(
            'kasir.penyewaan.tambah',
            compact(
                'daftar_tempat',
                'daftar_ps',
                'daftar_tv',
                'daftar_harga',
                'daftar_harga_tv'
            )
        );
    }


    // =========================================================
    // SIMPAN PENYEWAAN DAN FOTO KONDISI AWAL
    // =========================================================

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

            'konfirmasi_qris' => [
                'exclude_unless:metode_pembayaran,qris',
                'required',
                'accepted',
            ],

            'ktp' => [
                'required_if:jenis_sewa,dibawa_pulang',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'foto_sebelum' => [
                'required_if:jenis_sewa,dibawa_pulang',
                'array',
                'min:1',
                'max:10',
            ],

            'foto_sebelum.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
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

            'ktp.required_if' =>
                'Foto KTP pelanggan wajib diunggah.',

            'ktp.image' =>
                'File KTP harus berupa gambar.',

            'ktp.mimes' =>
                'Format foto KTP harus JPG, JPEG, PNG, atau WEBP.',

            'ktp.max' =>
                'Ukuran foto KTP maksimal 5 MB.',

            'foto_sebelum.required_if' =>
                'Foto kondisi PS sebelum diserahkan wajib diunggah.',

            'foto_sebelum.min' =>
                'Unggah minimal satu foto kondisi PS.',

            'foto_sebelum.max' =>
                'Maksimal 10 foto kondisi PS.',

            'foto_sebelum.*.image' =>
                'Semua foto kondisi PS harus berupa gambar.',

            'foto_sebelum.*.mimes' =>
                'Format foto kondisi PS harus JPG, JPEG, PNG, atau WEBP.',

            'foto_sebelum.*.max' =>
                'Ukuran setiap foto kondisi PS maksimal 5 MB.',
        ]);

        $fileTersimpan = [];

        try {
            DB::transaction(function () use (
                $data,
                $request,
                &$fileTersimpan
            ) {
                $tempatId = null;
                $unitPsId = null;
                $unitTvId = null;
                $tv = null;

                $pengaturanDenda = PengaturanDenda::query()
                    ->lockForUpdate()
                    ->first();

                if (!$pengaturanDenda) {
                    throw ValidationException::withMessages([
                        'pengaturan_denda' =>
                            'Pengaturan denda belum tersedia. Hubungi Owner atau Admin.',
                    ]);
                }

                // PENYEWAAN DI TEMPAT

                if ($data['jenis_sewa'] === 'di_tempat') {
                    $tempat = Tempat::whereKey($data['tempat_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($tempat->status !== 'aktif') {
                        throw ValidationException::withMessages([
                            'tempat_id' =>
                                'Tempat ini sudah nonaktif dan tidak dapat digunakan untuk penyewaan baru.',
                        ]);
                    }

                    if (
                        !$tempat->unit_ps_id
                        || !$tempat->unit_tv_id
                    ) {
                        throw ValidationException::withMessages([
                            'tempat_id' =>
                                'Tempat belum memiliki PS dan TV.',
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
                            'tempat_id' =>
                                'PS, TV, atau tempat sedang tidak tersedia.',
                        ]);
                    }

                    $tempatId = $tempat->id;
                    $unitPsId = $ps->id;
                    $unitTvId = $tv->id;
                }

                // PENYEWAAN DIBAWA PULANG

                else {
                    $ps = UnitPs::whereKey($data['unit_ps_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        $ps->status !== 'tersedia'
                        || $ps->penempatan !== 'dibawa_pulang'
                        || Tempat::where('unit_ps_id', $ps->id)->exists()
                    ) {
                        throw ValidationException::withMessages([
                            'unit_ps_id' =>
                                'PS tersebut tidak tersedia untuk dibawa pulang.',
                        ]);
                    }

                    $unitPsId = $ps->id;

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
                                'unit_tv_id' =>
                                    'TV tersebut tidak tersedia untuk dibawa pulang.',
                            ]);
                        }

                        $unitTvId = $tv->id;
                    }
                }

                // MENCARI HARGA PS

                $harga = HargaSewa::where(
                    'jenis_sewa',
                    $data['jenis_sewa']
                )
                    ->where('jenis_ps', $ps->jenis_ps)
                    ->first();

                if (!$harga) {
                    throw ValidationException::withMessages([
                        'jenis_sewa' =>
                            'Harga PS belum diatur oleh Owner.',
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
                            'unit_tv_id' =>
                                'Harga tambahan untuk ukuran TV tersebut belum diatur.',
                        ]);
                    }

                    $hargaTvSatuan = (float) $hargaTv->harga;
                }

                // MENGHITUNG WAKTU SEWA

                $lamaSewa = (int) $data['lama_sewa'];

                $mulaiPada = now();

                $batasKembali = $data['jenis_sewa'] === 'di_tempat'
                    ? $mulaiPada->copy()->addHours($lamaSewa)
                    : $mulaiPada->copy()->addDays($lamaSewa);

                // MENGHITUNG TOTAL HARGA

                $hargaPsSatuan = (float) $harga->harga;

                $totalHarga = (
                    $hargaPsSatuan + $hargaTvSatuan
                ) * $lamaSewa;

                // MEMERIKSA PEMBAYARAN

                if ($data['metode_pembayaran'] === 'cash') {
                    $uangDibayar = (float) $data['uang_dibayar'];

                    if ($uangDibayar < $totalHarga) {
                        throw ValidationException::withMessages([
                            'uang_dibayar' =>
                                'Uang yang diterima kurang dari total pembayaran.',
                        ]);
                    }

                    $uangKembalian = $uangDibayar - $totalHarga;
                } else {
                    $uangDibayar = $totalHarga;
                    $uangKembalian = 0;
                }

                // MENYIMPAN TRANSAKSI

                $penyewaan = Penyewaan::create([
                    'kode_penyewaan' =>
                        'TMP-' . bin2hex(random_bytes(16)),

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

                    'tarif_denda_per_jam' =>
                        $pengaturanDenda->tarif_per_jam,

                    'toleransi_denda_menit' =>
                        $pengaturanDenda->toleransi_menit,

                    'kasir_id' => auth()->id(),
                ]);

                // MEMBUAT KODE TRANSAKSI

                $penyewaan->update([
                    'kode_penyewaan' => 'TRX-' . str_pad(
                        (string) $penyewaan->id,
                        3,
                        '0',
                        STR_PAD_LEFT
                    ),
                ]);

                // MENGUBAH STATUS UNIT

                $ps->update([
                    'status' => 'disewa',
                ]);

                if ($tv !== null) {
                    $tv->update([
                        'status' => 'disewa',
                    ]);
                }

                // MENYIMPAN FOTO KTP DAN FOTO KONDISI AWAL

                if ($data['jenis_sewa'] === 'dibawa_pulang') {
                    $simpanDokumentasi = function (
                        $file,
                        string $jenis
                    ) use (
                        $penyewaan,
                        &$fileTersimpan
                    ): void {
                        $path = $file->store(
                            'penyewaan/' . $penyewaan->id . '/' . $jenis,
                            'local'
                        );

                        if (!$path) {
                            throw new \RuntimeException(
                                'Dokumentasi gagal disimpan.'
                            );
                        }

                        $fileTersimpan[] = $path;

                        $penyewaan->dokumentasi()->create([
                            'jenis_dokumentasi' => $jenis,
                            'path' => $path,
                            'nama_asli' => $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType()
                                ?: 'application/octet-stream',
                            'ukuran_byte' => $file->getSize(),
                            'uploaded_by' => auth()->id(),
                        ]);
                    };

                    $simpanDokumentasi(
                        $request->file('ktp'),
                        'ktp'
                    );

                    foreach (
                        $request->file('foto_sebelum', [])
                        as $foto
                    ) {
                        $simpanDokumentasi(
                            $foto,
                            'foto_sebelum'
                        );
                    }
                }
            });
        } catch (\Throwable $error) {
            if (!empty($fileTersimpan)) {
                Storage::disk('local')->delete($fileTersimpan);
            }

            throw $error;
        }

        return redirect()
            ->route('kasir.penyewaan.index')
            ->with(
                'success',
                'Transaksi berhasil disimpan beserta foto KTP dan kondisi PS.'
            );
    }


    // =========================================================
    // FORM PENGEMBALIAN
    // =========================================================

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

        $penyewaan->load([
            'unitPs',
            'unitTv',
            'kasir',
        ]);

        $pengaturanDenda = PengaturanDenda::query()
            ->firstOrFail();

        return view(
            'kasir.penyewaan.pengembalian',
            compact(
                'penyewaan',
                'pengaturanDenda'
            )
        );
    }


    // =========================================================
    // PROSES PENGEMBALIAN
    // =========================================================

    public function prosesPengembalian(
        Request $request,
        Penyewaan $penyewaan
    ): RedirectResponse {
        $data = $request->validate([
            'waktu_pengembalian_sebenarnya' => [
                'required',
                'date',
                'before_or_equal:now',
            ],

            'alasan_perbedaan_waktu' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'keterangan_kerusakan' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'tingkat_kerusakan' => [
                'nullable',
                'in:ringan,sedang,berat',
            ],

            'denda_kerusakan' => [
                'nullable',
                'integer',
                'min:0',
                'max:1000000000',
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
        ], [
            'waktu_pengembalian_sebenarnya.required' =>
                'Waktu pengembalian wajib diisi.',

            'waktu_pengembalian_sebenarnya.before_or_equal' =>
                'Waktu pengembalian tidak boleh melebihi waktu sekarang.',

            'keterangan_kerusakan.max' =>
                'Keterangan kerusakan maksimal 1.000 karakter.',

            'tingkat_kerusakan.in' =>
                'Pilih kategori kerusakan yang tersedia.',

            'denda_kerusakan.integer' =>
                'Nominal denda kerusakan harus berupa angka bulat.',

            'denda_kerusakan.min' =>
                'Nominal denda kerusakan tidak boleh kurang dari nol.',

            'denda_kerusakan.max' =>
                'Nominal denda kerusakan terlalu besar.',
        ]);

        $keteranganKerusakan = trim(
            $data['keterangan_kerusakan'] ?? ''
        );

        $tingkatKerusakan = $data['tingkat_kerusakan'] ?? null;

        $adaNominalKerusakan =
            isset($data['denda_kerusakan'])
            && $data['denda_kerusakan'] !== null;

        $adaKeteranganKerusakan = $keteranganKerusakan !== '';
        $adaKategoriKerusakan = !empty($tingkatKerusakan);

        $adaKerusakan =
            $adaNominalKerusakan
            || $adaKeteranganKerusakan
            || $adaKategoriKerusakan;

        if ($adaKerusakan) {
            if (!$adaKeteranganKerusakan) {
                throw ValidationException::withMessages([
                    'keterangan_kerusakan' =>
                        'Tuliskan rincian kerusakan terlebih dahulu.',
                ]);
            }

            if (!$adaKategoriKerusakan) {
                throw ValidationException::withMessages([
                    'tingkat_kerusakan' =>
                        'Pilih kategori kerusakan terlebih dahulu.',
                ]);
            }

            if (!$adaNominalKerusakan) {
                throw ValidationException::withMessages([
                    'denda_kerusakan' =>
                        'Masukkan nominal denda kerusakan.',
                ]);
            }
        }

        $dendaKerusakan = $adaKerusakan
            ? (int) $data['denda_kerusakan']
            : 0;

        $keteranganKerusakan = $adaKerusakan
            ? $keteranganKerusakan
            : null;

        $tingkatKerusakan = $adaKerusakan
            ? $tingkatKerusakan
            : null;

        $waktuAktual = Carbon::parse(
            $data['waktu_pengembalian_sebenarnya']
        );

        $waktuDicatat = now();

        if ($waktuAktual->lt($penyewaan->mulai_pada)) {
            throw ValidationException::withMessages([
                'waktu_pengembalian_sebenarnya' =>
                    'Waktu pengembalian tidak boleh sebelum waktu mulai penyewaan.',
            ]);
        }

        DB::transaction(function () use (
            $penyewaan,
            $data,
            $adaKerusakan,
            $dendaKerusakan,
            $tingkatKerusakan,
            $keteranganKerusakan,
            $waktuAktual,
            $waktuDicatat
        ) {
            $transaksi = Penyewaan::whereKey($penyewaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $transaksi->jenis_sewa !== 'dibawa_pulang'
                || $transaksi->status_penyewaan !== 'berjalan'
            ) {
                throw ValidationException::withMessages([
                    'pengembalian' =>
                        'Penyewaan tidak dapat diproses.',
                ]);
            }

            // MENGHITUNG KETERLAMBATAN

            $selisihDetik = max(
                0,
                $waktuAktual->getTimestamp()
                    - $transaksi->batas_kembali->getTimestamp()
            );

            $detikToleransi =
                (int) $transaksi->toleransi_denda_menit * 60;

            $detikSetelahToleransi = max(
                0,
                $selisihDetik - $detikToleransi
            );

            $jamTerlambat = $detikSetelahToleransi > 0
                ? (int) ceil($detikSetelahToleransi / 3600)
                : 0;

            $dendaKeterlambatan = $jamTerlambat
                * (int) $transaksi->tarif_denda_per_jam;

            $totalDenda = $dendaKeterlambatan + $dendaKerusakan;

            $rincianDenda = [];

            if ($jamTerlambat > 0) {
                $rincianDenda[] =
                    "Keterlambatan {$jamTerlambat} jam.";
            }

            if ($adaKerusakan) {
                $rincianDenda[] =
                    'Kerusakan kategori '
                    . $tingkatKerusakan
                    . ': '
                    . $keteranganKerusakan
                    . ' (Rp'
                    . number_format($dendaKerusakan, 0, ',', '.')
                    . ').';
            }

            $metodeDenda = null;
            $uangDibayarDenda = null;
            $uangKembalianDenda = null;

            $statusDenda = 'tidak_ada';
            $statusKtp = 'dikembalikan';

            // PEMBAYARAN DENDA

            if ($totalDenda > 0) {
                if ($data['pembayaran_denda'] === 'sekarang') {
                    $metodeDenda =
                        $data['metode_pembayaran_denda'] ?? null;

                    if (!$metodeDenda) {
                        throw ValidationException::withMessages([
                            'metode_pembayaran_denda' =>
                                'Pilih metode pembayaran denda.',
                        ]);
                    }

                    if ($metodeDenda === 'cash') {
                        if (!isset($data['uang_dibayar_denda'])) {
                            throw ValidationException::withMessages([
                                'uang_dibayar_denda' =>
                                    'Masukkan uang yang diterima.',
                            ]);
                        }

                        $uangDibayarDenda =
                            (float) $data['uang_dibayar_denda'];

                        if ($uangDibayarDenda < $totalDenda) {
                            throw ValidationException::withMessages([
                                'uang_dibayar_denda' =>
                                    'Uang yang diterima kurang dari total denda.',
                            ]);
                        }

                        $uangKembalianDenda =
                            $uangDibayarDenda - $totalDenda;
                    } else {
                        if (empty($data['konfirmasi_qris_denda'])) {
                            throw ValidationException::withMessages([
                                'konfirmasi_qris_denda' =>
                                    'Pastikan pembayaran QRIS sudah diterima.',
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

            // SIMPAN DATA PENGEMBALIAN

            $transaksi->update([
                'selesai_pada' => $waktuAktual,
                'status_penyewaan' => 'selesai',

                'waktu_pengembalian_sebenarnya' => $waktuAktual,
                'waktu_dicatat_kembali' => $waktuDicatat,

                'alasan_perbedaan_waktu' =>
                    $data['alasan_perbedaan_waktu'] ?? null,

                'pengembalian_dicatat_oleh' => auth()->id(),

                'denda' => $totalDenda,

                'denda_kerusakan' => $dendaKerusakan,
                'tingkat_kerusakan' => $tingkatKerusakan,
                'keterangan_kerusakan' => $keteranganKerusakan,

                'barang_bermasalah' => null,

                'keterangan_denda' => count($rincianDenda) > 0
                    ? implode(' ', $rincianDenda)
                    : null,

                'status_denda' => $statusDenda,

                'denda_dibayar_pada' => $statusDenda === 'lunas'
                    ? now()
                    : null,

                'denda_dibayar_oleh' => $statusDenda === 'lunas'
                    ? auth()->id()
                    : null,

                'status_ktp' => $statusKtp,

                'metode_pembayaran_denda' => $metodeDenda,
                'uang_dibayar_denda' => $uangDibayarDenda,
                'uang_kembalian_denda' => $uangKembalianDenda,
            ]);

            // STATUS UNIT

            if ($adaKerusakan) {
                UnitPs::whereKey($transaksi->unit_ps_id)
                    ->update([
                        'status' => 'perbaikan',
                    ]);

                if ($transaksi->unit_tv_id !== null) {
                    UnitTv::whereKey($transaksi->unit_tv_id)
                        ->update([
                            'status' => 'perbaikan',
                        ]);
                }
            } else {
                UnitPs::whereKey($transaksi->unit_ps_id)
                    ->update([
                        'status' => 'tersedia',
                    ]);

                if ($transaksi->unit_tv_id !== null) {
                    UnitTv::whereKey($transaksi->unit_tv_id)
                        ->update([
                            'status' => 'tersedia',
                        ]);
                }
            }
        });

        // SETELAH PENGEMBALIAN, LANJUT KE FORM FOTO KONDISI SESUDAH

        return redirect()
            ->route('kasir.penyewaan.dokumentasi', $penyewaan->id)
            ->with(
                'success',
                'Pengembalian berhasil diproses. Lengkapi foto kondisi PS setelah dikembalikan.'
            );
    }


    // =========================================================
    // FORM DOKUMENTASI PENYEWAAN
    // =========================================================

    public function formulirDokumentasi(
        Penyewaan $penyewaan
    ): View {
        if ($penyewaan->jenis_sewa !== 'dibawa_pulang') {
            abort(404);
        }

        $tahap = $penyewaan->status_penyewaan === 'berjalan'
            ? 'sebelum'
            : 'sesudah';

        $daftarDokumentasi = $penyewaan->dokumentasi()
            ->with('pengunggah')
            ->orderBy('created_at')
            ->get();

        return view(
            'kasir.penyewaan.dokumentasi',
            compact(
                'penyewaan',
                'tahap',
                'daftarDokumentasi'
            )
        );
    }


    // =========================================================
    // SIMPAN FOTO DOKUMENTASI
    // =========================================================

    public function simpanDokumentasi(
        Request $request,
        Penyewaan $penyewaan
    ): RedirectResponse {
        if ($penyewaan->jenis_sewa !== 'dibawa_pulang') {
            abort(404);
        }

        $tahap = $request->input('tahap');

        if (!in_array($tahap, ['sebelum', 'sesudah'], true)) {
            throw ValidationException::withMessages([
                'tahap' => 'Tahap dokumentasi tidak valid.',
            ]);
        }

        if (
            $tahap === 'sebelum'
            && $penyewaan->status_penyewaan !== 'berjalan'
        ) {
            throw ValidationException::withMessages([
                'tahap' =>
                    'Dokumentasi sebelum hanya dapat ditambahkan saat penyewaan berjalan.',
            ]);
        }

        if (
            $tahap === 'sesudah'
            && $penyewaan->status_penyewaan !== 'selesai'
        ) {
            throw ValidationException::withMessages([
                'tahap' =>
                    'Dokumentasi sesudah hanya dapat ditambahkan setelah pengembalian diproses.',
            ]);
        }

        $sudahAdaKtp = $penyewaan->dokumentasi()
            ->where('jenis_dokumentasi', 'ktp')
            ->exists();

        $sudahAdaFotoSebelum = $penyewaan->dokumentasi()
            ->where('jenis_dokumentasi', 'foto_sebelum')
            ->exists();

        $sudahAdaFotoSesudah = $penyewaan->dokumentasi()
            ->where('jenis_dokumentasi', 'foto_sesudah')
            ->exists();

        $aturan = [
            'tahap' => [
                'required',
                'in:sebelum,sesudah',
            ],
        ];

        if ($tahap === 'sebelum') {
            $aturan['ktp'] = [
                $sudahAdaKtp ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ];

            $aturan['foto_sebelum'] = [
                $sudahAdaFotoSebelum ? 'nullable' : 'required',
                'array',
                'min:1',
                'max:10',
            ];

            $aturan['foto_sebelum.*'] = [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ];
        } else {
            $aturan['foto_sesudah'] = [
                $sudahAdaFotoSesudah ? 'nullable' : 'required',
                'array',
                'min:1',
                'max:10',
            ];

            $aturan['foto_sesudah.*'] = [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ];
        }

        $request->validate($aturan, [
            'ktp.required' =>
                'Foto KTP wajib diunggah untuk penyewaan dibawa pulang.',

            'ktp.image' =>
                'File KTP harus berupa gambar.',

            'ktp.mimes' =>
                'Foto KTP harus JPG, JPEG, PNG, atau WEBP.',

            'ktp.max' =>
                'Ukuran foto KTP maksimal 5 MB.',

            'foto_sebelum.required' =>
                'Minimal satu foto kondisi PS sebelum dibawa pulang wajib diunggah.',

            'foto_sebelum.min' =>
                'Unggah minimal satu foto kondisi sebelum.',

            'foto_sebelum.max' =>
                'Maksimal 10 foto sekali unggah.',

            'foto_sebelum.*.image' =>
                'Semua dokumentasi sebelum harus berupa gambar.',

            'foto_sebelum.*.mimes' =>
                'Foto harus JPG, JPEG, PNG, atau WEBP.',

            'foto_sebelum.*.max' =>
                'Ukuran setiap foto maksimal 5 MB.',

            'foto_sesudah.required' =>
                'Minimal satu foto kondisi PS setelah dikembalikan wajib diunggah.',

            'foto_sesudah.min' =>
                'Unggah minimal satu foto kondisi sesudah.',

            'foto_sesudah.max' =>
                'Maksimal 10 foto sekali unggah.',

            'foto_sesudah.*.image' =>
                'Semua dokumentasi sesudah harus berupa gambar.',

            'foto_sesudah.*.mimes' =>
                'Foto harus JPG, JPEG, PNG, atau WEBP.',

            'foto_sesudah.*.max' =>
                'Ukuran setiap foto maksimal 5 MB.',
        ]);

        $fileTersimpan = [];

        try {
            DB::transaction(function () use (
                $request,
                $penyewaan,
                $tahap,
                &$fileTersimpan
            ) {
                $simpanFile = function (
                    $file,
                    string $jenis
                ) use (
                    $penyewaan,
                    &$fileTersimpan
                ): void {
                    $path = $file->store(
                        'penyewaan/' . $penyewaan->id . '/' . $jenis,
                        'local'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'File dokumentasi gagal disimpan.'
                        );
                    }

                    $fileTersimpan[] = $path;

                    $penyewaan->dokumentasi()->create([
                        'jenis_dokumentasi' => $jenis,
                        'path' => $path,
                        'nama_asli' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType()
                            ?: 'application/octet-stream',
                        'ukuran_byte' => $file->getSize(),
                        'uploaded_by' => auth()->id(),
                    ]);
                };

                if ($tahap === 'sebelum') {
                    if ($request->hasFile('ktp')) {
                        $sudahAdaKtp = $penyewaan->dokumentasi()
                            ->where('jenis_dokumentasi', 'ktp')
                            ->exists();

                        if (!$sudahAdaKtp) {
                            $simpanFile(
                                $request->file('ktp'),
                                'ktp'
                            );
                        }
                    }

                    foreach (
                        $request->file('foto_sebelum', [])
                        as $foto
                    ) {
                        $simpanFile(
                            $foto,
                            'foto_sebelum'
                        );
                    }
                } else {
                    foreach (
                        $request->file('foto_sesudah', [])
                        as $foto
                    ) {
                        $simpanFile(
                            $foto,
                            'foto_sesudah'
                        );
                    }
                }
            });
        } catch (\Throwable $exception) {
            if (count($fileTersimpan) > 0) {
                Storage::disk('local')->delete($fileTersimpan);
            }

            throw $exception;
        }

        return redirect()
            ->route('kasir.penyewaan.dokumentasi', $penyewaan)
            ->with(
                'success',
                'Dokumentasi penyewaan berhasil disimpan.'
            );
    }


    // =========================================================
    // LIHAT FOTO DOKUMENTASI SECARA PRIVAT
    // =========================================================

    public function lihatDokumentasi(
        DokumentasiPenyewaan $dokumentasi
    ): StreamedResponse {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna
            && $pengguna->aktif
            && in_array(
                $pengguna->peran,
                ['owner', 'admin', 'cashier'],
                true
            ),
            403
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($dokumentasi->path),
            404
        );

        // Membersihkan output buffer agar file gambar tidak rusak.
        if (ob_get_level() > 0) {
            @ob_clean();
        }

        return $disk->response(
            $dokumentasi->path,
            $dokumentasi->nama_asli,
            [
                'Content-Type' => $dokumentasi->mime_type,
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, max-age=0',
            ],
            'inline'
        );
    }


    // =========================================================
    // FORM PERPANJANGAN DI TEMPAT
    // =========================================================

    public function formulirPerpanjangan(
        Penyewaan $penyewaan
    ): View|RedirectResponse {
        if (
            $penyewaan->jenis_sewa !== 'di_tempat'
            || $penyewaan->status_penyewaan !== 'berjalan'
        ) {
            return redirect()
                ->route('kasir.penyewaan.index')
                ->with(
                    'error',
                    'Hanya penyewaan Di Tempat yang masih berjalan yang dapat diperpanjang.'
                );
        }

        $penyewaan->load('unitPs');

        $harga = HargaSewa::where('jenis_sewa', 'di_tempat')
            ->where('jenis_ps', $penyewaan->unitPs->jenis_ps)
            ->first();

        if (!$harga) {
            return redirect()
                ->route('kasir.penyewaan.index')
                ->with('error', 'Tarif PS belum ditemukan.');
        }

        return view(
            'kasir.penyewaan.perpanjangan',
            compact(
                'penyewaan',
                'harga'
            )
        );
    }


    // =========================================================
    // SIMPAN PERPANJANGAN
    // =========================================================

    public function simpanPerpanjangan(
        Request $request,
        Penyewaan $penyewaan
    ): RedirectResponse {
        $data = $request->validate([
            'tambahan_jam' => [
                'required',
                'integer',
                'min:1',
                'max:999',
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

            'konfirmasi_qris' => [
                'exclude_unless:metode_pembayaran,qris',
                'required',
                'accepted',
            ],
        ]);

        DB::transaction(function () use (
            $penyewaan,
            $data
        ) {
            $transaksi = Penyewaan::with('unitPs')
                ->whereKey($penyewaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $transaksi->jenis_sewa !== 'di_tempat'
                || $transaksi->status_penyewaan !== 'berjalan'
            ) {
                throw ValidationException::withMessages([
                    'penyewaan' =>
                        'Penyewaan ini tidak dapat diperpanjang.',
                ]);
            }

            if ($transaksi->batas_kembali->isPast()) {
                throw ValidationException::withMessages([
                    'tambahan_jam' =>
                        'Waktu penyewaan sudah habis dan tidak dapat diperpanjang.',
                ]);
            }

            $harga = HargaSewa::where('jenis_sewa', 'di_tempat')
                ->where('jenis_ps', $transaksi->unitPs->jenis_ps)
                ->first();

            if (!$harga) {
                throw ValidationException::withMessages([
                    'tambahan_jam' =>
                        'Tarif PS untuk perpanjangan belum ditemukan.',
                ]);
            }

            $tambahanJam = (int) $data['tambahan_jam'];

            $tarifPerJam = (float) $harga->harga;

            $biayaTambahan = $tambahanJam * $tarifPerJam;

            if ($data['metode_pembayaran'] === 'cash') {
                $uangDibayar = (float) $data['uang_dibayar'];

                if ($uangDibayar < $biayaTambahan) {
                    throw ValidationException::withMessages([
                        'uang_dibayar' =>
                            'Uang yang diterima kurang dari biaya perpanjangan.',
                    ]);
                }

                $uangKembalian = $uangDibayar - $biayaTambahan;
            } else {
                $uangDibayar = $biayaTambahan;
                $uangKembalian = 0;
            }

            $batasSebelumnya = $transaksi->batas_kembali->copy();

            $batasBaru = $batasSebelumnya
                ->copy()
                ->addHours($tambahanJam);

            PerpanjanganPenyewaan::create([
                'penyewaan_id' => $transaksi->id,
                'tambahan_jam' => $tambahanJam,
                'tarif_per_jam' => $tarifPerJam,
                'biaya_tambahan' => $biayaTambahan,
                'batas_sebelumnya' => $batasSebelumnya,
                'batas_baru' => $batasBaru,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'uang_dibayar' => $uangDibayar,
                'uang_kembalian' => $uangKembalian,
                'dicatat_oleh' => auth()->id(),
            ]);

            $transaksi->update([
                'batas_kembali' => $batasBaru,
            ]);
        });

        return redirect()
            ->route('kasir.penyewaan.index')
            ->with(
                'success',
                'Waktu penyewaan berhasil diperpanjang.'
            );
    }


    // =========================================================
    // FORM PEMBAYARAN DENDA
    // =========================================================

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
                ->with(
                    'error',
                    'Tidak ada denda yang perlu dibayar.'
                );
        }

        return view(
            'kasir.penyewaan.bayar-denda',
            compact('penyewaan')
        );
    }


    // =========================================================
    // MELUNASI DENDA
    // =========================================================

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

        DB::transaction(function () use (
            $penyewaan,
            $data
        ) {
            $transaksi = Penyewaan::whereKey($penyewaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $transaksi->status_penyewaan !== 'selesai'
                || $transaksi->status_denda !== 'belum_dibayar'
                || (int) $transaksi->denda <= 0
            ) {
                throw ValidationException::withMessages([
                    'denda' =>
                        'Denda tidak dapat dilunasi.',
                ]);
            }

            $totalDenda = (int) $transaksi->denda;

            $metodeDenda = $data['metode_pembayaran_denda'];

            if ($metodeDenda === 'cash') {
                $uangDibayarDenda =
                    (float) $data['uang_dibayar_denda'];

                if ($uangDibayarDenda < $totalDenda) {
                    throw ValidationException::withMessages([
                        'uang_dibayar_denda' =>
                            'Uang yang diterima kurang dari total denda.',
                    ]);
                }

                $uangKembalianDenda =
                    $uangDibayarDenda - $totalDenda;
            } else {
                $uangDibayarDenda = $totalDenda;
                $uangKembalianDenda = 0;
            }

            $transaksi->update([
                'status_denda' => 'lunas',
                'denda_dibayar_pada' => now(),
                'denda_dibayar_oleh' => auth()->id(),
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


    // =========================================================
    // PENYEWAAN DI TEMPAT YANG HABIS
    // =========================================================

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

                UnitPs::whereKey($penyewaan->unit_ps_id)
                    ->update([
                        'status' => 'tersedia',
                    ]);

                if ($penyewaan->unit_tv_id !== null) {
                    UnitTv::whereKey($penyewaan->unit_tv_id)
                        ->update([
                            'status' => 'tersedia',
                        ]);
                }
            }
        });
    }


    // =========================================================
    // AKHIRI PENYEWAAN OTOMATIS
    // =========================================================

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