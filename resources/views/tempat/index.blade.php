@php
    $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';

    $daftar_tempat = $daftar_tempat ?? ($daftarTempat ?? collect());

    $jumlahTempat = $daftar_tempat->count();
    $jumlahAktif = $daftar_tempat->where('status', 'aktif')->count();
    $jumlahNonaktif = $daftar_tempat->where('status', 'nonaktif')->count();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Data Tempat
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola tempat penyewaan PS dan TV.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-xl border border-gray-200 bg-white p-5">
                    <p class="text-sm text-gray-500">Jumlah Tempat</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-800">
                        {{ $jumlahTempat }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5">
                    <p class="text-sm text-gray-500">Tempat Aktif</p>
                    <p class="mt-2 text-2xl font-semibold text-green-600">
                        {{ $jumlahAktif }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5">
                    <p class="text-sm text-gray-500">Tempat Nonaktif</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-600">
                        {{ $jumlahNonaktif }}
                    </p>
                </div>

            </div>

            {{-- Daftar Tempat --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div
                    class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-800">
                            Daftar Tempat
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Daftar seluruh tempat penyewaan.
                        </p>
                    </div>

                    <a href="{{ route($prefix . '.tempat.tambah') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        + Tambah Tempat
                    </a>
                </div>

                @if ($daftar_tempat->isEmpty())
                    <div class="px-5 py-14 text-center">
                        <p class="font-medium text-gray-700">
                            Belum ada Tempat.
                        </p>
                        <p class="mt-1 text-sm text-gray-500">
                            Tambahkan Tempat untuk mulai mengatur pasangan PS dan TV.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Tempat
                                    </th>
                                    <th
                                        class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Unit PS
                                    </th>
                                    <th
                                        class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Unit TV
                                    </th>
                                    <th
                                        class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Status
                                    </th>
                                    <th
                                        class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Tindakan
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($daftar_tempat as $tempat)
                                    @php
                                        $ps = $tempat->unitPs;
                                        $tv = $tempat->unitTv;

                                        $statusTempat = $tempat->status ?? 'aktif';

                                        $sedangDigunakan = $ps?->status === 'disewa' || $tv?->status === 'disewa';

                                        $siapDiaktifkan =
                                            $ps &&
                                            $tv &&
                                            $ps->status === 'tersedia' &&
                                            $tv->status === 'tersedia' &&
                                            $ps->penempatan === 'di_tempat' &&
                                            $tv->penempatan === 'di_tempat';
                                    @endphp

                                    <tr class="hover:bg-gray-50">

                                        {{-- Identitas Tempat --}}
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <p class="font-semibold text-gray-800">
                                                {{ $tempat->nama_tempat }}
                                            </p>
                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ $tempat->kode_tempat }}
                                            </p>
                                        </td>

                                        {{-- Unit PS --}}
                                        <td class="px-5 py-4">
                                            @if ($ps)
                                                <p class="text-sm font-medium text-gray-800">
                                                    {{ $ps->kode_ps }}
                                                </p>
                                                <p class="mt-1 text-xs text-gray-500">
                                                    {{ $ps->jenis_ps }}
                                                </p>
                                                <p class="mt-1 text-xs text-gray-500">
                                                    Status:
                                                    {{ $ps->status === 'tersedia' ? 'Tersedia' : ($ps->status === 'disewa' ? 'Disewa' : ($ps->status === 'perbaikan' ? 'Perbaikan' : 'Nonaktif')) }}
                                                </p>
                                            @else
                                                <span class="text-sm text-gray-400">
                                                    Belum dipasangkan
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Unit TV --}}
                                        <td class="px-5 py-4">
                                            @if ($tv)
                                                <p class="text-sm font-medium text-gray-800">
                                                    {{ $tv->kode_tv }}
                                                </p>
                                                <p class="mt-1 text-xs text-gray-500">
                                                    {{ $tv->merek_tv }}
                                                    @if ($tv->ukuran_inci)
                                                        · {{ $tv->ukuran_inci }} inci
                                                    @endif
                                                </p>
                                                <p class="mt-1 text-xs text-gray-500">
                                                    Status:
                                                    {{ $tv->status === 'tersedia' ? 'Tersedia' : ($tv->status === 'disewa' ? 'Disewa' : ($tv->status === 'perbaikan' ? 'Perbaikan' : 'Nonaktif')) }}
                                                </p>
                                            @else
                                                <span class="text-sm text-gray-400">
                                                    Belum dipasangkan
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Status Tempat --}}
                                        <td class="whitespace-nowrap px-5 py-4">
                                            @if ($statusTempat === 'aktif')
                                                <span
                                                    class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @endif

                                            @if ($sedangDigunakan)
                                                <p class="mt-2 text-xs text-orange-600">
                                                    Sedang digunakan
                                                </p>
                                            @endif
                                        </td>

                                        {{-- Tindakan --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            <div class="flex flex-wrap items-center justify-end gap-2">

                                                @if ($sedangDigunakan)
                                                    <span class="text-xs text-gray-400">
                                                        Tidak dapat diubah saat disewa
                                                    </span>
                                                @else
                                                    <a href="{{ route($prefix . '.tempat.ubah', $tempat->id) }}"
                                                        class="rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                                        {{ $statusTempat === 'nonaktif' ? 'Pasangkan Unit' : 'Ubah' }}
                                                    </a>

                                                    @if ($statusTempat === 'aktif')
                                                        <form
                                                            action="{{ route($prefix . '.tempat.status', $tempat->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Nonaktifkan Tempat ini? Unit PS dan TV akan dilepas dari Tempat.');">
                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit"
                                                                class="rounded-lg border border-red-200 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                                                Nonaktifkan
                                                            </button>
                                                        </form>
                                                    @elseif ($siapDiaktifkan)
                                                        <form
                                                            action="{{ route($prefix . '.tempat.status', $tempat->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Aktifkan kembali Tempat ini?');">
                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit"
                                                                class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-blue-700">
                                                                Aktifkan
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-xs text-gray-400">
                                                            Pasangkan PS dan TV untuk mengaktifkan
                                                        </span>
                                                    @endif
                                                @endif

                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
