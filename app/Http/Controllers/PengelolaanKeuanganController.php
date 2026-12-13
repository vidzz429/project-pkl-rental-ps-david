<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PengelolaanKeuanganController extends Controller
{
    // Menentukan awalan route berdasarkan peran.
    private function prefix(): string
    {
        return match (auth()->user()->peran) {
            'owner' => 'owner',
            'admin' => 'admin',
            default => abort(403, 'Akses Keuangan tidak diizinkan.'),
        };
    }

    // Hanya Admin yang boleh mengelola pengeluaran.
    private function pastikanBolehMengelolaPengeluaran(): void
    {
        abort_unless(
            auth()->user()->peran === 'admin',
            403,
            'Hanya Admin yang boleh mengelola pengeluaran.'
        );
    }

    // Mengatur periode laporan.
    private function rentangTanggal(Request $request): array
    {
        $data = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date'],
        ]);

        if (!empty($data['tanggal_mulai']) && !empty($data['tanggal_akhir'])) {
            if ($data['tanggal_akhir'] < $data['tanggal_mulai']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'tanggal_akhir' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
                ]);
            }

            $tanggalMulai = $data['tanggal_mulai'];
            $tanggalAkhir = $data['tanggal_akhir'];
        } elseif (!empty($data['tanggal_mulai'])) {
            $tanggalMulai = $data['tanggal_mulai'];
            $tanggalAkhir = $data['tanggal_mulai'];
        } elseif (!empty($data['tanggal_akhir'])) {
            $tanggalMulai = $data['tanggal_akhir'];
            $tanggalAkhir = $data['tanggal_akhir'];
        } else {
            $tanggalMulai = today()->toDateString();
            $tanggalAkhir = today()->toDateString();
        }

        return [
            Carbon::parse($tanggalMulai)->startOfDay(),
            Carbon::parse($tanggalAkhir)->endOfDay(),
            $tanggalMulai,
            $tanggalAkhir,
        ];
    }

    // Mengambil data denda yang sudah lunas.
    private function kueriDendaLunas(Carbon $awal, Carbon $akhir)
    {
        return Penyewaan::query()
            ->where('status_denda', 'lunas')
            ->where('denda', '>', 0)
            ->whereRaw(
                'COALESCE(denda_dibayar_pada, updated_at, selesai_pada) BETWEEN ? AND ?',
                [$awal->toDateTimeString(), $akhir->toDateTimeString()]
            );
    }

    // Menghitung pendapatan dari penyewaan dan denda.
    private function hitungPendapatan(Carbon $awal, Carbon $akhir): array
    {
        $diTempat = Penyewaan::query()
            ->where('jenis_sewa', 'di_tempat')
            ->whereBetween('created_at', [$awal, $akhir])
            ->sum('total_harga');

        $dibawaPulang = Penyewaan::query()
            ->where('jenis_sewa', 'dibawa_pulang')
            ->whereBetween('created_at', [$awal, $akhir])
            ->sum('total_harga');

        $denda = $this->kueriDendaLunas($awal, $akhir)
            ->sum('denda');

        $total = (float) $diTempat
            + (float) $dibawaPulang
            + (float) $denda;

        return [
            'di_tempat' => (float) $diTempat,
            'dibawa_pulang' => (float) $dibawaPulang,
            'denda' => (float) $denda,
            'total' => $total,
        ];
    }

    // Membuat data grafik pendapatan dan pengeluaran per hari.
    private function dataGrafikKeuangan(Carbon $awal, Carbon $akhir): array
    {
        $sewaHarian = Penyewaan::query()
            ->selectRaw('DATE(created_at) as tanggal, SUM(total_harga) as jumlah')
            ->whereBetween('created_at', [$awal, $akhir])
            ->groupByRaw('DATE(created_at)')
            ->pluck('jumlah', 'tanggal');

        $dendaHarian = $this->kueriDendaLunas($awal, $akhir)
            ->selectRaw(
                'DATE(COALESCE(denda_dibayar_pada, updated_at, selesai_pada)) as tanggal, SUM(denda) as jumlah'
            )
            ->groupByRaw(
                'DATE(COALESCE(denda_dibayar_pada, updated_at, selesai_pada))'
            )
            ->pluck('jumlah', 'tanggal');

        $pengeluaranHarian = Pengeluaran::query()
            ->selectRaw('DATE(tanggal_pengeluaran) as tanggal, SUM(jumlah) as jumlah')
            ->whereBetween('tanggal_pengeluaran', [$awal, $akhir])
            ->groupByRaw('DATE(tanggal_pengeluaran)')
            ->pluck('jumlah', 'tanggal');

        $grafik = [];

        foreach (
            CarbonPeriod::create(
                $awal->copy()->startOfDay(),
                $akhir->copy()->startOfDay()
            ) as $tanggal
        ) {
            $tanggalDatabase = $tanggal->toDateString();

            $pendapatan = (float) $sewaHarian->get($tanggalDatabase, 0)
                + (float) $dendaHarian->get($tanggalDatabase, 0);

            $pengeluaran = (float) $pengeluaranHarian->get($tanggalDatabase, 0);

            $grafik[] = [
                'tanggal' => $tanggal->format('d/m'),
                'pendapatan' => $pendapatan,
                'pengeluaran' => $pengeluaran,
            ];
        }

        return $grafik;
    }

    // Menampilkan laporan pendapatan.
    public function daftarPendapatan(Request $request): View
    {
        [$awal, $akhir, $tanggalMulai, $tanggalAkhir] =
            $this->rentangTanggal($request);

        $filterJenis = $request->validate([
            'jenis' => ['nullable', 'in:semua,di_tempat,dibawa_pulang,denda'],
        ])['jenis'] ?? 'semua';

        $penyewaan = Penyewaan::with('kasir')
            ->whereBetween('created_at', [$awal, $akhir])
            ->get()
            ->map(function (Penyewaan $transaksi) {
                return [
                    'kode' => $transaksi->kode_penyewaan,
                    'pelanggan' => $transaksi->nama_pelanggan,
                    'tanggal' => $transaksi->created_at,
                    'jenis' => $transaksi->jenis_sewa,
                    'sumber' => 'Penyewaan',
                    'keterangan' => (
                        $transaksi->jenis_sewa === 'di_tempat'
                        ? 'Sewa Di Tempat'
                        : 'Sewa Dibawa Pulang'
                    ) . ' - ' . $transaksi->kode_penyewaan
                        . ' (' . $transaksi->nama_pelanggan . ')',
                    'jumlah' => (float) $transaksi->total_harga,
                    'metode' => strtoupper($transaksi->metode_pembayaran ?? '-'),
                    'petugas' => $transaksi->kasir?->name ?? '-',
                    'bukti' => null,
                ];
            });

        $denda = $this->kueriDendaLunas($awal, $akhir)
            ->with(['dendaDibayarOleh', 'kasir'])
            ->get()
            ->map(function (Penyewaan $transaksi) {
                return [
                    'kode' => $transaksi->kode_penyewaan,
                    'pelanggan' => $transaksi->nama_pelanggan,
                    'tanggal' => $transaksi->denda_dibayar_pada
                        ?? $transaksi->updated_at
                        ?? $transaksi->selesai_pada,
                    'jenis' => 'denda',
                    'sumber' => 'Denda',
                    'keterangan' => 'Denda - ' . $transaksi->kode_penyewaan
                        . ' (' . $transaksi->nama_pelanggan . ')',
                    'jumlah' => (float) $transaksi->denda,
                    'metode' => strtoupper($transaksi->metode_pembayaran_denda ?? '-'),
                    'petugas' => $transaksi->dendaDibayarOleh?->name
                        ?? $transaksi->kasir?->name
                        ?? '-',
                    'bukti' => null,
                ];
            });

        $semuaPendapatan = $penyewaan
            ->concat($denda)
            ->sortByDesc(function (array $baris) {
                return $baris['tanggal']
                    ? Carbon::parse($baris['tanggal'])->timestamp
                    : 0;
            })
            ->values();

        $daftarPendapatan = $filterJenis === 'semua'
            ? $semuaPendapatan
            : $semuaPendapatan->where('jenis', $filterJenis)->values();

        $ringkasan = $this->hitungPendapatan($awal, $akhir);

        $totalPengeluaran = (float) Pengeluaran::query()
            ->whereBetween('tanggal_pengeluaran', [$awal, $akhir])
            ->sum('jumlah');

        $saldo = $ringkasan['total'] - $totalPengeluaran;

        $grafikKeuangan = $this->dataGrafikKeuangan($awal, $akhir);

        $prefix = $this->prefix();

        return view('keuangan.pendapatan.index', compact(
            'daftarPendapatan',
            'ringkasan',
            'totalPengeluaran',
            'saldo',
            'tanggalMulai',
            'tanggalAkhir',
            'filterJenis',
            'grafikKeuangan',
            'prefix'
        ));
    }

    // Menampilkan laporan pengeluaran.
    // Owner dan Admin boleh melihat.
    public function daftarPengeluaran(Request $request): View
    {
        $prefix = $this->prefix();

        [$awal, $akhir, $tanggalMulai, $tanggalAkhir] =
            $this->rentangTanggal($request);

        $daftarPengeluaran = Pengeluaran::with('pencatat')
            ->whereBetween('tanggal_pengeluaran', [$awal, $akhir])
            ->orderByDesc('tanggal_pengeluaran')
            ->orderByDesc('id')
            ->get();

        $totalPengeluaran = (float) $daftarPengeluaran->sum('jumlah');

        $ringkasan = $this->hitungPendapatan($awal, $akhir);

        $saldo = $ringkasan['total'] - $totalPengeluaran;

        return view('keuangan.pengeluaran.index', compact(
            'daftarPengeluaran',
            'totalPengeluaran',
            'ringkasan',
            'saldo',
            'tanggalMulai',
            'tanggalAkhir',
            'prefix'
        ));
    }

    // Melihat bukti pengeluaran.
    // Hanya Owner dan Admin yang boleh.
    public function lihatBuktiPengeluaran(
        Pengeluaran $pengeluaran
    ): BinaryFileResponse {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna &&
            $pengguna->aktif &&
            in_array($pengguna->peran, ['owner', 'admin'], true),
            403,
            'Hanya Owner dan Admin yang boleh melihat bukti pengeluaran.'
        );

        $path = trim((string) $pengeluaran->bukti_pembayaran);

        abort_if(
            $path === '',
            404,
            'Bukti pengeluaran belum tersedia.'
        );

        // Normalisasi path bukti.
        $path = str_replace('\\', '/', $path);

        // Mendukung path yang tersimpan sebagai URL.
        $parsedPath = parse_url($path, PHP_URL_PATH);

        if (is_string($parsedPath) && $parsedPath !== '') {
            $path = $parsedPath;
        }

        $path = ltrim($path, '/');

        // Ambil path mulai dari folder bukti-pengeluaran.
        $posisiFolder = strpos($path, 'bukti-pengeluaran/');

        if ($posisiFolder !== false) {
            $path = substr($path, $posisiFolder);
        }

        // Memastikan file hanya diambil dari folder bukti pengeluaran.
        abort_unless(
            str_starts_with($path, 'bukti-pengeluaran/')
            && !str_contains($path, '../'),
            404,
            'Path bukti pengeluaran tidak valid.'
        );

        $disk = Storage::disk('public');

        abort_unless(
            $disk->exists($path),
            404,
            'File bukti pengeluaran tidak ditemukan di penyimpanan.'
        );

        $absolutePath = $disk->path($path);

        abort_unless(
            is_file($absolutePath) && is_readable($absolutePath),
            404,
            'File bukti pengeluaran tidak dapat dibaca.'
        );

        $mimeType = mime_content_type($absolutePath)
            ?: 'application/octet-stream';

        abort_unless(
            str_starts_with($mimeType, 'image/'),
            415,
            'File bukti pengeluaran bukan gambar yang didukung.'
        );

        if (ob_get_level() > 0) {
            @ob_clean();
        }

        return response()->file($absolutePath, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    // Form tambah pengeluaran hanya untuk Admin.
    public function formulirTambahPengeluaran(): View
    {
        $this->pastikanBolehMengelolaPengeluaran();

        return view('keuangan.pengeluaran.tambah', [
            'prefix' => 'admin',
        ]);
    }

    // Simpan pengeluaran hanya untuk Admin.
    public function simpanPengeluaran(Request $request): RedirectResponse
    {
        $this->pastikanBolehMengelolaPengeluaran();

        $data = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'keterangan' => ['required', 'string', 'max:1000'],
            'jumlah' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
            'tanggal_pengeluaran' => ['required', 'date'],
            'metode_pembayaran' => ['required', 'in:cash,qris'],
            'bukti_pembayaran' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $pathBukti = $request->file('bukti_pembayaran')
            ? $request->file('bukti_pembayaran')->store('bukti-pengeluaran', 'public')
            : null;

        Pengeluaran::create([
            'kategori' => $data['kategori'],
            'keterangan' => $data['keterangan'],
            'jumlah' => $data['jumlah'],
            'tanggal_pengeluaran' => Carbon::parse(
                $data['tanggal_pengeluaran']
            )->startOfDay(),
            'metode_pembayaran' => $data['metode_pembayaran'],
            'bukti_pembayaran' => $pathBukti,
            'dicatat_oleh' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.keuangan.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dicatat.');
    }
}