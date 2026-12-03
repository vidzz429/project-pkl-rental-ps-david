<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">
                    Detail Penyewaan
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Informasi lengkap transaksi dan dokumentasi pelanggan.
                </p>
            </div>

            <a href="{{ route(auth()->user()->peran . '.penyewaan.index') }}"
                class="inline-flex w-fit items-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                Kembali ke Riwayat
            </a>
        </div>
    </x-slot>

    @php
        $jenisSewa = $penyewaan->jenis_sewa === 'di_tempat' ? 'Di Tempat' : 'Dibawa Pulang';

        $statusSewa = $penyewaan->status_penyewaan === 'berjalan' ? 'Berjalan' : 'Selesai';

        $statusDenda =
            [
                'tidak_ada' => 'Tidak Ada Denda',
                'belum_dibayar' => 'Belum Dibayar',
                'lunas' => 'Lunas',
            ][$penyewaan->status_denda] ?? '-';

        $statusKtp =
            [
                'tidak_diperlukan' => 'Tidak Diperlukan',
                'ditahan' => 'Ditahan',
                'dikembalikan' => 'Dikembalikan',
            ][$penyewaan->status_ktp] ?? '-';

        $metodePembayaran =
            [
                'cash' => 'Tunai',
                'qris' => 'QRIS',
            ][$penyewaan->metode_pembayaran] ?? '-';

        $metodeDenda =
            [
                'cash' => 'Tunai',
                'qris' => 'QRIS',
            ][$penyewaan->metode_pembayaran_denda] ?? '-';

        $barangBermasalah = is_array($penyewaan->barang_bermasalah) ? $penyewaan->barang_bermasalah : [];

        $dokumentasi = $penyewaan->dokumentasi;

        $dokumenKtp = $dokumentasi->where('jenis_dokumentasi', 'ktp');
        $fotoSebelum = $dokumentasi->where('jenis_dokumentasi', 'foto_sebelum');
        $fotoSesudah = $dokumentasi->where('jenis_dokumentasi', 'foto_sesudah');

        $formatRupiah = function ($nilai) {
            return 'Rp' . number_format((float) ($nilai ?? 0), 0, ',', '.');
        };

        $formatTanggal = function ($tanggal) {
            return $tanggal ? $tanggal->locale('id')->translatedFormat('d F Y, H:i') : '-';
        };

        $kodePs = $penyewaan->kode_ps_saat_sewa ?? ($penyewaan->unitPs?->kode_ps ?? '-');

        $kodeTv = $penyewaan->kode_tv_saat_sewa ?? $penyewaan->unitTv?->kode_tv;

        $kodeTempat = $penyewaan->kode_tempat_saat_sewa ?? $penyewaan->tempat?->kode_tempat;
    @endphp

    <div class="min-h-screen bg-slate-50 py-7">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- IDENTITAS TRANSAKSI --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                            Kode Transaksi
                        </p>

                        <h1 class="mt-2 text-2xl font-semibold text-slate-900">
                            {{ $penyewaan->kode_penyewaan }}
                        </h1>

                        <p class="mt-2 text-sm text-slate-500">
                            Dibuat pada {{ $formatTanggal($penyewaan->created_at) }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @if ($penyewaan->status_penyewaan === 'berjalan')
                            <span class="inline-flex rounded-md bg-blue-50 px-3 py-2 text-sm font-medium text-blue-700">
                                {{ $statusSewa }}
                            </span>
                        @else
                            <span
                                class="inline-flex rounded-md bg-emerald-50 px-3 py-2 text-sm font-medium text-emerald-700">
                                {{ $statusSewa }}
                            </span>
                        @endif

                        <span class="inline-flex rounded-md bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700">
                            {{ $jenisSewa }}
                        </span>
                    </div>

                </div>
            </section>

            {{-- INFORMASI PELANGGAN DAN WAKTU --}}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                {{-- INFORMASI PELANGGAN --}}
                <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

                    <h3 class="border-b border-slate-100 pb-4 text-base font-semibold text-slate-900">
                        Informasi Pelanggan
                    </h3>

                    <dl class="mt-5 space-y-5">

                        <div>
                            <dt class="text-xs text-slate-500">
                                Nama Pelanggan
                            </dt>

                            <dd class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $penyewaan->nama_pelanggan }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-slate-500">
                                Nomor HP
                            </dt>

                            <dd class="mt-1 text-sm text-slate-800">
                                {{ $penyewaan->no_hp ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-slate-500">
                                Status KTP
                            </dt>

                            <dd class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $statusKtp }}
                            </dd>
                        </div>

                    </dl>
                </section>

                {{-- WAKTU PENYEWAAN --}}
                <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

                    <h3 class="border-b border-slate-100 pb-4 text-base font-semibold text-slate-900">
                        Waktu Penyewaan
                    </h3>

                    <dl class="mt-5 space-y-5">

                        <div class="flex justify-between gap-4">
                            <dt class="text-sm text-slate-500">
                                Durasi
                            </dt>

                            <dd class="text-sm font-semibold text-slate-800">
                                {{ $penyewaan->lama_sewa }}
                                {{ $penyewaan->jenis_sewa === 'di_tempat' ? 'Jam' : 'Hari' }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-sm text-slate-500">
                                Mulai Sewa
                            </dt>

                            <dd class="text-right text-sm font-medium text-slate-800">
                                {{ $formatTanggal($penyewaan->mulai_pada) }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-sm text-slate-500">
                                Batas Kembali
                            </dt>

                            <dd class="text-right text-sm font-medium text-slate-800">
                                {{ $formatTanggal($penyewaan->batas_kembali) }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-sm text-slate-500">
                                Selesai Pada
                            </dt>

                            <dd class="text-right text-sm font-medium text-slate-800">
                                {{ $formatTanggal($penyewaan->selesai_pada) }}
                            </dd>
                        </div>

                    </dl>
                </section>

            </div>

            {{-- UNIT YANG DISEWA --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-base font-semibold text-slate-900">
                        Unit yang Disewa
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi PlayStation, televisi, dan tempat penyewaan.
                    </p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">

                    {{-- PLAYSTATION --}}
                    <div class="rounded-lg border border-slate-200 p-4">
                        <p class="text-xs font-medium text-slate-500">
                            PlayStation
                        </p>

                        <p class="mt-2 text-lg font-semibold text-slate-900">
                            {{ $kodePs }}
                        </p>

                        <p class="mt-1 text-sm text-slate-600">
                            {{ $penyewaan->unitPs?->jenis_ps ?? '-' }}
                        </p>
                    </div>

                    {{-- TELEVISI --}}
                    <div class="rounded-lg border border-slate-200 p-4">
                        <p class="text-xs font-medium text-slate-500">
                            Televisi
                        </p>

                        <p class="mt-2 text-lg font-semibold text-slate-900">
                            {{ $kodeTv ?? 'Tanpa TV' }}
                        </p>

                        <p class="mt-1 text-sm text-slate-600">
                            @if ($penyewaan->unitTv)
                                {{ $penyewaan->unitTv->merek_tv }}
                                ({{ $penyewaan->unitTv->ukuran_inci }} inci)
                            @else
                                Tidak menggunakan TV atau data unit tidak tersedia.
                            @endif
                        </p>
                    </div>

                    {{-- TEMPAT --}}
                    <div class="rounded-lg border border-slate-200 p-4">
                        <p class="text-xs font-medium text-slate-500">
                            Tempat
                        </p>

                        <p class="mt-2 text-lg font-semibold text-slate-900">
                            {{ $kodeTempat ?? '-' }}
                        </p>

                        <p class="mt-1 text-sm text-slate-600">
                            {{ $penyewaan->tempat?->nama_tempat ?? '-' }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- RINCIAN PEMBAYARAN --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-base font-semibold text-slate-900">
                        Rincian Pembayaran
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi harga sewa dan pembayaran pelanggan.
                    </p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                    <div>
                        <p class="text-xs text-slate-500">
                            Harga Sewa PS
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatRupiah($penyewaan->harga_satuan) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Harga Sewa TV
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatRupiah($penyewaan->harga_tv_satuan) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Metode Pembayaran
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $metodePembayaran }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Uang Diterima
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatRupiah($penyewaan->uang_dibayar) }}
                        </p>
                    </div>

                </div>

                <div class="mt-6 border-t border-slate-100 pt-5">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">

                        <div>
                            <p class="text-sm text-slate-500">
                                Total Pembayaran Penyewaan
                            </p>

                            <p class="mt-2 text-2xl font-semibold text-slate-900">
                                {{ $formatRupiah($penyewaan->total_harga) }}
                            </p>
                        </div>

                        <div class="sm:text-right">
                            <p class="text-xs text-slate-500">
                                Uang Kembalian
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $formatRupiah($penyewaan->uang_kembalian) }}
                            </p>
                        </div>

                    </div>
                </div>

            </section>

            {{-- INFORMASI PENGEMBALIAN --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-base font-semibold text-slate-900">
                        Informasi Pengembalian
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Catatan waktu dan petugas yang menangani pengembalian.
                    </p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-slate-500">
                            Waktu Pengembalian Sebenarnya
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatTanggal($penyewaan->waktu_pengembalian_sebenarnya) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Waktu Dicatat oleh Kasir
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatTanggal($penyewaan->waktu_dicatat_kembali) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Dicatat oleh
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $penyewaan->pengembalianDicatatOleh?->name ?? '-' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-500">
                            Alasan Perbedaan Waktu
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700">
                            {{ $penyewaan->alasan_perbedaan_waktu ?: '-' }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- DENDA DAN KONDISI BARANG --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-base font-semibold text-slate-900">
                        Denda dan Kondisi Barang
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi denda, kerusakan, dan pembayaran denda.
                    </p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    <div>
                        <p class="text-xs text-slate-500">
                            Status Denda
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $statusDenda }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Total Denda
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatRupiah($penyewaan->denda) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Denda Kerusakan
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatRupiah($penyewaan->denda_kerusakan) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Tingkat Kerusakan
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $penyewaan->tingkat_kerusakan ? ucfirst($penyewaan->tingkat_kerusakan) : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Tarif Denda per Jam
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatRupiah($penyewaan->tarif_denda_per_jam) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Toleransi Denda
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $penyewaan->toleransi_denda_menit ?? 0 }} menit
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Metode Pembayaran Denda
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $metodeDenda }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Uang Diterima untuk Denda
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatRupiah($penyewaan->uang_dibayar_denda) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Denda Dibayar Pada
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $formatTanggal($penyewaan->denda_dibayar_pada) }}
                        </p>
                    </div>

                </div>

                <div class="mt-6 space-y-5 border-t border-slate-100 pt-5">

                    <div>
                        <p class="text-xs text-slate-500">
                            Keterangan Denda
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700">
                            {{ $penyewaan->keterangan_denda ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Barang Bermasalah
                        </p>

                        @if (count($barangBermasalah) > 0)
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($barangBermasalah as $barang)
                                    <span class="rounded-md bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700">
                                        {{ ucfirst(str_replace('_', ' ', $barang)) }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-1 text-sm text-slate-700">
                                Tidak ada barang bermasalah.
                            </p>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Keterangan Kerusakan
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700">
                            {{ $penyewaan->keterangan_kerusakan ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Denda Diterima oleh
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $penyewaan->dendaDibayarOleh?->name ?? '-' }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- DOKUMENTASI --}}
            @if ($penyewaan->jenis_sewa === 'dibawa_pulang')

                <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="text-base font-semibold text-slate-900">
                            Dokumentasi Penyewaan
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Foto KTP dan kondisi unit sebelum serta sesudah pengembalian.
                        </p>
                    </div>

                    {{-- FOTO KTP --}}
                    <div class="mt-6">
                        <h4 class="mb-3 text-sm font-semibold text-slate-800">
                            Foto KTP Pelanggan
                        </h4>

                        @if ($dokumenKtp->isEmpty())
                            <div
                                class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                                Belum ada foto KTP.
                            </div>
                        @else
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                                @foreach ($dokumenKtp as $dokumen)
                                    <div class="overflow-hidden rounded-lg border border-slate-200">

                                        <a href="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="flex h-52 items-center justify-center bg-slate-50">
                                            <img src="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                                alt="Foto KTP pelanggan" class="h-full w-full object-contain"
                                                loading="lazy">
                                        </a>

                                        <div class="space-y-2 p-4">
                                            <p class="truncate text-sm font-semibold text-slate-800">
                                                {{ $dokumen->nama_asli ?? 'Foto KTP' }}
                                            </p>

                                            <p class="text-xs text-slate-500">
                                                Pengunggah:
                                                {{ $dokumen->pengunggah?->name ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500">
                                                {{ $formatTanggal($dokumen->created_at) }}
                                            </p>

                                            <a href="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                                Lihat Foto
                                            </a>
                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @endif
                    </div>

                    {{-- FOTO SEBELUM --}}
                    <div class="mt-8">
                        <h4 class="mb-3 text-sm font-semibold text-slate-800">
                            Kondisi Sebelum Dibawa Pulang
                        </h4>

                        @if ($fotoSebelum->isEmpty())
                            <div
                                class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                                Belum ada foto kondisi sebelum.
                            </div>
                        @else
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                                @foreach ($fotoSebelum as $dokumen)
                                    <div class="overflow-hidden rounded-lg border border-slate-200">

                                        <a href="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="flex h-52 items-center justify-center bg-slate-50">
                                            <img src="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                                alt="Foto kondisi sebelum" class="h-full w-full object-contain"
                                                loading="lazy">
                                        </a>

                                        <div class="space-y-2 p-4">
                                            <p class="truncate text-sm font-semibold text-slate-800">
                                                {{ $dokumen->nama_asli ?? 'Foto Sebelum' }}
                                            </p>

                                            <p class="text-xs text-slate-500">
                                                Pengunggah:
                                                {{ $dokumen->pengunggah?->name ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500">
                                                {{ $formatTanggal($dokumen->created_at) }}
                                            </p>

                                            <a href="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                                Lihat Foto
                                            </a>
                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @endif
                    </div>

                    {{-- FOTO SESUDAH --}}
                    <div class="mt-8">
                        <h4 class="mb-3 text-sm font-semibold text-slate-800">
                            Kondisi Setelah Dikembalikan
                        </h4>

                        @if ($fotoSesudah->isEmpty())
                            <div
                                class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                                Belum ada foto kondisi sesudah.
                            </div>
                        @else
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                                @foreach ($fotoSesudah as $dokumen)
                                    <div class="overflow-hidden rounded-lg border border-slate-200">

                                        <a href="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="flex h-52 items-center justify-center bg-slate-50">
                                            <img src="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                                alt="Foto kondisi sesudah" class="h-full w-full object-contain"
                                                loading="lazy">
                                        </a>

                                        <div class="space-y-2 p-4">
                                            <p class="truncate text-sm font-semibold text-slate-800">
                                                {{ $dokumen->nama_asli ?? 'Foto Sesudah' }}
                                            </p>

                                            <p class="text-xs text-slate-500">
                                                Pengunggah:
                                                {{ $dokumen->pengunggah?->name ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500">
                                                {{ $formatTanggal($dokumen->created_at) }}
                                            </p>

                                            <a href="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                                Lihat Foto
                                            </a>
                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @endif
                    </div>

                </section>

            @endif

            {{-- PETUGAS TRANSAKSI --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">

                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-base font-semibold text-slate-900">
                        Petugas Transaksi
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi petugas yang menangani transaksi dan dokumentasi.
                    </p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-slate-500">
                            Kasir yang Melayani
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $penyewaan->kasir?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Petugas Pengunggah Dokumen Transaksi
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $penyewaan->dokumenDiuploadOleh?->name ?? '-' }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- KEMBALI --}}
            <div class="flex justify-end">
                <a href="{{ route(auth()->user()->peran . '.penyewaan.index') }}"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Kembali ke Riwayat
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
