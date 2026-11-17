<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Riwayat Penyewaan
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Melihat seluruh transaksi penyewaan Rental PlayStation.
                </p>
            </div>

            <a href="{{ route('owner.dashboard') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Total Seluruh Transaksi
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        {{ number_format($daftar_penyewaan->total(), 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">
                        Transaksi pada Halaman Ini
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        {{ number_format($daftar_penyewaan->count(), 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="font-semibold text-gray-800">
                        Data Seluruh Penyewaan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Owner dapat memantau transaksi tanpa mengubah data penyewaan.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-[1600px] w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Kode Transaksi
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Pelanggan
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Jenis Sewa
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Unit PS
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    TV / Tempat
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Durasi
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Mulai Sewa
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Batas Kembali
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Total Sewa
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Pembayaran
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Status Sewa
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Denda
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Status Denda
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Status KTP
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Kasir
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($daftar_penyewaan as $index => $penyewaan)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-4 py-4 text-sm text-gray-700">
                                        {{ $daftar_penyewaan->firstItem() + $index }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-gray-800">
                                        {{ $penyewaan->kode_penyewaan }}
                                    </td>

                                    <td class="px-4 py-4 text-sm">
                                        <p class="font-semibold text-gray-800">
                                            {{ $penyewaan->nama_pelanggan }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $penyewaan->no_hp ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $penyewaan->jenis_sewa === 'di_tempat' ? 'Di Tempat' : 'Dibawa Pulang' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        @if ($penyewaan->unitPs)
                                            <p class="font-medium">
                                                {{ $penyewaan->unitPs->kode_ps }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                {{ $penyewaan->unitPs->jenis_ps }}
                                            </p>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        @if ($penyewaan->unitTv)
                                            <p>
                                                {{ $penyewaan->unitTv->kode_tv }}
                                            </p>

                                            @if ($penyewaan->tempat)
                                                <p class="text-xs text-gray-500">
                                                    {{ $penyewaan->tempat->kode_tempat }}
                                                </p>
                                            @endif
                                        @else
                                            Tanpa TV
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $penyewaan->lama_sewa }}
                                        {{ $penyewaan->jenis_sewa === 'di_tempat' ? 'Jam' : 'Hari' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $penyewaan->mulai_pada->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $penyewaan->batas_kembali->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm font-semibold text-gray-800">
                                        Rp{{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ strtoupper($penyewaan->metode_pembayaran) }}

                                        <p class="mt-1 text-xs text-gray-500">
                                            Dibayar:
                                            Rp{{ number_format($penyewaan->uang_dibayar, 0, ',', '.') }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Kembalian:
                                            Rp{{ number_format($penyewaan->uang_kembalian, 0, ',', '.') }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        @if ($penyewaan->status_penyewaan === 'berjalan')
                                            <span
                                                class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                Berjalan
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 text-sm text-gray-700">
                                        <p class="whitespace-nowrap font-semibold">
                                            Rp{{ number_format($penyewaan->denda, 0, ',', '.') }}
                                        </p>

                                        @if ($penyewaan->keterangan_denda)
                                            <p class="mt-1 max-w-[200px] whitespace-normal text-xs text-gray-500">
                                                {{ $penyewaan->keterangan_denda }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        @if ($penyewaan->status_denda === 'lunas')
                                            <span
                                                class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                Lunas
                                            </span>
                                        @elseif ($penyewaan->status_denda === 'belum_dibayar')
                                            <span
                                                class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                                Belum Dibayar
                                            </span>
                                        @else
                                            <span class="text-gray-500">
                                                Tidak Ada
                                            </span>
                                        @endif

                                        @if ($penyewaan->metode_pembayaran_denda)
                                            <p class="mt-2 text-xs text-gray-500">
                                                {{ strtoupper($penyewaan->metode_pembayaran_denda) }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                Dibayar:
                                                Rp{{ number_format($penyewaan->uang_dibayar_denda, 0, ',', '.') }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        @if ($penyewaan->status_ktp === 'ditahan')
                                            <span
                                                class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-700">
                                                Ditahan
                                            </span>
                                        @elseif ($penyewaan->status_ktp === 'dikembalikan')
                                            <span
                                                class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                Dikembalikan
                                            </span>
                                        @else
                                            <span class="text-gray-500">
                                                Tidak Diperlukan
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $penyewaan->kasir?->name ?? '-' }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Belum ada data penyewaan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $daftar_penyewaan->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
