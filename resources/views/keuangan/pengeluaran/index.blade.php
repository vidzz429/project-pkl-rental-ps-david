
<x-app-layout>

    @php
        // Tanggal periode
        $hariIni = now()->toDateString();
        $tujuhHariMulai = now()->copy()->subDays(6)->toDateString();
        $tigaPuluhHariMulai = now()->copy()->subDays(29)->toDateString();

        $bulanIniMulai = now()->copy()->startOfMonth()->toDateString();
        $bulanLaluMulai = now()->copy()->subMonth()->startOfMonth()->toDateString();
        $bulanLaluAkhir = now()->copy()->startOfMonth()->subDay()->toDateString();

        // Periode yang dipilih
        $periodeDipilih = request('periode');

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

        // Format Rupiah
        $formatRupiah = fn($nilai) => 'Rp' . number_format((float) ($nilai ?? 0), 0, ',', '.');

        // Format tanggal Bahasa Indonesia
        $formatTanggal = fn($tanggal) => $tanggal
            ? \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y')
            : '-';
    @endphp

    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-semibold text-slate-800">
                    Pengeluaran
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Catatan pengeluaran operasional rental PS.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">

                {{-- Lihat Pendapatan --}}
                <a href="{{ route($prefix . '.keuangan.pendapatan.index', [
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_akhir' => $tanggalAkhir,
                ]) }}"
                    class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    Lihat Pendapatan
                </a>

                {{-- Tambah Pengeluaran hanya Admin --}}
                @if ($prefix === 'admin')
                    <a href="{{ route('admin.keuangan.pengeluaran.tambah') }}"
                        class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        + Tambah Pengeluaran
                    </a>
                @endif

            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-7">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-rose-200 bg-rose-50 p-4">
                    <p class="mb-2 text-sm font-semibold text-rose-700">
                        Terjadi kesalahan:
                    </p>

                    <ul class="list-disc space-y-1 pl-5 text-sm text-rose-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- RINGKASAN PERIODE --}}
            <section class="space-y-4">

                <div>
                    <h3 class="text-base font-semibold text-slate-900">
                        Ringkasan Periode
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Rekap pendapatan dan pengeluaran sesuai periode terpilih.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                    {{-- TOTAL PENDAPATAN --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Total Pendapatan
                        </p>

                        <p class="mt-3 text-2xl font-semibold text-slate-900">
                            {{ $formatRupiah($ringkasan['total']) }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Penyewaan dan denda yang sudah lunas.
                        </p>
                    </div>

                    {{-- TOTAL PENGELUARAN --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Total Pengeluaran
                        </p>

                        <p class="mt-3 text-2xl font-semibold text-rose-700">
                            {{ $formatRupiah($totalPengeluaran) }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Total biaya operasional usaha.
                        </p>
                    </div>

                    {{-- PENDAPATAN BERSIH --}}
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-500">
                            Pendapatan Bersih
                        </p>

                        <p class="mt-3 text-2xl font-semibold {{ $saldo >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                            {{ $formatRupiah($saldo) }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Pendapatan dikurangi pengeluaran.
                        </p>
                    </div>

                </div>
            </section>

            {{-- FILTER PENGELUARAN --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">

                <div class="border-b border-slate-200 p-5">
                    <h3 class="text-base font-semibold text-slate-900">
                        Filter Pengeluaran
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Pilih periode pengeluaran yang ingin dilihat.
                    </p>
                </div>

                <div class="space-y-5 p-5">

                    {{-- PILIHAN PERIODE CEPAT --}}
                    <div>
                        <p class="mb-3 text-sm font-medium text-slate-700">
                            Pilih Periode
                        </p>

                        <div class="flex flex-wrap gap-2">

                            {{-- HARI INI --}}
                            <a href="{{ route($prefix . '.keuangan.pengeluaran.index', [
                                'tanggal_mulai' => $hariIni,
                                'tanggal_akhir' => $hariIni,
                                'periode' => 'hari_ini',
                            ]) }}"
                                @class([
                                    'rounded-lg border px-3 py-2 text-sm font-medium transition',
                                    'border-blue-600 bg-blue-600 text-white' => $periodeHariIni,
                                    'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' => !$periodeHariIni,
                                ])>
                                Hari Ini
                            </a>

                            {{-- 7 HARI --}}
                            <a href="{{ route($prefix . '.keuangan.pengeluaran.index', [
                                'tanggal_mulai' => $tujuhHariMulai,
                                'tanggal_akhir' => $hariIni,
                                'periode' => 'tujuh_hari',
                            ]) }}"
                                @class([
                                    'rounded-lg border px-3 py-2 text-sm font-medium transition',
                                    'border-blue-600 bg-blue-600 text-white' => $periodeTujuhHari,
                                    'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' => !$periodeTujuhHari,
                                ])>
                                7 Hari Terakhir
                            </a>

                            {{-- 30 HARI --}}
                            <a href="{{ route($prefix . '.keuangan.pengeluaran.index', [
                                'tanggal_mulai' => $tigaPuluhHariMulai,
                                'tanggal_akhir' => $hariIni,
                                'periode' => 'tiga_puluh_hari',
                            ]) }}"
                                @class([
                                    'rounded-lg border px-3 py-2 text-sm font-medium transition',
                                    'border-blue-600 bg-blue-600 text-white' => $periodeTigaPuluhHari,
                                    'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' => !$periodeTigaPuluhHari,
                                ])>
                                30 Hari Terakhir
                            </a>

                            {{-- BULAN INI --}}
                            <a href="{{ route($prefix . '.keuangan.pengeluaran.index', [
                                'tanggal_mulai' => $bulanIniMulai,
                                'tanggal_akhir' => $hariIni,
                                'periode' => 'bulan_ini',
                            ]) }}"
                                @class([
                                    'rounded-lg border px-3 py-2 text-sm font-medium transition',
                                    'border-blue-600 bg-blue-600 text-white' => $periodeBulanIni,
                                    'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' => !$periodeBulanIni,
                                ])>
                                Bulan Ini
                            </a>

                            {{-- BULAN LALU --}}
                            <a href="{{ route($prefix . '.keuangan.pengeluaran.index', [
                                'tanggal_mulai' => $bulanLaluMulai,
                                'tanggal_akhir' => $bulanLaluAkhir,
                                'periode' => 'bulan_lalu',
                            ]) }}"
                                @class([
                                    'rounded-lg border px-3 py-2 text-sm font-medium transition',
                                    'border-blue-600 bg-blue-600 text-white' => $periodeBulanLalu,
                                    'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' => !$periodeBulanLalu,
                                ])>
                                Bulan Lalu
                            </a>

                        </div>
                    </div>

                    {{-- FILTER TANGGAL MANUAL --}}
                    <form method="GET" action="{{ route($prefix . '.keuangan.pengeluaran.index') }}"
                        class="grid grid-cols-1 items-end gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2 lg:grid-cols-3">

                        <div>
                            <label for="tanggal_mulai" class="mb-2 block text-sm font-medium text-slate-700">
                                Dari Tanggal
                            </label>

                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="tanggal_akhir" class="mb-2 block text-sm font-medium text-slate-700">
                                Sampai Tanggal
                            </label>

                            <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                                min="{{ $tanggalMulai }}"
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                class="flex-1 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                Terapkan
                            </button>

                            <a href="{{ route($prefix . '.keuangan.pengeluaran.index') }}"
                                class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                Reset
                            </a>
                        </div>

                    </form>

                    {{-- PERIODE AKTIF --}}
                    <div class="rounded-lg bg-slate-50 px-4 py-3">
                        <p class="text-xs text-slate-500">
                            Periode laporan:

                            <span class="font-semibold text-slate-700">
                                {{ $formatTanggal($tanggalMulai) }}
                                sampai
                                {{ $formatTanggal($tanggalAkhir) }}
                            </span>
                        </p>
                    </div>

                </div>
            </section>

            {{-- RIWAYAT PENGELUARAN --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">

                <div
                    class="flex flex-col gap-2 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-base font-semibold text-slate-900">
                            Riwayat Pengeluaran
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Daftar biaya operasional yang telah dicatat.
                        </p>
                    </div>

                    <span class="text-sm text-slate-500">
                        {{ $daftarPengeluaran->count() }} data
                    </span>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1100px] table-fixed text-left text-sm">

                        {{-- LEBAR KOLOM --}}
                        <colgroup>
                            <col style="width: 55px">
                            <col style="width: 135px">
                            <col style="width: 140px">
                            <col>
                            <col style="width: 155px">
                            <col style="width: 145px">
                            <col style="width: 165px">
                            <col style="width: 140px">
                        </colgroup>

                        {{-- HEADER TABEL --}}
                        <thead class="bg-slate-50 text-xs font-semibold text-slate-600">
                            <tr>
                                <th class="px-4 py-3">No.</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Keterangan</th>
                                <th class="px-4 py-3">Metode Pembayaran</th>
                                <th class="px-4 py-3">Petugas</th>
                                <th class="px-4 py-3 text-right">Jumlah</th>
                                <th class="px-4 py-3 text-center">Bukti</th>
                            </tr>
                        </thead>

                        {{-- ISI TABEL --}}
                        <tbody class="divide-y divide-slate-100">

                            @forelse ($daftarPengeluaran as $index => $pengeluaran)

                                @php
                                    $pencatat = $pengeluaran->pencatat;

                                    $namaPeranPetugas = match ($pencatat?->peran) {
                                        'cashier' => 'Kasir',
                                        'admin' => 'Admin',
                                        'owner' => 'Owner',
                                        default => null,
                                    };
                                @endphp

                                <tr class="transition-colors hover:bg-slate-50">

                                    {{-- NOMOR --}}
                                    <td class="px-4 py-4 text-slate-500">
                                        {{ $index + 1 }}
                                    </td>

                                    {{-- TANGGAL --}}
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-700">
                                        {{ $formatTanggal($pengeluaran->tanggal_pengeluaran) }}
                                    </td>

                                    {{-- KATEGORI --}}
                                    <td class="break-words px-4 py-4 font-medium text-slate-800">
                                        {{ $pengeluaran->kategori }}
                                    </td>

                                    {{-- KETERANGAN --}}
                                    <td class="break-words px-4 py-4 text-slate-600">
                                        {{ $pengeluaran->keterangan }}
                                    </td>

                                    {{-- METODE PEMBAYARAN --}}
                                    <td class="whitespace-nowrap px-4 py-4">

                                        @if ($pengeluaran->metode_pembayaran === 'cash')
                                            <span
                                                class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                                Tunai
                                            </span>
                                        @elseif ($pengeluaran->metode_pembayaran === 'qris')
                                            <span
                                                class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                QRIS
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif

                                    </td>

                                    {{-- PETUGAS --}}
                                    <td class="break-words px-4 py-4">

                                        @if ($pencatat)
                                            <p class="font-medium text-slate-800">
                                                {{ $pencatat->name }}
                                            </p>

                                            @if ($namaPeranPetugas)
                                                <p class="mt-1 text-xs text-slate-500">
                                                    {{ $namaPeranPetugas }}
                                                </p>
                                            @endif
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif

                                    </td>

                                    {{-- JUMLAH --}}
                                    <td class="whitespace-nowrap px-4 py-4 text-right font-semibold text-slate-800">
                                        {{ $formatRupiah($pengeluaran->jumlah) }}
                                    </td>

                                    {{-- BUKTI --}}
                                    <td class="px-4 py-4 text-center">

                                        @if ($pengeluaran->bukti_pembayaran)
                                            <a href="{{ route('pengeluaran.bukti.lihat', $pengeluaran->id) }}"
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                                Lihat Bukti
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-400">
                                                Tidak Ada
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center">
                                        <p class="text-sm font-medium text-slate-700">
                                            Belum Ada Pengeluaran
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Tidak ada pengeluaran pada periode ini.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        {{-- TOTAL PENGELUARAN DI SISI PALING KIRI --}}
                        @if ($daftarPengeluaran->isNotEmpty())
                            <tfoot class="border-t-2 border-slate-200 bg-slate-50">
                                <tr>
                                    <td colspan="8" class="px-4 py-2.5">
                                        <div class="flex items-center justify-start gap-3 text-xs">
                                            <span class="font-semibold text-slate-700">
                                                Total Pengeluaran
                                            </span>

                                            <span class="font-bold text-slate-900">
                                                {{ $formatRupiah($totalPengeluaran) }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            </tfoot>
                        @endif

                    </table>

                </div>

                {{-- JUMLAH DATA --}}
                <div class="border-t border-slate-200 px-5 py-3">
                    <p class="text-xs text-slate-500">
                        Jumlah data:

                        <span class="font-semibold text-sm text-slate-700">
                            {{ $daftarPengeluaran->count() }} pengeluaran
                        </span>
                    </p>
                </div>

            </section>

        </div>
    </div>

</x-app-layout>
