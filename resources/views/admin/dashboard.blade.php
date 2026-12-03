
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Dashboard Admin
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Pemantauan operasional rental
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- SAMBUTAN ADMIN --}}
            <section class="rounded-lg border border-gray-200 bg-white p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-700">
                            RESPAWN / ADMINISTRATOR
                        </p>

                        <h1 class="mt-1 text-2xl font-semibold text-gray-800">
                            Halo, {{ Auth::user()->name }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Pantau transaksi, aset, dan aktivitas operasional rental.
                        </p>
                    </div>

                    <div class="text-sm text-gray-500">
                        {{ now()->format('d/m/Y') }}
                    </div>
                </div>
            </section>

            {{-- REKAP PENYEWAAN --}}
            <section class="space-y-3">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">
                        Rekap Penyewaan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Perbandingan transaksi PS di tempat dan dibawa pulang.
                    </p>
                </div>

                @include('dashboard.rekap-periode')
            </section>

            {{-- RINGKASAN OPERASIONAL --}}
            <section>
                <h3 class="mb-3 text-base font-semibold text-gray-800">
                    Ringkasan Operasional
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Penyewaan Berjalan
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-blue-700">
                            {{ $jumlahPenyewaanBerjalan }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Penyewaan Selesai
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-green-700">
                            {{ $jumlahPenyewaanSelesai }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Pendapatan Hari Ini
                        </p>

                        <p class="mt-2 text-xl font-semibold text-gray-800">
                            Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Pendapatan Bulan Ini
                        </p>

                        <p class="mt-2 text-xl font-semibold text-gray-800">
                            Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- GRAFIK PENYEWAAN --}}
            @include('dashboard.grafik-penyewaan')

            {{-- KETERSEDIAAN UNIT --}}
            <section class="space-y-3">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">
                        Ketersediaan Unit
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Kondisi unit PlayStation dan televisi yang tercatat di sistem.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

                    {{-- PLAYSTATION --}}
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <h4 class="font-semibold text-gray-800">
                                PlayStation
                            </h4>

                            <span class="text-sm text-gray-500">
                                {{ $jumlahUnitPs }} unit
                            </span>
                        </div>

                        {{-- Grafik status PS --}}
                        <div class="mt-4 h-3 overflow-hidden rounded-full bg-gray-100">
                            <div class="flex h-full">
                                <div
                                    class="bg-green-600"
                                    style="width: {{ $jumlahUnitPs > 0 ? ($psTersedia / $jumlahUnitPs * 100) : 0 }}%">
                                </div>

                                <div
                                    class="bg-blue-600"
                                    style="width: {{ $jumlahUnitPs > 0 ? ($psDisewa / $jumlahUnitPs * 100) : 0 }}%">
                                </div>

                                <div
                                    class="bg-red-500"
                                    style="width: {{ $jumlahUnitPs > 0 ? ($psPerbaikan / $jumlahUnitPs * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>

                        {{-- Jumlah status PS --}}
                        <div class="mt-5 grid grid-cols-3 gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-green-600"></span>
                                    <p class="text-xs text-gray-500">Tersedia</p>
                                </div>

                                <p class="mt-2 text-xl font-semibold text-gray-800">
                                    {{ $psTersedia }}
                                </p>
                            </div>

                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                                    <p class="text-xs text-gray-500">Disewa</p>
                                </div>

                                <p class="mt-2 text-xl font-semibold text-gray-800">
                                    {{ $psDisewa }}
                                </p>
                            </div>

                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                    <p class="text-xs text-gray-500">Perbaikan</p>
                                </div>

                                <p class="mt-2 text-xl font-semibold text-gray-800">
                                    {{ $psPerbaikan }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- TELEVISI --}}
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <h4 class="font-semibold text-gray-800">
                                Televisi
                            </h4>

                            <span class="text-sm text-gray-500">
                                {{ $jumlahUnitTv }} unit
                            </span>
                        </div>

                        {{-- Grafik status TV --}}
                        <div class="mt-4 h-3 overflow-hidden rounded-full bg-gray-100">
                            <div class="flex h-full">
                                <div
                                    class="bg-green-600"
                                    style="width: {{ $jumlahUnitTv > 0 ? ($tvTersedia / $jumlahUnitTv * 100) : 0 }}%">
                                </div>

                                <div
                                    class="bg-blue-600"
                                    style="width: {{ $jumlahUnitTv > 0 ? ($tvDisewa / $jumlahUnitTv * 100) : 0 }}%">
                                </div>

                                <div
                                    class="bg-red-500"
                                    style="width: {{ $jumlahUnitTv > 0 ? ($tvPerbaikan / $jumlahUnitTv * 100) : 0 }}%">
                                </div>
                            </div>
                        </div>

                        {{-- Jumlah status TV --}}
                        <div class="mt-5 grid grid-cols-3 gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-green-600"></span>
                                    <p class="text-xs text-gray-500">Tersedia</p>
                                </div>

                                <p class="mt-2 text-xl font-semibold text-gray-800">
                                    {{ $tvTersedia }}
                                </p>
                            </div>

                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                                    <p class="text-xs text-gray-500">Disewa</p>
                                </div>

                                <p class="mt-2 text-xl font-semibold text-gray-800">
                                    {{ $tvDisewa }}
                                </p>
                            </div>

                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                    <p class="text-xs text-gray-500">Perbaikan</p>
                                </div>

                                <p class="mt-2 text-xl font-semibold text-gray-800">
                                    {{ $tvPerbaikan }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            {{-- DATA OPERASIONAL --}}
            <section>
                <h3 class="mb-3 text-base font-semibold text-gray-800">
                    Data Operasional
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Tempat Bermain
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-gray-800">
                            {{ $jumlahTempat }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Kasir Aktif
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-gray-800">
                            {{ $jumlahKasirAktif }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- PENYEWAAN TERBARU --}}
            <section class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="font-semibold text-gray-800">
                        Penyewaan Terbaru
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Lima transaksi terakhir yang masuk ke sistem.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left text-sm">

                        <thead class="bg-gray-50 text-xs text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">Kode</th>
                                <th class="px-5 py-3 font-medium">Pelanggan</th>
                                <th class="px-5 py-3 font-medium">Unit PS</th>
                                <th class="px-5 py-3 font-medium">Jenis Sewa</th>
                                <th class="px-5 py-3 font-medium">Kasir</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($penyewaanTerbaru as $transaksi)
                                <tr class="hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-5 py-3 font-medium text-gray-800">
                                        {{ $transaksi->kode_penyewaan }}
                                    </td>

                                    <td class="px-5 py-3 text-gray-700">
                                        {{ $transaksi->nama_pelanggan }}
                                    </td>

                                    <td class="px-5 py-3 text-gray-700">
                                        {{ $transaksi->unitPs?->kode_ps ?? '-' }}
                                    </td>

                                    <td class="px-5 py-3 text-gray-700">
                                        {{ $transaksi->jenis_sewa === 'di_tempat' ? 'Di Tempat' : 'Dibawa Pulang' }}
                                    </td>

                                    <td class="px-5 py-3 text-gray-700">
                                        {{ $transaksi->kasir?->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-3">
                                        @if ($transaksi->status_penyewaan === 'berjalan')
                                            <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                Berjalan
                                            </span>
                                        @elseif ($transaksi->status_penyewaan === 'selesai')
                                            <span class="inline-flex rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                {{ ucfirst(str_replace('_', ' ', $transaksi->status_penyewaan)) }}
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-500">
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
