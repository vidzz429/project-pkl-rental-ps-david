<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Manajemen Kasir
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola akun dan status pengguna kasir aplikasi rental.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi Berhasil --}}
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi Error --}}
            @if (session('error'))
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div x-data="{ kataKunci: '' }" class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                {{-- Bagian Judul --}}
                <div
                    class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-base font-semibold text-gray-800">
                            Daftar Akun Kasir
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Kelola akun kasir yang dapat menggunakan aplikasi.
                        </p>
                    </div>

                    <a href="{{ route('admin.kasir.tambah') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>

                        Tambah Kasir
                    </a>

                </div>

                <div class="p-5">

                    {{-- Pencarian dan Total --}}
                    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <div class="w-full sm:max-w-sm">
                            <input type="text" x-model="kataKunci" placeholder="Cari nama atau email kasir..."
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <p class="text-sm text-gray-500">
                            Total:
                            <span class="font-semibold text-gray-800">
                                {{ $daftar_kasir->count() }} akun
                            </span>
                        </p>

                    </div>

                    {{-- Tabel Kasir --}}
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="w-full min-w-[850px] divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="w-14 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        No.
                                    </th>

                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Nama Kasir
                                    </th>

                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Email
                                    </th>

                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Status Akun
                                    </th>

                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Tanggal Dibuat
                                    </th>

                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">

                                @forelse ($daftar_kasir as $kasir)
                                    <tr data-cari="{{ strtolower($kasir->name . ' ' . $kasir->email) }}"
                                        x-show="$el.dataset.cari.includes(kataKunci.toLowerCase())"
                                        class="transition hover:bg-gray-50">

                                        {{-- Nomor --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-500">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- Nama Kasir --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm font-semibold text-gray-800">
                                            {{ $kasir->name }}
                                        </td>

                                        {{-- Email --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-600">
                                            {{ $kasir->email }}
                                        </td>

                                        {{-- Status Akun --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm">
                                            @if ($kasir->aktif)
                                                <span
                                                    class="inline-flex rounded-md bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Tanggal Dibuat --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-600">
                                            {{ $kasir->created_at?->format('d/m/Y') ?? '-' }}
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="whitespace-nowrap px-4 py-3.5">
                                            <div class="flex items-center justify-center gap-2">

                                                {{-- Tombol Ubah --}}
                                                <a href="{{ route('admin.kasir.ubah', $kasir->id) }}"
                                                    class="inline-flex items-center justify-center rounded-md border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">
                                                    Ubah
                                                </a>

                                                {{-- Tombol Aktif / Nonaktif --}}
                                                <form method="POST"
                                                    action="{{ route('admin.kasir.status', $kasir->id) }}"
                                                    onsubmit="return confirm('Yakin ingin mengubah status akun kasir ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="inline-flex items-center justify-center rounded-md border px-3 py-1.5 text-xs font-medium transition
                                                        {{ $kasir->aktif
                                                            ? 'border-red-200 text-red-600 hover:border-red-600 hover:bg-red-600 hover:text-white'
                                                            : 'border-green-200 text-green-600 hover:border-green-600 hover:bg-green-600 hover:text-white' }}">
                                                        {{ $kasir->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="px-4 py-10 text-center">
                                            <p class="text-sm font-medium text-gray-600">
                                                Belum ada akun kasir.
                                            </p>
                                            <p class="mt-1 text-xs text-gray-400">
                                                Tambahkan akun kasir untuk mulai mengelola pengguna.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse

                                {{-- Hasil Pencarian Tidak Ditemukan --}}
                                @if ($daftar_kasir->count() > 0)
                                    <tr x-show="
                                            kataKunci.trim() !== ''
                                            && ![...$el.parentElement.querySelectorAll('tr[data-cari]')]
                                                .some(baris => baris.dataset.cari.includes(kataKunci.toLowerCase()))
                                        "
                                        x-cloak>
                                        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                                            Akun kasir tidak ditemukan.
                                        </td>
                                    </tr>
                                @endif

                            </tbody>

                        </table>
                    </div>

                    {{-- Bagian Bawah --}}
                    <div class="mt-4 border-t border-gray-100 pt-4">
                        <p class="text-xs text-gray-500">
                            Jumlah akun kasir yang terdaftar:
                            <span class="font-semibold text-gray-700">
                                {{ $daftar_kasir->count() }} akun
                            </span>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>
