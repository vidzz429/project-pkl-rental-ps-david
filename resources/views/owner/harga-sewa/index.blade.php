<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Harga Sewa
        </h2>
    </x-slot>

    <div class="py-8">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
            x-data="{
                tab: 'ps',
                pencarian: ''
            }"
        >
            {{-- Pesan berhasil --}}
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan kesalahan --}}
            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4">
                    <p class="font-semibold text-red-700 mb-2">
                        Ada data yang perlu diperiksa.
                    </p>

                    <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Judul halaman --}}
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    Pengaturan Harga Sewa
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Atur harga penyewaan PS dan biaya tambahan TV.
                </p>
            </div>

            {{-- Tab Harga PS dan Harga TV --}}
            <div class="bg-white rounded-xl shadow-sm p-2 mb-6">
                <div class="grid grid-cols-2 gap-2">

                    <button
                        type="button"
                        @click="tab = 'ps'; pencarian = ''"
                        :class="tab === 'ps'
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'text-gray-600 hover:bg-gray-100'"
                        class="rounded-lg px-4 py-3 text-sm font-semibold transition"
                    >
                        Harga PS
                    </button>

                    <button
                        type="button"
                        @click="tab = 'tv'; pencarian = ''"
                        :class="tab === 'tv'
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'text-gray-600 hover:bg-gray-100'"
                        class="rounded-lg px-4 py-3 text-sm font-semibold transition"
                    >
                        Harga TV
                    </button>

                </div>
            </div>

            {{-- ========================================= --}}
            {{-- TAB HARGA PS --}}
            {{-- ========================================= --}}

            <div x-show="tab === 'ps'" x-cloak>
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                    {{-- Header tabel PS --}}
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <div>
                                <h3 class="text-lg font-bold text-gray-800">
                                    Daftar Harga PS
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Harga PS berdasarkan jenis penyewaan.
                                </p>
                            </div>

                            <a
                                href="{{ route($prefix . '.harga-sewa.tambah') }}"
                                class="inline-flex justify-center items-center px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition"
                            >
                                + Tambah Harga PS
                            </a>

                        </div>
                    </div>

                    {{-- Pencarian PS --}}
                    <div class="p-5 border-b border-gray-100">
                        <input
                            type="text"
                            x-model="pencarian"
                            placeholder="Cari jenis PS atau jenis sewa..."
                            class="w-full sm:max-w-sm rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- Tabel PS --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        No.
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Jenis PS
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Jenis Sewa
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Harga
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @forelse ($daftar_harga as $harga)
                                    <tr
                                        x-show="@js(strtolower($harga->jenis_ps . ' ' . $harga->jenis_sewa)).includes(pencarian.toLowerCase())"
                                        class="hover:bg-gray-50"
                                    >
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-gray-800">
                                                {{ $harga->jenis_ps }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($harga->jenis_sewa === 'di_tempat')
                                                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                                    Di Tempat
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-700">
                                                    Dibawa Pulang
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-800">
                                                Rp{{ number_format((float) $harga->harga, 0, ',', '.') }}
                                            </div>

                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $harga->jenis_sewa === 'di_tempat' ? 'Per jam' : 'Per hari' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <a
                                                href="{{ route($prefix . '.harga-sewa.ubah', $harga->id) }}"
                                                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800"
                                            >
                                                Ubah Harga
                                            </a>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center">
                                            <p class="font-medium text-gray-600">
                                                Belum ada harga PS.
                                            </p>

                                            <p class="text-sm text-gray-400 mt-1">
                                                Tambahkan harga PS terlebih dahulu.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- Total harga PS --}}
                    <div class="border-t border-gray-100 px-6 py-4">
                        <p class="text-sm text-gray-500">
                            Total pengaturan harga PS:

                            <span class="font-semibold text-gray-800">
                                {{ $daftar_harga->count() }} harga
                            </span>
                        </p>
                    </div>

                </div>
            </div>

            {{-- ========================================= --}}
            {{-- TAB HARGA TV --}}
            {{-- ========================================= --}}

            <div x-show="tab === 'tv'" x-cloak>
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                    {{-- Header tabel TV --}}
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <div>
                                <h3 class="text-lg font-bold text-gray-800">
                                    Harga Tambahan TV
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Tarif tambahan berdasarkan ukuran TV yang boleh dibawa pulang.
                                </p>
                            </div>

                            {{-- Tombol tambah harga TV --}}
                            <a
                                href="{{ route($prefix . '.harga-sewa.tv.tambah') }}"
                                class="inline-flex justify-center items-center px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition"
                            >
                                + Tambah Harga TV
                            </a>

                        </div>
                    </div>

                    {{-- Daftar tarif TV --}}
                    <div class="p-6">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">

                            <div>
                                <h4 class="font-semibold text-gray-800">
                                    Daftar Tarif TV
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    Tarif tambahan yang sudah ditetapkan.
                                </p>
                            </div>

                            <span class="text-sm text-gray-500">
                                {{ $daftar_harga_tv->count() }} ukuran terdaftar
                            </span>

                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">

                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            No.
                                        </th>

                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Ukuran dan Merek TV
                                        </th>

                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Harga Tambahan
                                        </th>

                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">

                                    @forelse ($daftar_harga_tv as $hargaTv)
                                        <tr class="hover:bg-gray-50">

                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                {{ $loop->iteration }}
                                            </td>

                                            <td class="px-6 py-4">
                                                <div class="font-semibold text-gray-800">
                                                    {{ $hargaTv->ukuran_inci }} inci
                                                </div>

                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $daftar_merek_tv->get((int) $hargaTv->ukuran_inci, 'Tidak ada unit TV Dibawa Pulang') }}
                                                </div>
                                            </td>

                                            <td class="px-6 py-4">
                                                <div class="font-bold text-gray-800">
                                                    Rp{{ number_format((float) $hargaTv->harga, 0, ',', '.') }}
                                                </div>

                                                <p class="text-xs text-gray-500 mt-1">
                                                    Per hari
                                                </p>
                                            </td>

                                            <td class="px-6 py-4">
                                                <a
                                                    href="{{ route($prefix . '.harga-sewa.tv.ubah', $hargaTv->id) }}"
                                                    class="text-sm font-semibold text-indigo-600 hover:text-indigo-800"
                                                >
                                                    Ubah Harga
                                                </a>
                                            </td>

                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-10 text-center">

                                                <p class="font-medium text-gray-600">
                                                    Belum ada harga tambahan TV.
                                                </p>

                                                <p class="text-sm text-gray-400 mt-1">
                                                    Tekan tombol Tambah Harga TV untuk menambahkan tarif.
                                                </p>

                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>