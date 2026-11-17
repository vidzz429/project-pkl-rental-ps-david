<x-app-layout>
    <x-slot name="header">
        <p class="text-sm font-medium text-blue-600">
            RENTAL PLAYSTATION
        </p>
        <h2 class="mt-1 text-xl font-semibold text-gray-800">
            Pengaturan Harga Sewa
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div x-data="{ kataKunci: ''}"
            class="overflow-hidden rounded-xl bg-white shadow-sm">
            {{-- notif --}}

            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- daftar harga --}}
            <div class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Daftar Harga Sewa
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Atur tarif penyewaan PS
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    {{-- pencarian --}}
                    <input type="text" name="cari" id="cari"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 sm:w-64"
                        x-model="kataKunci" placeholder="Cari jenis sewa..">

                    {{-- tambah harga --}}
                    <a href="{{ route('owner.harga-sewa.tambah') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Harga
                    </a>
                </div>
            </div>
            {{-- tabel harga --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-white bg-[#080D35]">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Jenis Sewa</th>
                            <th class="px-6 py-4">Pilihan Unit</th>
                            <th class="px-6 py-4">Tarif</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($daftar_harga as $hargaSewa)
                            <tr data-cari="{{ strtolower($hargaSewa->jenis_sewa . ' ' . $hargaSewa->jenis_ps) }}"
                                x-show="$el.dataset.cari.includes(kataKunci.toLowerCase())"
                                class="transition hover:bg-blue-50/50">

                                <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                    {{ $hargaSewa->jenis_sewa === 'di_tempat' ? 'Sewa Di Tempat' : 'Dibawa Pulang' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-800">
                                    @if ($hargaSewa->jenis_sewa === 'di_tempat')
                                        {{ $hargaSewa->jenis_ps }}
                                    @else
                                        {{ $hargaSewa->jenis_ps }}
                                        {{ $hargaSewa->dengan_tv ? '+ TV' : 'Saja' }}
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-800">
                                    Rp{{ number_format($hargaSewa->harga, 0, ',', '.') }}
                                    <span class="text-gray-500">
                                        /{{ $hargaSewa->jenis_sewa === 'di_tempat' ? 'jam' : 'hari' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <a href="{{ route('owner.harga-sewa.ubah', $hargaSewa->id) }}"
                                        class="inline-flex items-center rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-600 hover:text-white">
                                        Ubah
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-6 py-12 text-center" colspan="5">
                                    <p class="font-medium text-gray-700">
                                        Belum ada harga sewa.
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Silahkan tambahkan harga sewa terlebih dahulu.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- bagian bawah --}}
            <div class="border-t border-gray-200 px-6 py-4">
                <p class="text-sm text-gray-500">
                    Total jenis harga:
                </p>
                <span class="font-semibold text-gray-800">
                    {{ $daftar_harga->count() }} jenis
                </span>
            </div>  
            </div>
        </div>
    </div>
</x-app-layout>
