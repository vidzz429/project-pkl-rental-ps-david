
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Dashboard Kasir
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Ringkasan aktivitas penyewaan
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Sambutan --}}
            <section class="rounded-lg border border-gray-200 bg-white p-5">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-500">
                            Selamat bertugas,
                        </p>

                        <h1 class="mt-1 text-2xl font-semibold text-gray-800">
                            {{ Auth::user()->name }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Pantau transaksi dan penyewaan yang sedang berlangsung.
                        </p>
                    </div>

                    <div class="text-sm text-gray-500">
                        {{ now()->format('d/m/Y') }}
                    </div>
                </div>
            </section>

            {{-- Ringkasan --}}
            <section>
                <h3 class="mb-3 text-base font-semibold text-gray-800">
                    Ringkasan Hari Ini
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Penyewaan Berjalan
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-blue-700">
                            {{ $jumlahPenyewaanBerjalan }}
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Belum diselesaikan
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Penyewaan Terlambat
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-red-600">
                            {{ $jumlahPenyewaanTerlambat }}
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Perlu ditindaklanjuti
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Selesai Hari Ini
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-green-700">
                            {{ $jumlahPenyewaanSelesaiHariIni }}
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Transaksi selesai
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Pendapatan Hari Ini
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-gray-800">
                            Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Dari transaksi hari ini
                        </p>
                    </div>

                </div>
            </section>

            {{-- Rekap Penyewaan --}}
            <section class="space-y-3">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">
                        Rekap Penyewaan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Perbandingan penyewaan di tempat dan dibawa pulang.
                    </p>
                </div>

                @include('dashboard.rekap-periode')
            </section>

            {{-- Grafik --}}
            @include('dashboard.grafik-penyewaan')

            {{-- Penyewaan Berjalan --}}
            <section class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="font-semibold text-gray-800">
                        Penyewaan yang Masih Berjalan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Daftar transaksi yang belum selesai.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[800px] text-left text-sm">
                        <thead class="bg-gray-50 text-xs text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">Kode</th>
                                <th class="px-5 py-3 font-medium">Pelanggan</th>
                                <th class="px-5 py-3 font-medium">Unit PS</th>
                                <th class="px-5 py-3 font-medium">Jenis Sewa</th>
                                <th class="px-5 py-3 font-medium">Batas Kembali</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($penyewaanBerjalan as $transaksi)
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

                                    <td class="whitespace-nowrap px-5 py-3 text-gray-700">
                                        {{ $transaksi->batas_kembali?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-3">
                                        @if (
                                            $transaksi->jenis_sewa === 'dibawa_pulang'
                                            && $transaksi->batas_kembali
                                            && $transaksi->batas_kembali->isPast()
                                        )
                                            <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                                Terlambat
                                            </span>
                                        @else
                                            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                Berjalan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                        Tidak ada penyewaan yang sedang berjalan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Transaksi Terbaru --}}
            <section class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="font-semibold text-gray-800">
                        Transaksi Terbaru Hari Ini
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Lima transaksi terakhir yang dicatat hari ini.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead class="bg-gray-50 text-xs text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">Kode</th>
                                <th class="px-5 py-3 font-medium">Pelanggan</th>
                                <th class="px-5 py-3 font-medium">Unit PS</th>
                                <th class="px-5 py-3 font-medium">Total</th>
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

                                    <td class="whitespace-nowrap px-5 py-3 text-gray-700">
                                        Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-3">
                                        @if ($transaksi->status_penyewaan === 'berjalan')
                                            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                Berjalan
                                            </span>
                                        @else
                                            <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                        Belum ada transaksi hari ini.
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
