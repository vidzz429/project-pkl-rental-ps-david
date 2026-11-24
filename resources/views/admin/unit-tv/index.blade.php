
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Data TV
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Daftar unit TV --}}
            <div x-data="{ kataKunci: '' }"
                 class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- Bagian atas tabel --}}
                <div class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Daftar Unit TV
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Kelola data TV yang dimiliki rental.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        {{-- Pencarian TV --}}
                        <input
                            type="text"
                            x-model="kataKunci"
                            placeholder="Cari kode, merek, atau ukuran TV..."
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 sm:w-72"
                        >

                        {{-- Tombol tambah TV --}}
                        <a href="{{ route('admin.unit-tv.tambah') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">

                            <svg class="h-5 w-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4v16m8-8H4"
                                />

                            </svg>

                            Tambah TV
                        </a>

                    </div>
                </div>

                {{-- Isi tabel --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-[#080D35] text-xs uppercase text-white">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Kode TV</th>
                                <th class="px-6 py-4">Merek TV</th>
                                <th class="px-6 py-4">Ukuran</th>
                                <th class="px-6 py-4">Penempatan</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Tanggal Ditambahkan</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            {{-- Menampilkan setiap unit TV --}}
                            @forelse ($daftar_tv as $unitTv)

                                <tr
                                    data-cari="{{ strtolower($unitTv->kode_tv . ' ' . $unitTv->merek_tv . ' ' . $unitTv->ukuran_inci . ' ' . $unitTv->penempatan . ' ' . $unitTv->status) }}"
                                    x-show="$el.dataset.cari.includes(kataKunci.toLowerCase())"
                                    class="transition hover:bg-blue-50/50"
                                >

                                    {{-- Nomor urut --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Kode TV --}}
                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-gray-800">
                                        {{ $unitTv->kode_tv }}
                                    </td>

                                    {{-- Merek TV --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $unitTv->merek_tv }}
                                    </td>

                                    {{-- Ukuran TV --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $unitTv->ukuran_inci }} inci
                                    </td>

                                    {{-- Penempatan TV --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        @if ($unitTv->penempatan === 'di_tempat')
                                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                                Di Tempat
                                            </span>
                                        @else
                                            <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-700">
                                                Dibawa Pulang
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Status TV --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        @if ($unitTv->status === 'tersedia')
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Tersedia
                                            </span>

                                        @elseif ($unitTv->status === 'disewa')
                                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                                Disewa
                                            </span>

                                        @else
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                                Perbaikan
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Tanggal ditambahkan --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                        {{ $unitTv->created_at->format('d/m/Y') }}
                                    </td>

                                    {{-- Tombol aksi --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-center">

                                        @if ($unitTv->status !== 'disewa')

                                            <a
                                                href="{{ route('admin.unit-tv.ubah', $unitTv->id) }}"
                                                class="inline-flex items-center rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-600 hover:text-white"
                                            >
                                                Ubah
                                            </a>

                                        @else

                                            <span class="text-xs text-gray-400">
                                                Sedang disewa
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                {{-- Jika belum ada unit TV --}}
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">

                                        <p class="font-medium text-gray-700">
                                            Belum ada data TV.
                                        </p>

                                        <p class="mt-1 text-sm text-gray-500">
                                            Silakan tambahkan unit TV terlebih dahulu.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Bagian bawah tabel --}}
                <div class="border-t border-gray-200 px-6 py-4">

                    <p class="text-sm text-gray-500">
                        Total Unit TV:

                        <span class="font-semibold text-gray-800">
                            {{ $daftar_tv->count() }} unit
                        </span>
                    </p>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
