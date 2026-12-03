
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    @php
        $kartuRekap = [
            [
                'judul' => 'Hari Ini',
                'tanggal' => $labelHariIni,
                'data' => $rekapHariIni,
            ],
            [
                'judul' => 'Minggu Ini',
                'tanggal' => $labelMingguIni,
                'data' => $rekapMingguIni,
            ],
            [
                'judul' => 'Bulan Ini',
                'tanggal' => $labelBulanIni,
                'data' => $rekapBulanIni,
            ],
        ];
    @endphp

    @foreach ($kartuRekap as $kartu)
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-start justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="font-semibold text-slate-900">
                        {{ $kartu['judul'] }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $kartu['tanggal'] }}
                    </p>
                </div>

                <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-800">
                    REKAP
                </span>
            </div>

            <div class="px-5 py-4">
                <p class="text-sm text-slate-500">
                    Total penyewaan
                </p>

                <p class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
                    {{ number_format($kartu['data']['total'], 0, ',', '.') }}
                    <span class="text-sm font-medium text-slate-500">
                        transaksi
                    </span>
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-slate-50 p-3">
                        <p class="text-xs leading-5 text-slate-500">
                            PS Di Tempat
                        </p>
                        <p class="mt-1 text-2xl font-bold text-blue-800">
                            {{ number_format($kartu['data']['di_tempat'], 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-3">
                        <p class="text-xs leading-5 text-slate-500">
                            PS Dibawa Pulang
                        </p>
                        <p class="mt-1 text-2xl font-bold text-slate-800">
                            {{ number_format($kartu['data']['dibawa_pulang'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>
    @endforeach
</div>
