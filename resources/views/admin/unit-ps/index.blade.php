<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">RENTAL PLAYSTATION</p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Data PS
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Notifikasi -->
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tabel Data PS -->
            <div x-data="{ kataKunci: '' }" class="overflow-hidden rounded-xl bg-white shadow-sm">

                <!-- Bagian Atas Tabel -->
                <div
                    class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Daftar Unit PS
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Kelola data unit PlayStation yang dimiliki rental.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        <!-- Pencarian -->
                        <div class="relative">
                            <input type="text" x-model="kataKunci" placeholder="Cari kode atau jenis PS..."
                                class="w-full rounded-lg border-gray-300 py-2 pl-4 pr-4 text-sm focus:border-blue-500 focus:ring-blue-500 sm:w-64">
                        </div>

                        <!-- Tombol Tambah -->
                        <a href="{{ route('admin.unit-ps.tambah') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>

                            Tambah Unit PS
                        </a>
                    </div>
                </div>

                <!-- Isi Tabel -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-[#080D35] text-xs uppercase text-white">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Kode PS</th>
                                <th class="px-6 py-4">Jenis PS</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Tanggal Ditambahkan</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($daftar_ps as $unitPs)
                                <tr data-cari="{{ strtolower($unitPs->kode_ps . ' ' . $unitPs->jenis_ps . ' ' . $unitPs->status) }}"
                                    x-show="$el.dataset.cari.includes(kataKunci.toLowerCase())"
                                    class="transition hover:bg-blue-50/50">

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-gray-800">
                                        {{ $unitPs->kode_ps }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $unitPs->jenis_ps }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($unitPs->status === 'tersedia')
                                            <span
                                                class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Tersedia
                                            </span>
                                        @elseif ($unitPs->status === 'disewa')
                                            <span
                                                class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                                Disewa
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                                Perbaikan
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                        {{ $unitPs->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        @if ($unitPs->status !== 'disewa')
                                            <a href="{{ route('admin.unit-ps.ubah', $unitPs->id) }}"
                                                class="inline-flex items-center rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-600 hover:text-white">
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
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <p class="font-medium text-gray-700">
                                            Belum ada data PS.
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Silakan tambahkan unit PS terlebih dahulu.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- Bagian Bawah -->
                <div class="border-t border-gray-200 px-6 py-4">
                    <p class="text-sm text-gray-500">
                        Total unit PS:
                        <span class="font-semibold text-gray-800">
                            {{ $daftar_ps->count() }} unit
                        </span>
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
