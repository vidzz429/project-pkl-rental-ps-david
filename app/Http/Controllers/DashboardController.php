<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Tempat;
use App\Models\UnitPs;
use App\Models\UnitTv;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private function hitungRekapPenyewaan(
        Carbon $mulai,
        Carbon $selesai
    ): array {
        $jumlah = Penyewaan::query()
            ->whereBetween('created_at', [$mulai, $selesai])
            ->selectRaw('jenis_sewa, COUNT(*) as jumlah')
            ->groupBy('jenis_sewa')
            ->pluck('jumlah', 'jenis_sewa');

        $diTempat = (int) ($jumlah['di_tempat'] ?? 0);
        $dibawaPulang = (int) ($jumlah['dibawa_pulang'] ?? 0);

        return [
            'total' => $diTempat + $dibawaPulang,
            'di_tempat' => $diTempat,
            'dibawa_pulang' => $dibawaPulang,
        ];
    }

    private function dataStatistikPenyewaan(): array
    {
        $sekarang = now();

        $awalHari = $sekarang->copy()->startOfDay();
        $akhirHari = $sekarang->copy()->endOfDay();

        // Minggu dimulai dari hari Senin.
        $awalMinggu = $sekarang->copy()->startOfWeek(Carbon::MONDAY);
        $awalBulan = $sekarang->copy()->startOfMonth();

        $rekapHariIni = $this->hitungRekapPenyewaan(
            $awalHari,
            $akhirHari
        );

        $rekapMingguIni = $this->hitungRekapPenyewaan(
            $awalMinggu,
            $akhirHari
        );

        $rekapBulanIni = $this->hitungRekapPenyewaan(
            $awalBulan,
            $akhirHari
        );

        // Ambil data grafik tujuh hari terakhir.
        $awalGrafik = $sekarang->copy()->subDays(6)->startOfDay();

        $hasilGrafik = Penyewaan::query()
            ->selectRaw('DATE(created_at) as tanggal')
            ->selectRaw("
                SUM(
                    CASE
                        WHEN jenis_sewa = 'di_tempat'
                        THEN 1 ELSE 0
                    END
                ) as di_tempat
            ")
            ->selectRaw("
                SUM(
                    CASE
                        WHEN jenis_sewa = 'dibawa_pulang'
                        THEN 1 ELSE 0
                    END
                ) as dibawa_pulang
            ")
            ->whereBetween('created_at', [
                $awalGrafik,
                $akhirHari,
            ])
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->get()
            ->keyBy('tanggal');

        $labelGrafik = [];
        $grafikDiTempat = [];
        $grafikDibawaPulang = [];

        for ($i = 0; $i < 7; $i++) {
            $tanggal = $awalGrafik->copy()->addDays($i);
            $kunciTanggal = $tanggal->toDateString();

            $rekapTanggal = $hasilGrafik->get($kunciTanggal);

            $labelGrafik[] = $tanggal->format('d/m');

            $grafikDiTempat[] = (int) (
                $rekapTanggal->di_tempat ?? 0
            );

            $grafikDibawaPulang[] = (int) (
                $rekapTanggal->dibawa_pulang ?? 0
            );
        }

        return [
            'rekapHariIni' => $rekapHariIni,
            'rekapMingguIni' => $rekapMingguIni,
            'rekapBulanIni' => $rekapBulanIni,

            'labelHariIni' => $sekarang->format('d/m/Y'),

            'labelMingguIni' => $awalMinggu->format('d/m/Y')
                . ' - '
                . $sekarang->format('d/m/Y'),

            'labelBulanIni' => $awalBulan->format('d/m/Y')
                . ' - '
                . $sekarang->format('d/m/Y'),

            'grafikPenyewaan' => [
                'labels' => $labelGrafik,
                'di_tempat' => $grafikDiTempat,
                'dibawa_pulang' => $grafikDibawaPulang,
            ],
        ];
    }

    private function dataDashboard(): array
    {
        return array_merge(
            $this->dataStatistikPenyewaan(),
            [
                'jumlahPenyewaanHariIni' => Penyewaan::whereDate(
                    'created_at',
                    today()
                )->count(),

                'jumlahPenyewaanBerjalan' => Penyewaan::where(
                    'status_penyewaan',
                    'berjalan'
                )->count(),

                'jumlahPenyewaanSelesai' => Penyewaan::where(
                    'status_penyewaan',
                    'selesai'
                )->count(),

                'jumlahUnitPs' => UnitPs::count(),
                'psTersedia' => UnitPs::where('status', 'tersedia')->count(),
                'psDisewa' => UnitPs::where('status', 'disewa')->count(),
                'psPerbaikan' => UnitPs::where('status', 'perbaikan')->count(),

                'jumlahUnitTv' => UnitTv::count(),
                'tvTersedia' => UnitTv::where('status', 'tersedia')->count(),
                'tvDisewa' => UnitTv::where('status', 'disewa')->count(),
                'tvPerbaikan' => UnitTv::where('status', 'perbaikan')->count(),

                'jumlahTempat' => Tempat::count(),

                'jumlahKasirAktif' => User::where('peran', 'cashier')
                    ->where('aktif', true)
                    ->count(),

                'penyewaanTerbaru' => Penyewaan::with([
                    'kasir',
                    'unitPs',
                    'unitTv',
                ])
                    ->latest()
                    ->limit(5)
                    ->get(),
            ]
        );
    }

    // Dashboard Owner.
    public function owner()
    {
        $data = $this->dataDashboard();

        $data['pendapatanHariIni'] = Penyewaan::whereDate(
            'created_at',
            today()
        )->sum('total_harga');

        $data['pendapatanMingguIni'] = Penyewaan::whereBetween(
            'created_at',
            [
                now()->startOfWeek(Carbon::MONDAY),
                now()->endOfDay(),
            ]
        )->sum('total_harga');

        $data['pendapatanBulanIni'] = Penyewaan::whereBetween(
            'created_at',
            [
                now()->startOfMonth(),
                now()->endOfDay(),
            ]
        )->sum('total_harga');

        return view('owner.dashboard', $data);
    }

    // Dashboard Admin.
    public function admin()
    {
        $data = $this->dataDashboard();

        $data['pendapatanHariIni'] = Penyewaan::whereDate(
            'created_at',
            today()
        )->sum('total_harga');

        $data['pendapatanBulanIni'] = Penyewaan::whereBetween(
            'created_at',
            [
                now()->startOfMonth(),
                now()->endOfDay(),
            ]
        )->sum('total_harga');

        return view('admin.dashboard', $data);
    }

    // Dashboard Kasir.
    public function kasir()
    {
        $data = $this->dataStatistikPenyewaan();

        $data = array_merge($data, [
            'jumlahPenyewaanHariIni' => Penyewaan::whereDate(
                'created_at',
                today()
            )->count(),

            'jumlahPenyewaanBerjalan' => Penyewaan::where(
                'status_penyewaan',
                'berjalan'
            )->count(),

            'jumlahPenyewaanTerlambat' => Penyewaan::where(
                'jenis_sewa',
                'dibawa_pulang'
            )
                ->where('status_penyewaan', 'berjalan')
                ->where('batas_kembali', '<', now())
                ->count(),

            'jumlahPenyewaanSelesaiHariIni' => Penyewaan::where(
                'status_penyewaan',
                'selesai'
            )
                ->whereDate('selesai_pada', today())
                ->count(),

            'pendapatanHariIni' => Penyewaan::whereDate(
                'created_at',
                today()
            )->sum('total_harga'),

            'penyewaanBerjalan' => Penyewaan::with([
                'kasir',
                'unitPs',
                'unitTv',
            ])
                ->where('status_penyewaan', 'berjalan')
                ->orderBy('batas_kembali')
                ->limit(8)
                ->get(),

            'penyewaanTerbaru' => Penyewaan::with([
                'kasir',
                'unitPs',
                'unitTv',
            ])
                ->whereDate('created_at', today())
                ->latest()
                ->limit(5)
                ->get(),
        ]);

        return view('kasir.dashboard', $data);
    }
}
