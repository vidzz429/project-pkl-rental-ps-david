
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Riwayat Penyewaan
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Daftar seluruh transaksi penyewaan.
            </p>
        </div>
    </x-slot>

    @php
        $prefix = auth()->user()->peran;
    @endphp

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">
                        Filter tidak dapat diterapkan:
                    </p>

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- RINGKASAN --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">
                    Total Transaksi Sesuai Filter
                </p>

                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ number_format($totalTransaksi, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Jumlah transaksi yang cocok dengan pencarian.
                </p>
            </div>

            {{-- FILTER --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <div>
                    <h3 class="font-semibold text-gray-800">
                        Filter Riwayat
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Cari transaksi berdasarkan pelanggan, tanggal, jenis, dan status.
                    </p>
                </div>

                <form
                    action="{{ route($prefix . '.penyewaan.index') }}"
                    method="GET"
                    class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5"
                >

                    {{-- PENCARIAN --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Cari Pelanggan / Kode
                        </label>

                        <input
                            type="text"
                            name="pencarian"
                            value="{{ request('pencarian') }}"
                            placeholder="Nama atau kode transaksi"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    {{-- TANGGAL MULAI --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            value="{{ request('tanggal_mulai') }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    {{-- TANGGAL AKHIR --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Tanggal Akhir
                        </label>

                        <input
                            type="date"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                            min="{{ request('tanggal_mulai') }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    {{-- JENIS SEWA --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis Sewa
                        </label>

                        <select
                            name="jenis_sewa"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">
                                Semua Jenis
                            </option>

                            <option
                                value="di_tempat"
                                @selected(request('jenis_sewa') === 'di_tempat')
                            >
                                Di Tempat
                            </option>

                            <option
                                value="dibawa_pulang"
                                @selected(request('jenis_sewa') === 'dibawa_pulang')
                            >
                                Dibawa Pulang
                            </option>
                        </select>
                    </div>

                    {{-- STATUS --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Status
                        </label>

                        <select
                            name="status_penyewaan"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">
                                Semua Status
                            </option>

                            <option
                                value="berjalan"
                                @selected(request('status_penyewaan') === 'berjalan')
                            >
                                Berjalan
                            </option>

                            <option
                                value="selesai"
                                @selected(request('status_penyewaan') === 'selesai')
                            >
                                Selesai
                            </option>
                        </select>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex flex-wrap items-end gap-2 sm:col-span-2 lg:col-span-5">

                        <button
                            type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                        >
                            Terapkan Filter
                        </button>

                        <a
                            href="{{ route($prefix . '.penyewaan.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                        >
                            Reset
                        </a>

                    </div>

                </form>
            </div>

            {{-- TABEL --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="font-semibold text-gray-800">
                        Data Penyewaan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Riwayat transaksi Owner dan Admin.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1100px] divide-y divide-gray-200">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    Kode Transaksi
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    Pelanggan
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    Jenis Sewa
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    Unit
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    Mulai Sewa
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    Total
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    Status
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">
                                    Kasir
                                </th>

                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600">
                                    Detail
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($daftar_penyewaan as $index => $penyewaan)

                                <tr class="transition hover:bg-slate-50">

                                    {{-- NOMOR --}}
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $daftar_penyewaan->firstItem() + $index }}
                                    </td>

                                    {{-- KODE TRANSAKSI --}}
                                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-800">
                                        {{ $penyewaan->kode_penyewaan }}
                                    </td>

                                    {{-- PELANGGAN --}}
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        <p class="font-medium">
                                            {{ $penyewaan->nama_pelanggan }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $penyewaan->no_hp ?? '-' }}
                                        </p>
                                    </td>

                                    {{-- JENIS SEWA --}}
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                        @if ($penyewaan->jenis_sewa === 'di_tempat')
                                            <span class="rounded-md bg-blue-100 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                Di Tempat
                                            </span>
                                        @else
                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                                Dibawa Pulang
                                            </span>
                                        @endif
                                    </td>

                                    {{-- UNIT --}}
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        <p>
                                            PS:
                                            {{ $penyewaan->kode_ps_saat_sewa
                                                ?? $penyewaan->unitPs?->kode_ps
                                                ?? '-' }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            @if (
                                                $penyewaan->kode_tv_saat_sewa
                                                ?? $penyewaan->unitTv?->kode_tv
                                            )
                                                TV:
                                                {{ $penyewaan->kode_tv_saat_sewa
                                                    ?? $penyewaan->unitTv?->kode_tv }}
                                            @else
                                                Tanpa TV
                                            @endif
                                        </p>

                                        @if (
                                            $penyewaan->kode_tempat_saat_sewa
                                            ?? $penyewaan->tempat?->kode_tempat
                                        )
                                            <p class="mt-1 text-xs text-gray-500">
                                                Tempat:
                                                {{ $penyewaan->kode_tempat_saat_sewa
                                                    ?? $penyewaan->tempat?->kode_tempat }}
                                            </p>
                                        @endif
                                    </td>

                                    {{-- MULAI SEWA --}}
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                        {{ $penyewaan->mulai_pada?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    {{-- TOTAL --}}
                                    <td class="whitespace-nowrap px-4 py-3 text-sm font-semibold text-gray-800">
                                        Rp{{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="whitespace-nowrap px-4 py-3 text-sm">
                                        @if ($penyewaan->status_penyewaan === 'berjalan')
                                            <span class="rounded-md bg-yellow-100 px-2.5 py-1 text-xs font-medium text-yellow-800">
                                                Berjalan
                                            </span>
                                        @else
                                            <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>

                                    {{-- KASIR --}}
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                        {{ $penyewaan->kasir?->name ?? '-' }}
                                    </td>

                                    {{-- DETAIL --}}
                                    <td class="whitespace-nowrap px-4 py-3 text-center">

                                        @if (\Illuminate\Support\Facades\Route::has($prefix . '.penyewaan.detail'))
                                            <a
                                                href="{{ route($prefix . '.penyewaan.detail', $penyewaan) }}"
                                                class="inline-flex rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                                            >
                                                Lihat Detail
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">
                                                Belum tersedia
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="10" class="px-4 py-10 text-center text-sm text-gray-500">
                                        Tidak ada transaksi yang sesuai dengan filter.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $daftar_penyewaan->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
