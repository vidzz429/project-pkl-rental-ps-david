<x-app-layout>
    @php
        $hariIni = now()->toDateString();
        $tujuhHariMulai = now()->copy()->subDays(6)->toDateString();
        $tigaPuluhHariMulai = now()->copy()->subDays(29)->toDateString();
        $bulanIniMulai = now()->startOfMonth()->toDateString();
        $bulanLaluMulai = now()->copy()->subMonth()->startOfMonth()->toDateString();
        $bulanLaluAkhir = now()->copy()->startOfMonth()->subDay()->toDateString();

        // Penanda tombol periode yang dipilih.
        $periodeDipilih = request('periode');

        // Jika periode dikirim melalui URL, gunakan pilihan tersebut.
        // Jika tidak, cocokkan berdasarkan tanggal dengan prioritas Hari Ini.
        $periodeHariIni =
            $periodeDipilih !== null
                ? $periodeDipilih === 'hari_ini'
                : $tanggalMulai === $hariIni && $tanggalAkhir === $hariIni;

        $periodeTujuhHari =
            $periodeDipilih !== null
                ? $periodeDipilih === 'tujuh_hari'
                : $tanggalMulai === $tujuhHariMulai && $tanggalAkhir === $hariIni;

        $periodeTigaPuluhHari =
            $periodeDipilih !== null
                ? $periodeDipilih === 'tiga_puluh_hari'
                : $tanggalMulai === $tigaPuluhHariMulai && $tanggalAkhir === $hariIni;

        $periodeBulanIni =
            $periodeDipilih !== null
                ? $periodeDipilih === 'bulan_ini'
                : !$periodeHariIni && $tanggalMulai === $bulanIniMulai && $tanggalAkhir === $hariIni;

        $periodeBulanLalu =
            $periodeDipilih !== null
                ? $periodeDipilih === 'bulan_lalu'
                : $tanggalMulai === $bulanLaluMulai && $tanggalAkhir === $bulanLaluAkhir;
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Pendapatan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Laporan pemasukan rental PS.
                </p>
            </div>

            <a href="{{ route($prefix . '.keuangan.pengeluaran.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Lihat Pengeluaran
            </a>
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

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                    <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Filter Periode --}}
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Filter Pendapatan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Pilih periode pendapatan yang ingin dilihat.
                    </p>
                </div>

                <div class="space-y-5 p-5">

                    {{-- Pilihan Periode Cepat --}}
                    <div class="flex flex-wrap gap-2">

                        {{-- Hari Ini --}}
                        <a href="{{ route($prefix . '.keuangan.pendapatan.index', [
                            'tanggal_mulai' => $hariIni,
                            'tanggal_akhir' => $hariIni,
                            'jenis' => $filterJenis,
                            'periode' => 'hari_ini',
                        ]) }}"
                            @class([
                                'rounded-lg border px-3 py-2 text-sm font-medium',
                                'border-blue-600 bg-blue-600 text-white' => $periodeHariIni,
                                'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' => !$periodeHariIni,
                            ])>
                            Hari Ini
                        </a>

                        {{-- 7 Hari --}}
                        <a href="{{ route($prefix . '.keuangan.pendapatan.index', [
                            'tanggal_mulai' => $tujuhHariMulai,
                            'tanggal_akhir' => $hariIni,
                            'jenis' => $filterJenis,
                            'periode' => 'tujuh_hari',
                        ]) }}"
                            @class([
                                'rounded-lg border px-3 py-2 text-sm font-medium',
                                'border-blue-600 bg-blue-600 text-white' => $periodeTujuhHari,
                                'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' => !$periodeTujuhHari,
                            ])>
                            7 Hari
                        </a>

                        {{-- 30 Hari --}}
                        <a href="{{ route($prefix . '.keuangan.pendapatan.index', [
                            'tanggal_mulai' => $tigaPuluhHariMulai,
                            'tanggal_akhir' => $hariIni,
                            'jenis' => $filterJenis,
                            'periode' => 'tiga_puluh_hari',
                        ]) }}"
                            @class([
                                'rounded-lg border px-3 py-2 text-sm font-medium',
                                'border-blue-600 bg-blue-600 text-white' => $periodeTigaPuluhHari,
                                'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' => !$periodeTigaPuluhHari,
                            ])>
                            30 Hari
                        </a>

                        {{-- Bulan Ini --}}
                        <a href="{{ route($prefix . '.keuangan.pendapatan.index', [
                            'tanggal_mulai' => $bulanIniMulai,
                            'tanggal_akhir' => $hariIni,
                            'jenis' => $filterJenis,
                            'periode' => 'bulan_ini',
                        ]) }}"
                            @class([
                                'rounded-lg border px-3 py-2 text-sm font-medium',
                                'border-blue-600 bg-blue-600 text-white' => $periodeBulanIni,
                                'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' => !$periodeBulanIni,
                            ])>
                            Bulan Ini
                        </a>

                        {{-- Bulan Lalu --}}
                        <a href="{{ route($prefix . '.keuangan.pendapatan.index', [
                            'tanggal_mulai' => $bulanLaluMulai,
                            'tanggal_akhir' => $bulanLaluAkhir,
                            'jenis' => $filterJenis,
                            'periode' => 'bulan_lalu',
                        ]) }}"
                            @class([
                                'rounded-lg border px-3 py-2 text-sm font-medium',
                                'border-blue-600 bg-blue-600 text-white' => $periodeBulanLalu,
                                'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' => !$periodeBulanLalu,
                            ])>
                            Bulan Lalu
                        </a>

                    </div>

                    {{-- Filter Tanggal --}}
                    <form method="GET" action="{{ route($prefix . '.keuangan.pendapatan.index') }}"
                        class="grid grid-cols-1 items-end gap-4 border-t border-gray-100 pt-5 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label for="tanggal_mulai" class="mb-2 block text-sm font-medium text-gray-700">
                                Dari Tanggal
                            </label>

                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="tanggal_akhir" class="mb-2 block text-sm font-medium text-gray-700">
                                Sampai Tanggal
                            </label>

                            <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="jenis" class="mb-2 block text-sm font-medium text-gray-700">
                                Jenis Riwayat
                            </label>

                            <select id="jenis" name="jenis"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="semua" @selected($filterJenis === 'semua')>
                                    Semua Pendapatan
                                </option>
                                <option value="di_tempat" @selected($filterJenis === 'di_tempat')>
                                    Sewa Di Tempat
                                </option>
                                <option value="dibawa_pulang" @selected($filterJenis === 'dibawa_pulang')>
                                    Sewa Dibawa Pulang
                                </option>
                                <option value="denda" @selected($filterJenis === 'denda')>
                                    Denda
                                </option>
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                class="flex-1 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                                Terapkan
                            </button>

                            <a href="{{ route($prefix . '.keuangan.pendapatan.index') }}"
                                class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Reset
                            </a>
                        </div>
                    </form>

                </div>
            </section>

            {{-- Ringkasan --}}
            <section>
                <div class="mb-4">
                    <h3 class="text-base font-semibold text-gray-800">
                        Ringkasan Periode
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Rekap pemasukan dan pengeluaran sesuai periode terpilih.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Total Pendapatan
                        </p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800">
                            Rp{{ number_format($ringkasan['total'], 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Total Pengeluaran
                        </p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800">
                            Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Pendapatan Bersih
                        </p>
                        <p class="mt-2 text-2xl font-semibold {{ $saldo >= 0 ? 'text-green-700' : 'text-red-700' }}">
                            Rp{{ number_format($saldo, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Pendapatan dikurangi pengeluaran.
                        </p>
                    </div>

                </div>

                {{-- Rincian Pendapatan --}}
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Sewa Di Tempat
                        </p>
                        <p class="mt-2 text-lg font-semibold text-gray-800">
                            Rp{{ number_format($ringkasan['di_tempat'], 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Sewa Dibawa Pulang
                        </p>
                        <p class="mt-2 text-lg font-semibold text-gray-800">
                            Rp{{ number_format($ringkasan['dibawa_pulang'], 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <p class="text-sm text-gray-500">
                            Pendapatan Denda
                        </p>
                        <p class="mt-2 text-lg font-semibold text-gray-800">
                            Rp{{ number_format($ringkasan['denda'], 0, ',', '.') }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- Grafik --}}
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Grafik Pendapatan dan Pengeluaran
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Perbandingan pemasukan dan pengeluaran berdasarkan tanggal.
                    </p>
                </div>

                <div class="p-5">
                    <div class="relative h-80 w-full">
                        <canvas id="grafikKeuangan" data-grafik='@json($grafikKeuangan)'></canvas>
                    </div>
                </div>

            </section>

            {{-- Riwayat Pendapatan --}}
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Riwayat Pendapatan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Daftar transaksi penyewaan dan pembayaran denda.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">No.</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jenis</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Kode Transaksi</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Pelanggan</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Metode</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Petugas</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600">Jumlah</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($daftarPendapatan as $index => $baris)
                                <tr class="hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        {{ $baris['tanggal']?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm">
                                        @if ($baris['jenis'] === 'di_tempat')
                                            <span
                                                class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                                Di Tempat
                                            </span>
                                        @elseif ($baris['jenis'] === 'dibawa_pulang')
                                            <span
                                                class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                                                Dibawa Pulang
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-orange-50 px-3 py-1 text-xs font-medium text-orange-700">
                                                Denda
                                            </span>
                                        @endif

                                        <p class="mt-2 text-xs text-gray-500">
                                            {{ $baris['keterangan'] }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-700">
                                        {{ $baris['kode'] }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $baris['pelanggan'] }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $baris['metode'] }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $baris['petugas'] }}
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-gray-800">
                                        Rp{{ number_format($baris['jumlah'], 0, ',', '.') }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-10 text-center">
                                        <p class="text-sm font-medium text-gray-700">
                                            Belum Ada Pendapatan
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Belum ada transaksi pada periode yang dipilih.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="border-t border-gray-200 px-5 py-3">
                    <p class="text-sm text-gray-500">
                        Jumlah data:
                        <span class="font-semibold text-gray-800">
                            {{ $daftarPendapatan->count() }} transaksi
                        </span>
                    </p>
                </div>

            </section>

        </div>
    </div>
</x-app-layout>
