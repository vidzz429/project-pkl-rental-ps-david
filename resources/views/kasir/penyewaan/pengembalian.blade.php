
<x-app-layout>
    @php
        // WAKTU PENGEMBALIAN
        $waktuPengembalian = old(
            'waktu_pengembalian_sebenarnya',
            now()->format('Y-m-d\TH:i')
        );

        $batasMinimumWaktu = $penyewaan->mulai_pada
            ->format('Y-m-d\TH:i');

        $batasMaksimumWaktu = now()->format('Y-m-d\TH:i');

        // TARIF DENDA
        $tarifDendaPerJam = (int) $penyewaan->tarif_denda_per_jam;
        $toleransiMenit = (int) $penyewaan->toleransi_denda_menit;

        // PATOKAN DENDA KERUSAKAN DARI ADMIN
        $patokanDenda = [
            'ringan' => (int) ($pengaturanDenda->denda_kerusakan_ringan ?? 0),
            'sedang' => (int) ($pengaturanDenda->denda_kerusakan_sedang ?? 0),
            'berat' => (int) ($pengaturanDenda->denda_kerusakan_berat ?? 0),
        ];
    @endphp

    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                RESPawn / TRANSAKSI
            </p>

            <h2 class="mt-1 text-xl font-bold text-gray-800">
                Pengembalian Penyewaan
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- JUDUL HALAMAN --}}
            <div>
                <a
                    href="{{ route('kasir.penyewaan.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-800"
                >
                    &larr; Kembali ke daftar penyewaan
                </a>

                <h1 class="mt-4 text-2xl font-bold text-gray-900">
                    Formulir Pengembalian
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Periksa kondisi unit, catat waktu pengembalian,
                    dan unggah foto kondisi PS.
                </p>
            </div>

            {{-- PESAN KESALAHAN --}}
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">
                        Pengembalian belum berhasil diproses.
                    </p>

                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('kasir.penyewaan.proses-pengembalian', $penyewaan->id) }}"
                method="POST"
                enctype="multipart/form-data"

                x-data="{
                    tarifDendaPerJam: Number(@js($tarifDendaPerJam)),
                    toleransiMenit: Number(@js($toleransiMenit)),

                    batasWaktu: new Date(
                        @js($penyewaan->batas_kembali->toIso8601String())
                    ).getTime(),

                    waktuPengembalian: @js($waktuPengembalian),

                    pembayaranDenda: @js(old('pembayaran_denda', 'nanti')),
                    metodeDenda: @js(old('metode_pembayaran_denda', 'cash')),

                    uangDibayar: @js(old('uang_dibayar_denda', '')),

                    konfirmasiQrisDenda: @js((bool) old('konfirmasi_qris_denda', false)),

                    tingkatKerusakan: @js(old('tingkat_kerusakan', '')),
                    dendaKerusakan: @js(old('denda_kerusakan', '')),

                    patokanDenda: {
                        ringan: Number(@js($patokanDenda['ringan'])),
                        sedang: Number(@js($patokanDenda['sedang'])),
                        berat: Number(@js($patokanDenda['berat']))
                    },

                    get waktuAktualTimestamp() {
                        if (!this.waktuPengembalian) {
                            return NaN;
                        }

                        return new Date(this.waktuPengembalian).getTime();
                    },

                    get jamTerlambat() {
                        const waktuAktual = this.waktuAktualTimestamp;

                        if (Number.isNaN(waktuAktual)) {
                            return 0;
                        }

                        const selisih = Math.max(
                            0,
                            waktuAktual - this.batasWaktu
                        );

                        const setelahToleransi = Math.max(
                            0,
                            selisih - (this.toleransiMenit * 60 * 1000)
                        );

                        return setelahToleransi > 0
                            ? Math.ceil(setelahToleransi / 3600000)
                            : 0;
                    },

                    get dendaKeterlambatan() {
                        return Math.round(
                            this.jamTerlambat * this.tarifDendaPerJam
                        );
                    },

                    get nominalKerusakan() {
                        return Math.max(
                            0,
                            Number(this.dendaKerusakan || 0)
                        );
                    },

                    get totalDenda() {
                        return this.dendaKeterlambatan + this.nominalKerusakan;
                    },

                    get uangKembalian() {
                        return Math.max(
                            Number(this.uangDibayar || 0) - this.totalDenda,
                            0
                        );
                    },

                    get kekuranganBayar() {
                        return Math.max(
                            this.totalDenda - Number(this.uangDibayar || 0),
                            0
                        );
                    },

                    get pembayaranValid() {
                        if (
                            this.totalDenda <= 0 ||
                            this.pembayaranDenda === 'nanti'
                        ) {
                            return true;
                        }

                        if (this.metodeDenda === 'cash') {
                            return Number(this.uangDibayar || 0) >= this.totalDenda;
                        }

                        if (this.metodeDenda === 'qris') {
                            return this.konfirmasiQrisDenda;
                        }

                        return false;
                    },

                    setPatokanDenda() {
                        if (this.tingkatKerusakan) {
                            this.dendaKerusakan = String(
                                this.patokanDenda[this.tingkatKerusakan] ?? 0
                            );
                        } else {
                            this.dendaKerusakan = '';
                        }
                    },

                    formatRupiah(value) {
                        return new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            maximumFractionDigits: 0,
                            minimumFractionDigits: 0
                        }).format(Number(value || 0));
                    }
                }"

                onsubmit="return confirm('Pastikan data pengembalian, foto kondisi PS, dan pembayaran denda sudah benar. Lanjutkan?')"
            >
                @csrf

                {{-- ================================================= --}}
                {{-- 1. INFORMASI PENYEWAAN --}}
                {{-- ================================================= --}}

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <div class="mb-5">
                        <h3 class="font-bold text-gray-900">
                            Informasi Penyewaan
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Periksa transaksi dan unit yang dikembalikan.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        {{-- KODE TRANSAKSI --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Kode Transaksi
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->kode_penyewaan }}
                            </p>
                        </div>

                        {{-- NAMA PELANGGAN --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Nama Pelanggan
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->nama_pelanggan }}
                            </p>
                        </div>

                        {{-- NOMOR HP --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Nomor HP
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->no_hp ?? '-' }}
                            </p>
                        </div>

                        {{-- UNIT PS --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Unit PS
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->unitPs?->kode_ps ?? '-' }}
                            </p>
                        </div>

                        {{-- UNIT TV --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Unit TV
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                @if ($penyewaan->unit_tv_id !== null)
                                    {{ $penyewaan->unitTv?->kode_tv ?? 'Data TV tidak ditemukan' }}
                                @else
                                    Tanpa TV
                                @endif
                            </p>
                        </div>

                        {{-- DURASI --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Durasi Sewa
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->lama_sewa }}
                                {{ $penyewaan->jenis_sewa === 'di_tempat' ? 'jam' : 'hari' }}
                            </p>
                        </div>

                        {{-- MULAI PENYEWAAN --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Mulai Penyewaan
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->mulai_pada->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        {{-- BATAS KEMBALI --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Batas Pengembalian
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->batas_kembali->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        {{-- HARGA PS --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Harga PS
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                Rp{{ number_format($penyewaan->harga_satuan, 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- HARGA TV --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Harga TV
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                @if ($penyewaan->jenis_sewa === 'dibawa_pulang' && $penyewaan->unit_tv_id !== null)
                                    Rp{{ number_format($penyewaan->harga_tv_satuan, 0, ',', '.') }}
                                @elseif ($penyewaan->jenis_sewa === 'di_tempat')
                                    Termasuk paket sewa
                                @else
                                    Tidak menggunakan TV
                                @endif
                            </p>
                        </div>

                        {{-- TOTAL PEMBAYARAN --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Total Pembayaran Sewa
                            </p>

                            <p class="mt-1 text-lg font-bold text-gray-900">
                                Rp{{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- STATUS KTP --}}
                        <div>
                            <p class="text-sm text-gray-500">
                                Status KTP
                            </p>

                            <p class="mt-1 font-semibold text-amber-600">
                                {{ $penyewaan->status_ktp === 'ditahan' ? 'Masih Ditahan' : 'Tidak Ditahan' }}
                            </p>
                        </div>

                    </div>
                </section>


                {{-- ================================================= --}}
                {{-- 2. WAKTU PENGEMBALIAN --}}
                {{-- ================================================= --}}

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <div class="mb-5">
                        <h3 class="font-bold text-gray-900">
                            Waktu Pengembalian
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Catat waktu sebenarnya saat PS diterima kembali.
                        </p>
                    </div>

                    <div>
                        <label
                            for="waktu_pengembalian_sebenarnya"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Tanggal dan Jam Pengembalian
                            <span class="text-red-600">*</span>
                        </label>

                        <input
                            type="datetime-local"
                            name="waktu_pengembalian_sebenarnya"
                            id="waktu_pengembalian_sebenarnya"
                            value="{{ $waktuPengembalian }}"
                            min="{{ $batasMinimumWaktu }}"
                            max="{{ $batasMaksimumWaktu }}"
                            step="60"
                            required
                            x-model="waktuPengembalian"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('waktu_pengembalian_sebenarnya')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-500">
                            Waktu tidak boleh sebelum penyewaan dimulai
                            atau melebihi waktu sekarang.
                        </p>
                    </div>

                    {{-- ALASAN PERBEDAAN WAKTU --}}
                    <div class="mt-5">
                        <label
                            for="alasan_perbedaan_waktu"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Alasan Perbedaan Waktu
                            <span class="font-normal text-gray-400">(Opsional)</span>
                        </label>

                        <textarea
                            name="alasan_perbedaan_waktu"
                            id="alasan_perbedaan_waktu"
                            rows="3"
                            maxlength="1000"
                            placeholder="Contoh: PS diterima lebih awal, tetapi baru dicatat sekarang."
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >{{ old('alasan_perbedaan_waktu') }}</textarea>

                        @error('alasan_perbedaan_waktu')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </section>


                {{-- ================================================= --}}
                {{-- 3. FOTO KONDISI PS SETELAH DIKEMBALIKAN --}}
                {{-- ================================================= --}}

                <section
                    class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
                    x-data="{ daftarFoto: [] }"
                >
                    <div class="mb-5">
                        <h3 class="font-bold text-gray-900">
                            Foto Kondisi PS Setelah Dikembalikan
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Dokumentasikan kondisi PS setelah diterima dari pelanggan.
                        </p>
                    </div>

                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                        <p class="text-sm font-semibold text-blue-900">
                            Foto yang disarankan
                        </p>

                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-blue-800">
                            <li>Bagian depan dan belakang konsol PS.</li>
                            <li>Stik atau controller.</li>
                            <li>Kabel power dan kabel HDMI.</li>
                            <li>Bagian yang rusak atau lecet, jika ada.</li>
                        </ul>
                    </div>

                    <div class="mt-5">
                        <label
                            for="foto_sesudah"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Unggah Foto Kondisi PS
                            <span class="text-red-600">*</span>
                        </label>

                        <input
                            type="file"
                            name="foto_sesudah[]"
                            id="foto_sesudah"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                            required
                            @change="
                                daftarFoto = Array.from($event.target.files)
                                    .map(file => file.name)
                            "
                            class="block w-full rounded-lg border border-gray-300 text-sm
                                file:mr-4 file:border-0 file:bg-gray-100
                                file:px-4 file:py-3 file:font-semibold
                                file:text-gray-700"
                        >

                        <p class="mt-2 text-xs text-gray-500">
                            Format JPG, JPEG, PNG, atau WEBP.
                            Maksimal 10 foto, ukuran maksimal 5 MB per foto.
                        </p>

                        @error('foto_sesudah')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        @error('foto_sesudah.*')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- DAFTAR FOTO YANG DIPILIH --}}
                    <div
                        x-show="daftarFoto.length > 0"
                        x-cloak
                        class="mt-5 rounded-lg border border-gray-200 p-4"
                    >
                        <p class="mb-3 text-sm font-semibold text-gray-800">
                            Foto yang dipilih:
                        </p>

                        <ul class="space-y-2">
                            <template x-for="(nama, index) in daftarFoto" :key="index">
                                <li class="flex items-center gap-2 text-sm text-gray-600">
                                    <span
                                        class="flex h-6 w-6 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700"
                                        x-text="index + 1"
                                    ></span>

                                    <span class="break-all" x-text="nama"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </section>


                {{-- ================================================= --}}
                {{-- 4. RINCIAN DENDA KETERLAMBATAN --}}
                {{-- ================================================= --}}

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <div class="mb-5">
                        <h3 class="font-bold text-gray-900">
                            Rincian Denda Keterlambatan
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Perhitungan mengikuti waktu pengembalian aktual,
                            batas pengembalian, dan toleransi.
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">

                        <div class="space-y-4 text-sm">

                            <div class="flex items-center justify-between gap-3">
                                <span class="text-gray-600">
                                    Jam yang Dikenakan Denda
                                </span>

                                <span class="font-semibold text-gray-800">
                                    <span x-text="jamTerlambat"></span> jam
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-3">
                                <span class="text-gray-600">
                                    Tarif Denda per Jam
                                </span>

                                <span
                                    class="font-semibold text-gray-800"
                                    x-text="formatRupiah(tarifDendaPerJam)"
                                ></span>
                            </div>

                            <div class="flex items-center justify-between gap-3">
                                <span class="text-gray-600">
                                    Toleransi Keterlambatan
                                </span>

                                <span class="font-semibold text-gray-800">
                                    <span x-text="toleransiMenit"></span> menit
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-3 border-t border-gray-300 pt-4">
                                <span class="font-bold text-gray-900">
                                    Denda Keterlambatan
                                </span>

                                <span
                                    class="text-lg font-bold text-blue-600"
                                    x-text="formatRupiah(dendaKeterlambatan)"
                                ></span>
                            </div>

                        </div>

                        <p class="mt-4 text-xs leading-relaxed text-gray-500">
                            Setelah melewati masa toleransi, keterlambatan
                            dibulatkan ke atas menjadi jam berikutnya.
                        </p>

                    </div>
                </section>


                {{-- ================================================= --}}
                {{-- 5. KETERANGAN DAN DENDA KERUSAKAN --}}
                {{-- ================================================= --}}

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <div class="mb-5">
                        <h3 class="font-bold text-gray-900">
                            Kondisi dan Kerusakan Barang
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Isi bagian ini apabila terdapat kerusakan atau kehilangan.
                            Kosongkan jika kondisi barang normal.
                        </p>
                    </div>

                    {{-- TINGKAT KERUSAKAN --}}
                    <div>
                        <label
                            for="tingkat_kerusakan"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Tingkat Kerusakan
                        </label>

                        <select
                            name="tingkat_kerusakan"
                            id="tingkat_kerusakan"
                            x-model="tingkatKerusakan"
                            @change="setPatokanDenda()"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">
                                Tidak ada kerusakan
                            </option>

                            <option value="ringan">
                                Kerusakan Ringan
                            </option>

                            <option value="sedang">
                                Kerusakan Sedang
                            </option>

                            <option value="berat">
                                Kerusakan Berat
                            </option>
                        </select>

                        {{-- PANDUAN TINGKAT KERUSAKAN --}}

                        <div class="mt-4 space-y-3">

                            {{-- RINGAN --}}
                            <div class="rounded-lg border border-green-200 bg-green-50 p-4">
                                <p class="text-sm font-bold text-green-800">
                                    Kerusakan Ringan
                                </p>

                                <p class="mt-1 text-xs leading-relaxed text-green-700">
                                    Kerusakan kecil yang hanya memengaruhi tampilan luar
                                    dan tidak mengganggu fungsi utama perangkat.
                                </p>

                                <p class="mt-2 text-xs font-semibold text-green-800">
                                    Contoh:
                                </p>

                                <ul class="mt-1 list-inside list-disc space-y-1 text-xs text-green-700">
                                    <li>Casing PS tergores atau lecet.</li>
                                    <li>Bodi stik mengalami baret kecil.</li>
                                    <li>Tampilan luar perangkat sedikit rusak.</li>
                                    <li>Tombol sedikit keras tetapi masih berfungsi normal.</li>
                                </ul>
                            </div>

                            {{-- SEDANG --}}
                            <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                                <p class="text-sm font-bold text-yellow-800">
                                    Kerusakan Sedang
                                </p>

                                <p class="mt-1 text-xs leading-relaxed text-yellow-700">
                                    Kerusakan yang mengganggu sebagian fungsi perangkat,
                                    tetapi masih dapat diperbaiki.
                                </p>

                                <p class="mt-2 text-xs font-semibold text-yellow-800">
                                    Contoh:
                                </p>

                                <ul class="mt-1 list-inside list-disc space-y-1 text-xs text-yellow-700">
                                    <li>Analog stik mengalami drift.</li>
                                    <li>Tombol stik tidak berfungsi dengan baik.</li>
                                    <li>Kabel HDMI sering terputus atau bermasalah.</li>
                                    <li>Port atau konektor mulai longgar.</li>
                                    <li>Remote TV tidak berfungsi normal.</li>
                                </ul>
                            </div>

                            {{-- BERAT --}}
                            <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                                <p class="text-sm font-bold text-red-800">
                                    Kerusakan Berat
                                </p>

                                <p class="mt-1 text-xs leading-relaxed text-red-700">
                                    Kerusakan serius yang membuat perangkat tidak dapat
                                    digunakan secara normal atau membutuhkan perbaikan besar.
                                </p>

                                <p class="mt-2 text-xs font-semibold text-red-800">
                                    Contoh:
                                </p>

                                <ul class="mt-1 list-inside list-disc space-y-1 text-xs text-red-700">
                                    <li>PS tidak dapat dinyalakan.</li>
                                    <li>Motherboard atau komponen utama mengalami kerusakan.</li>
                                    <li>Layar TV pecah.</li>
                                    <li>Perangkat mengalami kerusakan akibat cairan.</li>
                                    <li>Terjadi bekas terbakar pada komponen perangkat.</li>
                                </ul>
                            </div>

                        </div>

                        @error('tingkat_kerusakan')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- KETERANGAN KERUSAKAN --}}
                    <div class="mt-5">
                        <label
                            for="keterangan_kerusakan"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Keterangan Kerusakan atau Kehilangan
                        </label>

                        <textarea
                            name="keterangan_kerusakan"
                            id="keterangan_kerusakan"
                            rows="3"
                            maxlength="1000"
                            placeholder="Contoh: Bagian casing PS retak atau stik tidak dapat digunakan."
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >{{ old('keterangan_kerusakan') }}</textarea>

                        @error('keterangan_kerusakan')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- NOMINAL DENDA --}}
                    <div class="mt-5">
                        <label
                            for="denda_kerusakan"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nominal Denda Kerusakan
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="denda_kerusakan"
                                id="denda_kerusakan"
                                min="0"
                                max="1000000000"
                                step="1"
                                x-model="dendaKerusakan"
                                placeholder="Masukkan nominal denda"
                                class="w-full rounded-lg border-gray-300 py-3 pl-12 pr-4 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                        @error('denda_kerusakan')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-500">
                            Nominal akan mengikuti patokan Admin ketika
                            tingkat kerusakan dipilih. Kasir dapat menyesuaikan
                            nominal sesuai hasil pemeriksaan.
                        </p>

                        {{-- PATOKAN ADMIN --}}
                        <div class="mt-4 rounded-lg bg-gray-50 p-4">
                            <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Patokan Denda dari Admin
                            </p>

                            <div class="space-y-2 text-sm">

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-600">
                                        Kerusakan Ringan
                                    </span>

                                    <span class="font-semibold text-gray-800">
                                        Rp{{ number_format($patokanDenda['ringan'], 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-600">
                                        Kerusakan Sedang
                                    </span>

                                    <span class="font-semibold text-gray-800">
                                        Rp{{ number_format($patokanDenda['sedang'], 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-600">
                                        Kerusakan Berat
                                    </span>

                                    <span class="font-semibold text-gray-800">
                                        Rp{{ number_format($patokanDenda['berat'], 0, ',', '.') }}
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>

                </section>


                {{-- ================================================= --}}
                {{-- 6. TOTAL DENDA --}}
                {{-- ================================================= --}}

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <h3 class="font-bold text-gray-900">
                        Ringkasan Total Denda
                    </h3>

                    <div class="mt-5 space-y-4">

                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-600">
                                Denda Keterlambatan
                            </span>

                            <span
                                class="font-semibold text-gray-800"
                                x-text="formatRupiah(dendaKeterlambatan)"
                            ></span>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-600">
                                Denda Kerusakan
                            </span>

                            <span
                                class="font-semibold text-gray-800"
                                x-text="formatRupiah(nominalKerusakan)"
                            ></span>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-gray-200 pt-4">
                            <span class="font-bold text-gray-900">
                                Total Denda
                            </span>

                            <span
                                class="text-2xl font-extrabold text-blue-700"
                                x-text="formatRupiah(totalDenda)"
                            ></span>
                        </div>

                    </div>

                </section>


                {{-- ================================================= --}}
                {{-- 7. PEMBAYARAN DENDA --}}
                {{-- ================================================= --}}

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <h3 class="font-bold text-gray-900">
                        Pembayaran Denda
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Tentukan apakah pelanggan membayar denda sekarang
                        atau pada waktu berikutnya.
                    </p>

                    <input
                        type="hidden"
                        name="pembayaran_denda"
                        value="nanti"
                        :disabled="totalDenda > 0"
                    >

                    <div
                        x-show="totalDenda > 0"
                        x-cloak
                        class="mt-5 space-y-3"
                    >

                        {{-- BAYAR SEKARANG --}}
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 transition hover:bg-gray-50">

                            <input
                                type="radio"
                                name="pembayaran_denda"
                                value="sekarang"
                                x-model="pembayaranDenda"
                                class="mt-1 border-gray-300 text-blue-600 focus:ring-blue-500"
                            >

                            <div>
                                <p class="font-semibold text-gray-800">
                                    Bayar Sekarang
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Kasir menerima pembayaran denda sekarang.
                                    KTP dikembalikan setelah pembayaran lunas.
                                </p>
                            </div>

                        </label>

                        {{-- BAYAR NANTI --}}
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 transition hover:bg-gray-50">

                            <input
                                type="radio"
                                name="pembayaran_denda"
                                value="nanti"
                                x-model="pembayaranDenda"
                                class="mt-1 border-gray-300 text-blue-600 focus:ring-blue-500"
                            >

                            <div>
                                <p class="font-semibold text-gray-800">
                                    Bayar Nanti
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Pembayaran denda dicatat sebagai belum lunas.
                                    KTP tetap ditahan.
                                </p>
                            </div>

                        </label>

                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div
                        x-show="totalDenda > 0 && pembayaranDenda === 'sekarang'"
                        x-cloak
                        class="mt-5 rounded-xl border border-blue-100 bg-blue-50 p-5"
                    >

                        <h4 class="font-semibold text-blue-900">
                            Metode Pembayaran
                        </h4>

                        <div class="mt-4 flex flex-wrap gap-6">

                            {{-- CASH --}}
                            <label class="flex cursor-pointer items-center gap-2">
                                <input
                                    type="radio"
                                    name="metode_pembayaran_denda"
                                    value="cash"
                                    x-model="metodeDenda"
                                    :required="totalDenda > 0 && pembayaranDenda === 'sekarang'"
                                    :disabled="pembayaranDenda !== 'sekarang'"
                                    @change="konfirmasiQrisDenda = false"
                                    class="border-gray-300 text-blue-600 focus:ring-blue-500"
                                >

                                <span class="text-sm font-medium text-gray-700">
                                    Cash
                                </span>
                            </label>

                            {{-- QRIS --}}
                            <label class="flex cursor-pointer items-center gap-2">
                                <input
                                    type="radio"
                                    name="metode_pembayaran_denda"
                                    value="qris"
                                    x-model="metodeDenda"
                                    :disabled="pembayaranDenda !== 'sekarang'"
                                    @change="konfirmasiQrisDenda = false"
                                    class="border-gray-300 text-blue-600 focus:ring-blue-500"
                                >

                                <span class="text-sm font-medium text-gray-700">
                                    QRIS
                                </span>
                            </label>

                        </div>

                        {{-- PEMBAYARAN CASH --}}
                        <div
                            x-show="metodeDenda === 'cash'"
                            x-cloak
                            class="mt-5"
                        >

                            <label
                                for="uang_dibayar_denda"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Uang yang Diterima
                            </label>

                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-gray-500">
                                    Rp
                                </span>

                                <input
                                    type="number"
                                    name="uang_dibayar_denda"
                                    id="uang_dibayar_denda"
                                    min="0"
                                    step="1"
                                    x-model="uangDibayar"
                                    :required="totalDenda > 0 && pembayaranDenda === 'sekarang' && metodeDenda === 'cash'"
                                    :disabled="pembayaranDenda !== 'sekarang' || metodeDenda !== 'cash'"
                                    placeholder="Masukkan jumlah uang"
                                    class="w-full rounded-lg border-gray-300 py-3 pl-12 pr-4 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            @error('uang_dibayar_denda')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            <div class="mt-4 rounded-lg bg-white p-4">

                                <div class="flex justify-between gap-3 text-sm">
                                    <span class="text-gray-600">
                                        Total Denda
                                    </span>

                                    <span
                                        class="font-semibold text-gray-800"
                                        x-text="formatRupiah(totalDenda)"
                                    ></span>
                                </div>

                                <div class="mt-3 flex justify-between gap-3 text-sm">
                                    <span class="text-gray-600">
                                        Kembalian
                                    </span>

                                    <span
                                        class="font-bold text-emerald-600"
                                        x-text="formatRupiah(uangKembalian)"
                                    ></span>
                                </div>

                                <p
                                    x-show="Number(uangDibayar || 0) < totalDenda"
                                    class="mt-3 text-xs font-medium text-red-600"
                                >
                                    Uang masih kurang
                                    <span x-text="formatRupiah(kekuranganBayar)"></span>.
                                </p>

                            </div>

                        </div>

                        {{-- PEMBAYARAN QRIS --}}
                        <div
                            x-show="metodeDenda === 'qris'"
                            x-cloak
                            class="mt-5 rounded-lg border border-blue-100 bg-white p-4"
                        >

                            <div class="flex items-start gap-3">
                                <svg
                                    class="h-6 w-6 shrink-0 text-blue-600"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 100 18 9 9 0 000-18z"
                                    />
                                </svg>

                                <div>
                                    <p class="font-semibold text-gray-900">
                                        Pembayaran QRIS
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Total yang harus dibayar:
                                    </p>

                                    <p
                                        class="mt-1 text-2xl font-extrabold text-blue-700"
                                        x-text="formatRupiah(totalDenda)"
                                    ></p>
                                </div>
                            </div>

                            <p class="mt-4 text-xs leading-relaxed text-gray-500">
                                QRIS pada aplikasi ini masih berupa simulasi.
                                Pastikan konfirmasi dilakukan sesuai prosedur
                                pembayaran yang digunakan.
                            </p>

                            <label class="mt-4 flex cursor-pointer items-start gap-3 rounded-lg border border-blue-200 bg-blue-50 p-3">

                                <input
                                    type="checkbox"
                                    name="konfirmasi_qris_denda"
                                    value="1"
                                    x-model="konfirmasiQrisDenda"
                                    :required="totalDenda > 0 && pembayaranDenda === 'sekarang' && metodeDenda === 'qris'"
                                    :disabled="pembayaranDenda !== 'sekarang' || metodeDenda !== 'qris'"
                                    class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                >

                                <span class="text-sm font-medium text-gray-800">
                                    Saya sudah memastikan pembayaran QRIS
                                    diterima.
                                </span>

                            </label>

                            @error('konfirmasi_qris_denda')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>
                    </div>

                    {{-- BAYAR NANTI --}}
                    <div
                        x-show="totalDenda > 0 && pembayaranDenda === 'nanti'"
                        x-cloak
                        class="mt-5 rounded-lg border border-amber-200 bg-amber-50 p-4"
                    >
                        <p class="font-semibold text-amber-800">
                            Pembayaran Ditunda
                        </p>

                        <p class="mt-1 text-sm text-amber-700">
                            Total denda tetap tercatat sebagai belum dibayar.
                            KTP pelanggan tetap ditahan sampai pembayaran dilunasi.
                        </p>
                    </div>

                    {{-- TANPA DENDA --}}
                    <div
                        x-show="totalDenda <= 0"
                        x-cloak
                        class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 p-4"
                    >
                        <p class="font-semibold text-emerald-800">
                            Tidak Ada Denda
                        </p>

                        <p class="mt-1 text-sm text-emerald-700">
                            Tidak ada keterlambatan atau kerusakan yang dikenakan denda.
                            KTP dapat dikembalikan kepada pelanggan.
                        </p>
                    </div>

                </section>


                {{-- ================================================= --}}
                {{-- 8. TOMBOL AKSI --}}
                {{-- ================================================= --}}

                <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                    <a
                        href="{{ route('kasir.penyewaan.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        :disabled="!pembayaranValid"
                        class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400"
                    >
                        Proses Pengembalian
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>
