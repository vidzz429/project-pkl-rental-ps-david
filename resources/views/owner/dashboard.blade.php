<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">
                Dashboard Owner
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Ringkasan dan pemantauan usaha RESPAWN
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-7">
        <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">

            {{-- Sambutan Owner --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 sm:p-7">
                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">
                            RESPAWN / OWNER
                        </p>

                        <h1 class="mt-2 text-2xl font-semibold text-slate-900">
                            Selamat datang, {{ Auth::user()->name }}
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                            Pantau performa penyewaan, pendapatan, dan kondisi aset rental melalui satu halaman.
                        </p>
                    </div>

                    <div class="shrink-0 border-l-2 border-blue-600 pl-4">
                        <p class="text-xs text-slate-500">
                            Hari ini
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- Rekap Penyewaan --}}
            <section class="space-y-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">
                        Rekap Penyewaan
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Jumlah transaksi berdasarkan periode dan jenis penyewaan.
                    </p>
                </div>

                @include('dashboard.rekap-periode')
            </section>

            {{-- Ringkasan Pendapatan --}}
            <section class="space-y-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">
                        Ringkasan Pendapatan
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Total pendapatan berdasarkan periode waktu.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    {{-- Pendapatan Hari Ini --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Pendapatan Hari Ini
                        </p>

                        <p class="mt-3 text-2xl font-semibold text-slate-900">
                            Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Total transaksi yang dicatat hari ini
                        </p>
                    </div>

                    {{-- Pendapatan Minggu Ini --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Pendapatan Minggu Ini
                        </p>

                        <p class="mt-3 text-2xl font-semibold text-slate-900">
                            Rp{{ number_format($pendapatanMingguIni, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Dihitung sejak Senin sampai hari ini
                        </p>
                    </div>

                    {{-- Pendapatan Bulan Ini --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Pendapatan Bulan Ini
                        </p>

                        <p class="mt-3 text-2xl font-semibold text-slate-900">
                            Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Akumulasi transaksi bulan berjalan
                        </p>
                    </div>

                </div>
            </section>

            {{-- Grafik Penyewaan --}}
            <section>
                @include('dashboard.grafik-penyewaan')
            </section>

            {{-- Kondisi Aset Rental --}}
            <section class="space-y-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">
                        Kondisi Aset Rental
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Ringkasan jumlah unit PlayStation dan TV berdasarkan status.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

                    {{-- Unit PlayStation --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <h4 class="text-sm font-semibold text-slate-800">
                                Unit PlayStation
                            </h4>

                            <span class="text-sm font-semibold text-slate-700">
                                {{ $jumlahUnitPs }} Unit
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-3">
                            <div>
                                <p class="text-xs text-slate-500">Tersedia</p>
                                <p class="mt-2 text-2xl font-semibold text-emerald-700">
                                    {{ $psTersedia }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Disewa</p>
                                <p class="mt-2 text-2xl font-semibold text-blue-700">
                                    {{ $psDisewa }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Perbaikan</p>
                                <p class="mt-2 text-2xl font-semibold text-rose-700">
                                    {{ $psPerbaikan }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Unit TV --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <h4 class="text-sm font-semibold text-slate-800">
                                Unit TV
                            </h4>

                            <span class="text-sm font-semibold text-slate-700">
                                {{ $jumlahUnitTv }} Unit
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-3">
                            <div>
                                <p class="text-xs text-slate-500">Tersedia</p>
                                <p class="mt-2 text-2xl font-semibold text-emerald-700">
                                    {{ $tvTersedia }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Disewa</p>
                                <p class="mt-2 text-2xl font-semibold text-blue-700">
                                    {{ $tvDisewa }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Perbaikan</p>
                                <p class="mt-2 text-2xl font-semibold text-rose-700">
                                    {{ $tvPerbaikan }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            {{-- Statistik Operasional --}}
            <section class="space-y-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">
                        Statistik Operasional
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Ringkasan aktivitas penyewaan dan pengelolaan usaha.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                    {{-- Penyewaan Berjalan --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Penyewaan Berjalan
                        </p>

                        <p class="mt-3 text-3xl font-semibold text-blue-700">
                            {{ $jumlahPenyewaanBerjalan }}
                        </p>
                    </div>

                    {{-- Penyewaan Selesai --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Penyewaan Selesai
                        </p>

                        <p class="mt-3 text-3xl font-semibold text-emerald-700">
                            {{ $jumlahPenyewaanSelesai }}
                        </p>
                    </div>

                    {{-- Kasir Aktif --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Kasir Aktif
                        </p>

                        <p class="mt-3 text-3xl font-semibold text-slate-900">
                            {{ $jumlahKasirAktif }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            {{ $jumlahTempat }} tempat bermain terdaftar
                        </p>
                    </div>

                </div>
            </section>

            {{-- Transaksi Terbaru --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">

                <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                    <h3 class="text-base font-semibold text-slate-900">
                        Transaksi Terbaru
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Lima penyewaan terakhir yang dicatat dalam sistem.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-sm">

                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Kode</th>
                                <th class="px-5 py-3">Pelanggan</th>
                                <th class="px-5 py-3">Unit PS</th>
                                <th class="px-5 py-3">Jenis</th>
                                <th class="px-5 py-3">Total</th>
                                <th class="px-5 py-3">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($penyewaanTerbaru as $transaksi)
                                <tr class="transition-colors hover:bg-slate-50">

                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-800">
                                        {{ $transaksi->kode_penyewaan }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-700">
                                        {{ $transaksi->nama_pelanggan }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-700">
                                        {{ $transaksi->unitPs?->kode_ps ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-700">
                                        {{ $transaksi->jenis_sewa === 'di_tempat' ? 'Di Tempat' : 'Dibawa Pulang' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                        Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($transaksi->status_penyewaan === 'berjalan')
                                            <span
                                                class="inline-flex rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                Berjalan
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                                        Belum ada transaksi penyewaan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
