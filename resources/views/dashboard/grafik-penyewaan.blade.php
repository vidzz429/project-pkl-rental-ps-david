@php
    // Ambil data penyewaan selama 7 hari terakhir.
    $awal = now()->copy()->subDays(6)->startOfDay();
    $akhir = now()->copy()->endOfDay();

    $hasil = \App\Models\Penyewaan::query()
        ->selectRaw('DATE(created_at) as tanggal')
        ->selectRaw(
            "
            SUM(CASE WHEN jenis_sewa = 'di_tempat'
                THEN 1 ELSE 0 END) as di_tempat
        ",
        )
        ->selectRaw(
            "
            SUM(CASE WHEN jenis_sewa = 'dibawa_pulang'
                THEN 1 ELSE 0 END) as dibawa_pulang
        ",
        )
        ->whereBetween('created_at', [$awal, $akhir])
        ->groupByRaw('DATE(created_at)')
        ->get()
        ->keyBy('tanggal');

    $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    $grafik = [
        'labels' => [],
        'di_tempat' => [],
        'dibawa_pulang' => [],
    ];

    foreach (range(6, 0) as $mundur) {
        $tanggal = now()->copy()->startOfDay()->subDays($mundur);
        $data = $hasil->get($tanggal->toDateString());

        $grafik['labels'][] = $namaHari[(int) $tanggal->format('w')] . ' ' . $tanggal->format('d/m');

        $grafik['di_tempat'][] = (int) ($data->di_tempat ?? 0);
        $grafik['dibawa_pulang'][] = (int) ($data->dibawa_pulang ?? 0);
    }
@endphp

<section class="rounded-lg border border-gray-200 bg-white">

    <div class="border-b border-gray-200 px-5 py-4">
        <h3 class="font-semibold text-gray-800">
            Grafik Penyewaan
        </h3>

        <p class="mt-1 text-sm text-gray-500">
            Perbandingan penyewaan di tempat dan dibawa pulang selama 7 hari terakhir.
        </p>
    </div>

    <div class="p-5">
        <div class="relative h-72 w-full">
            <canvas id="grafikPenyewaanDashboard" data-grafik="{{ json_encode($grafik) }}">
            </canvas>
        </div>
    </div>

</section>
