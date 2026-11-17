<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">RENTAL PLAYSTATION</p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Manajemen Kasir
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

            <!-- Daftar Kasir -->
            <div x-data="{ kataKunci: '' }" class="overflow-hidden rounded-xl bg-white shadow-sm">

                <!-- Bagian Atas -->
                <div
                    class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Daftar Akun Kasir
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Kelola akun kasir yang dapat menggunakan aplikasi.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        <!-- Pencarian -->
                        <input type="text" x-model="kataKunci" placeholder="Cari nama atau email..."
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 sm:w-64">

                        <!-- Tambah Kasir -->
                        <a href="{{ route('admin.kasir.tambah') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>

                            Tambah Kasir
                        </a>
                    </div>
                </div>

                <!-- Tabel -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-[#080D35] text-xs uppercase text-white">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Nama Kasir</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Status Akun</th>
                                <th class="px-6 py-4">Tanggal Dibuat</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($daftar_kasir as $kasir)
                                <tr data-cari="{{ strtolower($kasir->name . ' ' . $kasir->email) }}"
                                    x-show="$el.dataset.cari.includes(kataKunci.toLowerCase())"
                                    class="transition hover:bg-blue-50/50">

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-800">
                                        {{ $kasir->name }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                        {{ $kasir->email }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($kasir->aktif)
                                            <span
                                                class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                        {{ $kasir->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <!-- Ubah -->
                                            <a href="{{ route('admin.kasir.ubah', $kasir->id) }}"
                                                class="rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-600 hover:text-white">
                                                Ubah
                                            </a>

                                            <!-- Aktif / Nonaktif -->
                                            <form method="POST" action="{{ route('admin.kasir.status', $kasir->id) }}"
                                                onsubmit="return confirm('Yakin ingin mengubah status akun kasir ini?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="rounded-md border px-3 py-1.5 text-xs font-medium transition
                                                    {{ $kasir->aktif
                                                        ? 'border-red-200 text-red-600 hover:bg-red-600 hover:text-white'
                                                        : 'border-green-200 text-green-600 hover:bg-green-600 hover:text-white' }}">

                                                    {{ $kasir->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <p class="font-medium text-gray-700">
                                            Belum ada akun kasir.
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Silakan tambahkan akun kasir terlebih dahulu.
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
                        Total akun kasir:
                        <span class="font-semibold text-gray-800">
                            {{ $daftar_kasir->count() }} akun
                        </span>
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
