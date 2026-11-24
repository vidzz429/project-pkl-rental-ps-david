<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-bold text-gray-800">
                Pengembalian Penyewaan
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('kasir.penyewaan.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    &larr; Kembali ke daftar penyewaan
                </a>

                <h1 class="mt-4 text-2xl font-bold text-gray-900">
                    Formulir Pengembalian
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Periksa barang dan catat pembayaran denda pelanggan.
                </p>
            </div>

            {{-- PESAN KESALAHAN --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">
                        Periksa kembali data berikut:
                    </p>

                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kasir.penyewaan.proses-pengembalian', $penyewaan->id) }}" method="POST"
                x-data="{
                    // Mengambil tarif dari transaksi saat dibuat.
                    tarifDendaPerJam: Number(@js((int) $penyewaan->tarif_denda_per_jam)),
                
                    // Mengambil toleransi dari transaksi saat dibuat.
                    toleransiMenit: Number(@js((int) $penyewaan->toleransi_denda_menit)),
                
                    // Batas waktu pengembalian.
                    batasWaktu: new Date(
                        @js($penyewaan->batas_kembali->toIso8601String())
                    ).getTime(),
                
                    sekarang: Date.now(),
                
                    // Data denda kerusakan.
                    dendaKerusakan: Number(@js(old('denda_kerusakan', 0))),
                
                    // Pilihan pembayaran denda.
                    pembayaranDenda: @js(old('pembayaran_denda', 'nanti')),
                    metodeDenda: @js(old('metode_pembayaran_denda', 'cash')),
                    uangDibayar: @js(old('uang_dibayar_denda', '')),
                
                    // Konfirmasi pembayaran QRIS.
                    konfirmasiQrisDenda: @js((bool) old('konfirmasi_qris_denda', false)),
                
                    // Menghitung keterlambatan setelah toleransi.
                    get jamTerlambat() {
                        const selisih = Math.max(
                            0,
                            this.sekarang - this.batasWaktu
                        );
                
                        const setelahToleransi = Math.max(
                            0,
                            selisih - (this.toleransiMenit * 60 * 1000)
                        );
                
                        return setelahToleransi > 0 ?
                            Math.ceil(setelahToleransi / 3600000) :
                            0;
                    },
                
                    // Tarif denda sesuai pengaturan transaksi.
                    get dendaPerJam() {
                        return this.tarifDendaPerJam;
                    },
                
                    // Menghitung denda keterlambatan tanpa desimal.
                    get dendaKeterlambatan() {
                        return Math.round(
                            this.jamTerlambat * this.dendaPerJam
                        );
                    },
                
                    // Menghitung seluruh denda.
                    get totalDenda() {
                        return Math.round(
                            this.dendaKeterlambatan +
                            Math.max(0, Number(this.dendaKerusakan || 0))
                        );
                    },
                
                    // Menghitung uang kembalian.
                    get uangKembalian() {
                        return Math.max(
                            Number(this.uangDibayar || 0) - this.totalDenda,
                            0
                        );
                    },
                
                    // Menghitung kekurangan pembayaran.
                    get kekuranganBayar() {
                        return Math.max(
                            this.totalDenda - Number(this.uangDibayar || 0),
                            0
                        );
                    },
                
                    // Memeriksa apakah pembayaran sudah memenuhi syarat.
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
                
                    // Format rupiah tanpa angka desimal.
                    formatRupiah(value) {
                        return new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            maximumFractionDigits: 0,
                            minimumFractionDigits: 0
                        }).format(Number(value || 0));
                    }
                }" x-init="setInterval(() => sekarang = Date.now(), 30000)"
                onsubmit="return confirm('Pastikan barang sudah dikembalikan dan pembayaran sudah diterima jika memilih bayar sekarang. Lanjutkan?')">
                @csrf

                {{-- INFORMASI PENYEWAAN --}}
                <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <h3 class="mb-4 font-bold text-gray-900">
                        Informasi Penyewaan
                    </h3>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <p class="text-sm text-gray-500">
                                Kode Transaksi
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->kode_penyewaan }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Nama Pelanggan
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->nama_pelanggan }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Nomor HP
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->no_hp ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Unit PS
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->unitPs?->kode_ps ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Unit TV
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->unitTv?->kode_tv ?? 'Tanpa TV' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Durasi Sewa
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->lama_sewa }} hari
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Mulai Penyewaan
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->mulai_pada->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Batas Pengembalian
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->batas_kembali->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Harga Sewa per Hari
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                Rp{{ number_format($penyewaan->harga_satuan, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Status KTP
                            </p>

                            <p class="mt-1 font-semibold text-amber-600">
                                Masih Ditahan
                            </p>
                        </div>

                    </div>
                </div>

                {{-- PEMERIKSAAN BARANG --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                    <h3 class="font-bold text-gray-900">
                        Pemeriksaan Barang
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan denda kerusakan apabila terdapat kerusakan.
                    </p>

                    <div class="mt-6">
                        <label for="denda_kerusakan" class="mb-2 block text-sm font-semibold text-gray-700">
                            Denda Kerusakan (Rp)
                        </label>

                        <input type="number" name="denda_kerusakan" id="denda_kerusakan" min="0" step="1"
                            x-model.number="dendaKerusakan" placeholder="Masukkan 0 jika tidak ada kerusakan"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('denda_kerusakan')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mt-5">
                        <label for="keterangan_kerusakan" class="mb-2 block text-sm font-semibold text-gray-700">
                            Keterangan Kerusakan
                        </label>

                        <textarea name="keterangan_kerusakan" id="keterangan_kerusakan" rows="3"
                            placeholder="Contoh: Stik PS mengalami kerusakan..."
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('keterangan_kerusakan') }}</textarea>

                        @error('keterangan_kerusakan')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- RINCIAN DENDA --}}
                    <div class="mt-6 rounded-lg border border-gray-200 bg-gray-50 p-5">

                        <h3 class="mb-4 font-bold text-gray-900">
                            Rincian Denda
                        </h3>

                        <div class="space-y-3 text-sm">

                            <div class="flex justify-between gap-3">
                                <span class="text-gray-600">
                                    Jam yang Dikenakan Denda
                                </span>

                                <span class="font-semibold text-gray-800">
                                    <span x-text="jamTerlambat"></span> jam
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-gray-600">
                                    Tarif Denda per Jam
                                </span>

                                <span class="font-semibold text-gray-800" x-text="formatRupiah(dendaPerJam)"></span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-gray-600">
                                    Toleransi Keterlambatan
                                </span>

                                <span class="font-semibold text-gray-800">
                                    <span x-text="toleransiMenit"></span> menit
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-gray-600">
                                    Denda Keterlambatan
                                </span>

                                <span class="font-semibold text-gray-800"
                                    x-text="formatRupiah(dendaKeterlambatan)"></span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-gray-600">
                                    Denda Kerusakan
                                </span>

                                <span class="font-semibold text-gray-800" x-text="formatRupiah(dendaKerusakan)"></span>
                            </div>

                            <div class="border-t border-gray-300 pt-4">
                                <div class="flex justify-between gap-3">
                                    <span class="font-bold text-gray-900">
                                        Total Denda
                                    </span>

                                    <span class="text-xl font-bold text-blue-600"
                                        x-text="formatRupiah(totalDenda)"></span>
                                </div>
                            </div>

                        </div>

                        <p class="mt-4 text-xs text-gray-500">
                            Tarif denda dan toleransi mengikuti pengaturan
                            yang berlaku ketika transaksi dibuat.
                            Setelah melewati toleransi, keterlambatan
                            dibulatkan ke atas menjadi jam berikutnya.
                            Semua denda dihitung dalam rupiah bulat.
                        </p>

                    </div>

                    {{-- PEMBAYARAN DENDA --}}
                    <div class="mt-6">

                        <h3 class="font-bold text-gray-900">
                            Pembayaran Denda
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Pilih waktu pembayaran denda.
                        </p>

                        <input type="hidden" name="pembayaran_denda" value="nanti" :disabled="totalDenda > 0">

                        <div x-show="totalDenda > 0" class="mt-4 space-y-3">

                            {{-- BAYAR SEKARANG --}}
                            <label
                                class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 hover:bg-gray-50">

                                <input type="radio" name="pembayaran_denda" value="sekarang"
                                    x-model="pembayaranDenda" class="mt-1 text-blue-600 focus:ring-blue-500">

                                <div>
                                    <p class="font-semibold text-gray-800">
                                        Bayar Sekarang
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Kasir menerima pembayaran denda sekarang.
                                        KTP langsung dikembalikan setelah lunas.
                                    </p>
                                </div>

                            </label>

                            {{-- BAYAR NANTI --}}
                            <label
                                class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 hover:bg-gray-50">

                                <input type="radio" name="pembayaran_denda" value="nanti"
                                    x-model="pembayaranDenda" class="mt-1 text-blue-600 focus:ring-blue-500">

                                <div>
                                    <p class="font-semibold text-gray-800">
                                        Bayar Nanti
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Pelanggan membayar di lain waktu.
                                        KTP tetap ditahan.
                                    </p>
                                </div>

                            </label>

                        </div>

                        {{-- METODE PEMBAYARAN --}}
                        <div x-show="totalDenda > 0 && pembayaranDenda === 'sekarang'"
                            class="mt-5 rounded-lg border border-blue-100 bg-blue-50 p-4">

                            <h4 class="font-semibold text-blue-900">
                                Metode Pembayaran
                            </h4>

                            <div class="mt-3 flex flex-wrap gap-5">

                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="radio" name="metode_pembayaran_denda" value="cash"
                                        x-model="metodeDenda"
                                        :required="totalDenda > 0 && pembayaranDenda === 'sekarang'"
                                        :disabled="pembayaranDenda !== 'sekarang'"
                                        @change="konfirmasiQrisDenda = false"
                                        class="text-blue-600 focus:ring-blue-500">

                                    <span class="text-sm text-gray-700">
                                        Cash
                                    </span>
                                </label>

                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="radio" name="metode_pembayaran_denda" value="qris"
                                        x-model="metodeDenda" :disabled="pembayaranDenda !== 'sekarang'"
                                        @change="konfirmasiQrisDenda = false"
                                        class="text-blue-600 focus:ring-blue-500">

                                    <span class="text-sm text-gray-700">
                                        QRIS
                                    </span>
                                </label>

                            </div>

                            {{-- PEMBAYARAN CASH --}}
                            <div x-show="metodeDenda === 'cash'" class="mt-5">

                                <label for="uang_dibayar_denda"
                                    class="mb-2 block text-sm font-semibold text-gray-700">
                                    Uang yang Diterima
                                </label>

                                <input type="number" name="uang_dibayar_denda" id="uang_dibayar_denda"
                                    min="0" step="1" x-model="uangDibayar"
                                    :required="totalDenda > 0 && pembayaranDenda === 'sekarang' && metodeDenda === 'cash'"
                                    :disabled="pembayaranDenda !== 'sekarang' || metodeDenda !== 'cash'"
                                    placeholder="Masukkan jumlah uang"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                                @error('uang_dibayar_denda')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <div class="mt-3 rounded-lg bg-white p-4">

                                    <div class="flex justify-between gap-3 text-sm">
                                        <span class="text-gray-600">
                                            Total Denda
                                        </span>

                                        <span class="font-semibold text-gray-800"
                                            x-text="formatRupiah(totalDenda)"></span>
                                    </div>

                                    <div class="mt-2 flex justify-between gap-3 text-sm">
                                        <span class="text-gray-600">
                                            Kembalian
                                        </span>

                                        <span class="font-bold text-emerald-600"
                                            x-text="formatRupiah(uangKembalian)"></span>
                                    </div>

                                    <p x-show="pembayaranDenda === 'sekarang' && Number(uangDibayar || 0) < totalDenda"
                                        class="mt-3 text-xs font-medium text-red-600">
                                        Uang masih kurang
                                        <span x-text="formatRupiah(kekuranganBayar)"></span>.
                                    </p>

                                </div>

                            </div>

                            {{-- PEMBAYARAN QRIS --}}
                            <div x-show="metodeDenda === 'qris'" x-cloak class="mt-5 rounded-lg bg-white p-4">

                                <p class="text-sm font-semibold text-gray-800">
                                    Total yang harus dibayar
                                </p>

                                <p class="mt-1 text-2xl font-bold text-blue-600" x-text="formatRupiah(totalDenda)">
                                </p>

                                <p class="mt-2 text-xs text-gray-500">
                                    Pastikan pembayaran QRIS berhasil dan
                                    dana sudah diterima sebelum memproses
                                    pengembalian.
                                </p>

                                <label
                                    class="mt-4 flex cursor-pointer items-start gap-3 rounded-lg border border-blue-200 bg-blue-50 p-3">

                                    <input type="checkbox" name="konfirmasi_qris_denda" value="1"
                                        x-model="konfirmasiQrisDenda"
                                        :required="totalDenda > 0 && pembayaranDenda === 'sekarang' && metodeDenda === 'qris'"
                                        :disabled="pembayaranDenda !== 'sekarang' || metodeDenda !== 'qris'"
                                        class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500">

                                    <span class="text-sm font-medium text-gray-800">
                                        Saya sudah memastikan pembayaran QRIS
                                        benar-benar diterima.
                                    </span>

                                </label>

                                @error('konfirmasi_qris_denda')
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                        {{-- PEMBAYARAN DITUNDA --}}
                        <div x-show="totalDenda > 0 && pembayaranDenda === 'nanti'"
                            class="mt-5 rounded-lg border border-amber-200 bg-amber-50 p-4">
                            <p class="text-sm font-semibold text-amber-800">
                                Pembayaran Ditunda
                            </p>

                            <p class="mt-1 text-sm text-amber-700">
                                Total denda tetap tercatat. KTP pelanggan
                                masih ditahan sampai pembayaran diterima
                                dan dicatat oleh Kasir.
                            </p>
                        </div>

                        {{-- TIDAK ADA DENDA --}}
                        <div x-show="totalDenda <= 0" class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4">
                            <p class="text-sm font-semibold text-green-800">
                                Tidak Ada Denda
                            </p>

                            <p class="mt-1 text-sm text-green-700">
                                KTP dapat dikembalikan kepada pelanggan.
                            </p>
                        </div>

                    </div>

                    {{-- TOMBOL --}}
                    <div class="mt-7 flex flex-col-reverse justify-end gap-3 sm:flex-row">

                        <a href="{{ route('kasir.penyewaan.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit" :disabled="!pembayaranValid"
                            class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">
                            Proses Pengembalian
                        </button>

                    </div>

                </div>
            </form>

        </div>
    </div>
</x-app-layout>
