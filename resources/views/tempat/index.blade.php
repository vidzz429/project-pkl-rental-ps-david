<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Data Tempat
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @php
                $awalanRoute = auth()->user()->peran === 'owner' ? 'owner' : 'admin';
            @endphp

            <div x-data="{ kataKunci: '' }" class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="m-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="m-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Bagian Atas --}}
                <div
                    class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Daftar Tempat Bermain
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Kelola tempat bermain beserta unit PS dan TV.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        {{-- Pencarian --}}
                        <input type="text" x-model="kataKunci" placeholder="Cari tempat, PS, atau TV..."
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 sm:w-64">

                        {{-- Tambah Tempat --}}
                        <a href="{{ route($awalanRoute . '.tempat.tambah') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>

                            Tambah Tempat
                        </a>
                    </div>
                </div>

                {{-- Tabel Daftar Tempat --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-[#080D35] text-xs uppercase text-white">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Kode Tempat</th>
                                <th class="px-6 py-4">Nama Tempat</th>
                                <th class="px-6 py-4">Unit PS</th>
                                <th class="px-6 py-4">Unit TV</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($daftar_tempat as $tempat)
                                @php
                                    $unitPs = $tempat->unitPs;
                                    $unitTv = $tempat->unitTv;

                                    $statusPs = $unitPs?->status;
                                    $statusTv = $unitTv?->status;

                                    $statusTempat = 'tersedia';

                                    if ($statusPs === 'perbaikan' || $statusTv === 'perbaikan') {
                                        $statusTempat = 'perbaikan';
                                    } elseif ($statusPs === 'disewa' || $statusTv === 'disewa') {
                                        $statusTempat = 'terpakai';
                                    }

                                    // Data yang digunakan untuk pencarian
                                    $dataCari = strtolower(
                                        implode(' ', [
                                            $tempat->kode_tempat,
                                            $tempat->nama_tempat,
                                            $unitPs?->kode_ps,
                                            $unitPs?->jenis_ps,
                                            $unitTv?->kode_tv,
                                            $unitTv?->merek_tv,
                                            $unitTv?->ukuran_inci,
                                            $statusTempat,
                                        ]),
                                    );
                                @endphp

                                <tr data-cari="{{ $dataCari }}"
                                    x-show="$el.dataset.cari.includes(kataKunci.toLowerCase())"
                                    class="transition hover:bg-blue-50/50">

                                    {{-- Nomor --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Kode Tempat --}}
                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-gray-800">
                                        {{ $tempat->kode_tempat }}
                                    </td>

                                    {{-- Nama Tempat --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $tempat->nama_tempat }}
                                    </td>

                                    {{-- Informasi PS --}}
                                    <td class="px-6 py-4">
                                        @if ($unitPs)
                                            <div class="font-semibold text-gray-800">
                                                {{ $unitPs->kode_ps }}
                                            </div>

                                            <div class="mt-1 text-xs text-gray-500">
                                                {{ $unitPs->jenis_ps }}
                                            </div>
                                        @else
                                            <span class="text-gray-400">
                                                Belum dipasangkan
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Informasi TV --}}
                                    <td class="px-6 py-4">
                                        @if ($unitTv)
                                            <div class="font-semibold text-gray-800">
                                                {{ $unitTv->kode_tv }}
                                            </div>

                                            <div class="mt-1 text-xs text-gray-600">
                                                {{ $unitTv->merek_tv }}
                                                <span class="text-gray-400">·</span>
                                                {{ $unitTv->ukuran_inci }} inci
                                            </div>
                                        @else
                                            <span class="text-gray-400">
                                                Belum dipasangkan
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Status Tempat --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        @if ($statusTempat === 'tersedia')
                                            <span
                                                class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Tersedia
                                            </span>
                                        @elseif ($statusTempat === 'terpakai')
                                            <span
                                                class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                                Terpakai
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                                Perbaikan
                                            </span>
                                        @endif
                                    </td>
                                    {{-- Aksi --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        @if ($statusTempat !== 'terpakai')
                                            <a href="{{ route($awalanRoute . '.tempat.ubah', $tempat->id) }}"
                                                class="inline-flex items-center rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-600 hover:text-white">
                                                Ubah
                                            </a>
                                        @else
                                            <span class="text-xs text-orange-400">
                                                Sedang digunakan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <p class="font-medium text-gray-700">
                                            Belum ada tempat bermain.
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Silakan tambahkan tempat terlebih dahulu.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Bagian Bawah --}}
                <div class="border-t border-gray-200 px-6 py-4">
                    <p class="text-sm text-gray-500">
                        Total tempat:
                        <span class="font-semibold text-gray-800">
                            {{ $daftar_tempat->count() }} tempat
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
