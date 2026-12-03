
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Daftar Unit TV
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola data dan status seluruh unit TV rental.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Pesan Berhasil --}}
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan Error --}}
            @if (session('error'))
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div
                x-data="{ kataKunci: '' }"
                class="overflow-hidden rounded-lg border border-gray-200 bg-white"
            >

                {{-- Bagian Judul --}}
                <div class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-base font-semibold text-gray-800">
                            Data Unit TV
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Daftar unit TV yang tersedia dalam sistem rental.
                        </p>
                    </div>

                    <a
                        href="{{ route($prefix . '.unit-tv.tambah') }}"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
                    >
                        <span class="mr-2 text-lg leading-none">+</span>
                        Tambah Unit TV
                    </a>

                </div>

                <div class="p-5">

                    {{-- Pencarian dan Total --}}
                    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <div class="w-full sm:max-w-sm">
                            <input
                                type="text"
                                x-model="kataKunci"
                                placeholder="Cari kode, merek, atau ukuran TV..."
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                        <p class="text-sm text-gray-500">
                            Total:
                            <span class="font-semibold text-gray-800">
                                {{ $daftar_tv->count() }} unit
                            </span>
                        </p>

                    </div>

                    {{-- Tabel Unit TV --}}
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="w-full min-w-[1000px] divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="w-14 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        No.
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Kode TV
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Merek TV
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Ukuran
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Penempatan
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Status
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Tanggal Ditambahkan
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">

                                @forelse ($daftar_tv as $unitTv)

                                    <tr
                                        data-cari="{{ strtolower($unitTv->kode_tv . ' ' . $unitTv->merek_tv . ' ' . $unitTv->ukuran_inci . ' ' . $unitTv->penempatan . ' ' . $unitTv->status) }}"
                                        x-show="$el.dataset.cari.includes(kataKunci.toLowerCase())"
                                        class="transition hover:bg-gray-50"
                                    >

                                        {{-- Nomor --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-500">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- Kode TV --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm font-semibold text-gray-800">
                                            {{ $unitTv->kode_tv }}
                                        </td>

                                        {{-- Merek TV --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-700">
                                            {{ $unitTv->merek_tv }}
                                        </td>

                                        {{-- Ukuran --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-700">
                                            {{ $unitTv->ukuran_inci }} inci
                                        </td>

                                        {{-- Penempatan --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm">
                                            @if ($unitTv->penempatan === 'di_tempat')
                                                <span class="inline-flex rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                    Di Tempat
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-md bg-purple-50 px-2.5 py-1 text-xs font-medium text-purple-700">
                                                    Dibawa Pulang
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Status --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm">
                                            @if ($unitTv->status === 'tersedia')
                                                <span class="inline-flex rounded-md bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                                    Tersedia
                                                </span>
                                            @elseif ($unitTv->status === 'disewa')
                                                <span class="inline-flex rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                    Disewa
                                                </span>
                                            @elseif ($unitTv->status === 'perbaikan')
                                                <span class="inline-flex rounded-md bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                                    Perbaikan
                                                </span>
                                            @elseif ($unitTv->status === 'nonaktif')
                                                <span class="inline-flex rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                    {{ ucfirst(str_replace('_', ' ', $unitTv->status)) }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Tanggal Ditambahkan --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-600">
                                            {{ $unitTv->created_at?->format('d/m/Y') ?? '-' }}
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="whitespace-nowrap px-4 py-3.5">

                                            @if ($unitTv->status === 'disewa')

                                                <span class="text-xs text-gray-400">
                                                    Sedang disewa
                                                </span>

                                            @elseif ($unitTv->pernah_disewa)

                                                <div class="flex flex-col items-start gap-2">

                                                    <a
                                                        href="{{ route($prefix . '.unit-tv.ubah', $unitTv->id) }}"
                                                        class="inline-flex items-center justify-center rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white"
                                                    >
                                                        Ubah
                                                    </a>

                                                    <span class="text-xs text-gray-400">
                                                        Pernah disewa · Tidak dapat dihapus
                                                    </span>

                                                </div>

                                            @else

                                                <div class="flex items-center gap-2">

                                                    {{-- Tombol Ubah --}}
                                                    <a
                                                        href="{{ route($prefix . '.unit-tv.ubah', $unitTv->id) }}"
                                                        class="inline-flex items-center justify-center rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white"
                                                    >
                                                        Ubah
                                                    </a>

                                                    {{-- Tombol Hapus --}}
                                                    <form
                                                        action="{{ route($prefix . '.unit-tv.hapus', $unitTv->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus unit TV ini?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center justify-center rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:border-red-600 hover:bg-red-600 hover:text-white"
                                                        >
                                                            Hapus
                                                        </button>
                                                    </form>

                                                </div>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="px-4 py-10 text-center">
                                            <p class="text-sm font-medium text-gray-600">
                                                Belum ada unit TV
                                            </p>
                                            <p class="mt-1 text-xs text-gray-400">
                                                Tambahkan unit TV untuk mulai mengelola data.
                                            </p>
                                        </td>
                                    </tr>

                                @endforelse

                                {{-- Pesan jika pencarian tidak ditemukan --}}
                                @if ($daftar_tv->count() > 0)
                                    <tr
                                        x-show="
                                            kataKunci !== ''
                                            && ![...$el.closest('tbody').querySelectorAll('tr[data-cari]')]
                                                .some(baris => baris.dataset.cari.includes(kataKunci.toLowerCase()))
                                        "
                                        x-cloak
                                    >
                                        <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">
                                            Unit TV tidak ditemukan.
                                        </td>
                                    </tr>
                                @endif

                            </tbody>

                        </table>
                    </div>

                    {{-- Keterangan Bawah --}}
                    <div class="mt-4 border-t border-gray-100 pt-4">
                        <p class="text-xs text-gray-500">
                            Data unit TV yang tersimpan dalam sistem:
                            <span class="font-semibold text-gray-700">
                                {{ $daftar_tv->count() }} unit
                            </span>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>
