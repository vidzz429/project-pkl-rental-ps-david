<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Pengaturan Harga Sewa
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola tarif penyewaan PS dan TV.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8" x-data="{ tab: 'ps', pencarian: '' }">

            {{-- Pesan --}}
            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-3">
                    <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tab --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-200 px-5 pt-4">
                    <div class="flex gap-6">

                        <button type="button" @click="tab = 'ps'; pencarian = ''"
                            :class="tab === 'ps'
                                ?
                                'border-blue-600 text-blue-700' :
                                'border-transparent text-gray-500 hover:text-gray-800'"
                            class="border-b-2 px-1 pb-4 text-sm font-semibold">
                            Harga PS
                        </button>

                        <button type="button" @click="tab = 'tv'; pencarian = ''"
                            :class="tab === 'tv'
                                ?
                                'border-blue-600 text-blue-700' :
                                'border-transparent text-gray-500 hover:text-gray-800'"
                            class="border-b-2 px-1 pb-4 text-sm font-semibold">
                            Harga TV
                        </button>

                    </div>
                </div>

                {{-- ================================= --}}
                {{-- HARGA PS --}}
                {{-- ================================= --}}

                <div x-show="tab === 'ps'" x-cloak>

                    <div
                        class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-gray-800">
                                Daftar Harga PS
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Tarif penyewaan berdasarkan jenis PS.
                            </p>
                        </div>

                        <a href="{{ route($prefix . '.harga-sewa.tambah') }}"
                            class="inline-flex justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            + Tambah Harga PS
                        </a>
                    </div>

                    {{-- Pencarian PS --}}
                    <div class="border-b border-gray-100 p-4">
                        <input type="text" x-model="pencarian" placeholder="Cari jenis PS atau kode unit..."
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 sm:max-w-sm">
                    </div>

                    {{-- Tabel PS --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">No.</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jenis PS</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Kode Unit</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jenis Sewa</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Harga</th>
                                    <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($daftar_harga as $harga)
                                    <tr x-show="$el.innerText.toLowerCase().includes(pencarian.toLowerCase())"
                                        class="hover:bg-gray-50">
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-800">
                                            {{ $harga->jenis_ps }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            {{ $harga->kode_unit ?: '-' }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                            {{ $harga->jenis_sewa === 'di_tempat' ? 'Di Tempat' : 'Dibawa Pulang' }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            @if ($harga->status_unit === 'aktif')
                                                <span
                                                    class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span
                                                    class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <p class="text-sm font-semibold text-gray-800">
                                                Rp{{ number_format((float) $harga->harga, 0, ',', '.') }}
                                            </p>
                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ $harga->jenis_sewa === 'di_tempat' ? 'Per jam' : 'Per hari' }}
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <div class="flex flex-wrap items-center justify-end gap-2">

                                                @if ($harga->sedang_dipakai)
                                                    <span
                                                        class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-500">
                                                        Sedang dipakai
                                                    </span>
                                                @else
                                                    <a href="{{ route($prefix . '.harga-sewa.ubah', $harga->id) }}"
                                                        class="rounded-lg border border-blue-300 px-3 py-2 text-xs font-medium text-blue-600 hover:bg-blue-600 hover:text-white">
                                                        Ubah Harga
                                                    </a>

                                                    @if (!$harga->pernah_dipakai)
                                                        <form method="POST"
                                                            action="{{ route($prefix . '.harga-sewa.hapus', $harga->id) }}"
                                                            onsubmit="return confirm('Yakin ingin menghapus harga PS ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                class="rounded-lg border border-red-300 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-600 hover:text-white">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-xs text-gray-400">
                                                            Pernah dipakai
                                                        </span>
                                                    @endif
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">
                                            Belum ada harga PS.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <div class="border-t border-gray-200 px-5 py-3">
                        <p class="text-sm text-gray-500">
                            Total pengaturan harga PS:
                            <span class="font-semibold text-gray-800">
                                {{ $daftar_harga->count() }} harga
                            </span>
                        </p>
                    </div>
                </div>

                {{-- ================================= --}}
                {{-- HARGA TV --}}
                {{-- ================================= --}}

                <div x-show="tab === 'tv'" x-cloak>

                    <div
                        class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-gray-800">
                                Daftar Harga TV
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Tarif tambahan berdasarkan ukuran TV.
                            </p>
                        </div>

                        <a href="{{ route($prefix . '.harga-sewa.tv.tambah') }}"
                            class="inline-flex justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            + Tambah Harga TV
                        </a>
                    </div>

                    {{-- Pencarian TV --}}
                    <div class="border-b border-gray-100 p-4">
                        <input type="text" x-model="pencarian" placeholder="Cari ukuran atau merek TV..."
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 sm:max-w-sm">
                    </div>

                    {{-- Tabel TV --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">No.</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Ukuran TV</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Merek</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Harga Tambahan
                                    </th>
                                    <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($daftar_harga_tv as $hargaTv)
                                    <tr x-show="$el.innerText.toLowerCase().includes(pencarian.toLowerCase())"
                                        class="hover:bg-gray-50">
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-800">
                                            {{ $hargaTv->ukuran_inci }} inci
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            {{ $daftar_merek_tv->get((int) $hargaTv->ukuran_inci, '-') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            @if ($hargaTv->status_unit === 'aktif')
                                                <span
                                                    class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span
                                                    class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <p class="text-sm font-semibold text-gray-800">
                                                Rp{{ number_format((float) $hargaTv->harga, 0, ',', '.') }}
                                            </p>
                                            <p class="mt-1 text-xs text-gray-500">
                                                Per hari
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            @if ($hargaTv->sedang_dipakai)
                                                <span
                                                    class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-500">
                                                    Sedang dipakai
                                                </span>
                                            @else
                                                <a href="{{ route($prefix . '.harga-sewa.tv.ubah', $hargaTv->id) }}"
                                                    class="inline-flex rounded-lg border border-blue-300 px-3 py-2 text-xs font-medium text-blue-600 hover:bg-blue-600 hover:text-white">
                                                    Ubah Harga
                                                </a>

                                                @if ($hargaTv->pernah_dipakai)
                                                    <p class="mt-1 text-xs text-gray-400">
                                                        Pernah dipakai
                                                    </p>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                            Belum ada harga TV.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <div class="border-t border-gray-200 px-5 py-3">
                        <p class="text-sm text-gray-500">
                            Total pengaturan harga TV:
                            <span class="font-semibold text-gray-800">
                                {{ $daftar_harga_tv->count() }} harga
                            </span>
                        </p>
                    </div>
                </div>

            </div>

            {{-- ================================= --}}
            {{-- RIWAYAT PERUBAHAN HARGA --}}
            {{-- ================================= --}}

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Riwayat Perubahan Harga
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Catatan perubahan harga PS dan TV.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">No.</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Pengubah</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Barang</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jenis Sewa</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Aktivitas</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Harga Lama</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Harga Baru</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($daftar_riwayat_harga as $riwayat)
                                <tr class="hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $riwayat->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-sm font-medium text-gray-800">
                                            {{ $riwayat->pengubah?->name ?? 'Akun tidak tersedia' }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $riwayat->pengubah?->peran ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-sm font-medium text-gray-800">
                                            {{ $riwayat->nama_barang }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $riwayat->jenis_barang }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        @if ($riwayat->jenis_sewa === 'di_tempat')
                                            Di Tempat
                                        @elseif ($riwayat->jenis_sewa === 'dibawa_pulang')
                                            Dibawa Pulang
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($riwayat->aksi === 'ditambahkan')
                                            <span
                                                class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                                Ditambahkan
                                            </span>
                                        @elseif ($riwayat->aksi === 'diubah')
                                            <span
                                                class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                                Diubah
                                            </span>
                                        @elseif ($riwayat->aksi === 'dihapus')
                                            <span
                                                class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                                Dihapus
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                                {{ ucfirst($riwayat->aksi) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        @if ($riwayat->harga_lama !== null)
                                            Rp{{ number_format((float) $riwayat->harga_lama, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-800">
                                        @if ($riwayat->harga_baru !== null)
                                            Rp{{ number_format((float) $riwayat->harga_baru, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-10 text-center text-sm text-gray-500">
                                        Belum ada riwayat perubahan harga.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="border-t border-gray-200 px-5 py-3">
                    <p class="text-xs text-gray-500">
                        Menampilkan maksimal 50 riwayat perubahan harga terbaru.
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
