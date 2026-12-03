<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                RESPawn RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-bold text-gray-800">
                Perpanjangan Waktu Penyewaan
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- KEMBALI --}}
            <div class="mb-6">
                <a href="{{ route('kasir.penyewaan.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    &larr; Kembali ke daftar penyewaan
                </a>

                <h1 class="mt-4 text-2xl font-bold text-gray-900">
                    Formulir Perpanjangan
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Tambahkan waktu bermain untuk pelanggan yang masih menyewa PS di tempat.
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

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm" x-data="{
                tambahanJam: @js((int) old('tambahan_jam', 1)),
                tarifPerJam: Number(@js((float) $harga->harga)),
                metodePembayaran: @js(old('metode_pembayaran', 'cash')),
                uangDibayar: @js(old('uang_dibayar', '')),
                konfirmasiQris: @js((bool) old('konfirmasi_qris', false)),
            
                init() {
                    this.$watch('totalBiaya', () => {
                        this.konfirmasiQris = false;
                    });
            
                    this.$watch('metodePembayaran', () => {
                        this.konfirmasiQris = false;
                    });
                },
            
                get totalBiaya() {
                    return Math.max(0, Number(this.tambahanJam || 0)) *
                        this.tarifPerJam;
                },
            
                get kembalian() {
                    return Math.max(
                        0,
                        Number(this.uangDibayar || 0) - this.totalBiaya
                    );
                },
            
                get kekurangan() {
                    return Math.max(
                        0,
                        this.totalBiaya - Number(this.uangDibayar || 0)
                    );
                },
            
                get pembayaranValid() {
                    if (
                        !Number.isInteger(Number(this.tambahanJam)) ||
                        Number(this.tambahanJam) < 1 ||
                        Number(this.tambahanJam) > 999
                    ) {
                        return false;
                    }
            
                    if (this.totalBiaya <= 0) {
                        return false;
                    }
            
                    if (this.metodePembayaran === 'cash') {
                        return Number(this.uangDibayar || 0) >= this.totalBiaya;
                    }
            
                    return this.metodePembayaran === 'qris' &&
                        this.konfirmasiQris;
                },
            
                formatRupiah(nilai) {
                    return 'Rp ' + Number(nilai || 0).toLocaleString('id-ID');
                }
            }">

                {{-- INFORMASI PENYEWAAN --}}
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Informasi Penyewaan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Pastikan transaksi yang akan diperpanjang sudah benar.
                    </p>
                </div>

                <div class="space-y-6 p-6">

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-500">
                                Kode Penyewaan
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
                                Unit PS
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->unitPs?->kode_ps ?? '-' }}
                                -
                                {{ $penyewaan->unitPs?->jenis_ps ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Batas Kembali Saat Ini
                            </p>

                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->batas_kembali->format('d-m-Y H:i') }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <p class="text-sm text-blue-700">
                            Tarif per jam
                        </p>

                        <p class="mt-1 text-xl font-bold text-blue-900">
                            Rp{{ number_format($harga->harga, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- FORM PERPANJANGAN --}}
                    <form action="{{ route('kasir.penyewaan.perpanjangan.simpan', $penyewaan->id) }}" method="POST"
                        class="space-y-6">
                        @csrf

                        {{-- TAMBAHAN JAM --}}
                        <div>
                            <label for="tambahan_jam" class="mb-2 block text-sm font-medium text-gray-700">
                                Tambahan Waktu
                            </label>

                            <div class="flex items-center gap-3">
                                <input type="number" name="tambahan_jam" id="tambahan_jam" min="1"
                                    max="999" required x-model.number="tambahanJam"
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                <span class="text-sm font-medium text-gray-600">
                                    Jam
                                </span>
                            </div>

                            @error('tambahan_jam')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- TOTAL BIAYA --}}
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Tambahan waktu
                                </span>

                                <span class="font-semibold text-gray-800"
                                    x-text="Number(tambahanJam || 0) + ' jam'"></span>
                            </div>

                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-sm text-gray-600">
                                    Tarif per jam
                                </span>

                                <span class="font-medium text-gray-800" x-text="formatRupiah(tarifPerJam)"></span>
                            </div>

                            <div class="mt-4 border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-gray-800">
                                        Total Biaya Tambahan
                                    </span>

                                    <span class="text-xl font-bold text-blue-700"
                                        x-text="formatRupiah(totalBiaya)"></span>
                                </div>
                            </div>
                        </div>

                        {{-- METODE PEMBAYARAN --}}
                        <div>
                            <label for="metode_pembayaran" class="mb-2 block text-sm font-medium text-gray-700">
                                Metode Pembayaran
                            </label>

                            <select name="metode_pembayaran" id="metode_pembayaran" x-model="metodePembayaran" required
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="cash">
                                    Tunai
                                </option>

                                <option value="qris">
                                    QRIS
                                </option>
                            </select>

                            @error('metode_pembayaran')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- CASH --}}
                        <div x-show="metodePembayaran === 'cash'" x-cloak class="rounded-lg border border-gray-200 p-5">
                            <label for="uang_dibayar" class="mb-2 block text-sm font-medium text-gray-700">
                                Uang Diterima
                            </label>

                            <input type="number" name="uang_dibayar" id="uang_dibayar" min="0" step="1"
                                x-model="uangDibayar" :required="metodePembayaran === 'cash'"
                                :disabled="metodePembayaran !== 'cash'" placeholder="Masukkan jumlah uang"
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('uang_dibayar')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            <div class="mt-4 flex justify-between text-sm">
                                <span class="text-gray-500">
                                    Kembalian
                                </span>

                                <span class="font-bold text-gray-800" x-text="formatRupiah(kembalian)"></span>
                            </div>

                            <p x-show="kekurangan > 0 && uangDibayar !== ''" x-cloak class="mt-2 text-sm text-red-600">
                                Uang masih kurang
                                <strong x-text="formatRupiah(kekurangan)"></strong>
                            </p>
                        </div>

                        {{-- QRIS KOMPONEN BERSAMA --}}
                        <x-qris-simulasi total-expression="totalBiaya" show-expression="metodePembayaran === 'qris'"
                            confirmation-variable="konfirmasiQris" input-name="konfirmasi_qris" />

                        @error('konfirmasi_qris')
                            <p class="text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        {{-- TOMBOL --}}
                        <div
                            class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                            <a href="{{ route('kasir.penyewaan.index') }}"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Batal
                            </a>

                            <button type="submit" :disabled="!pembayaranValid"
                                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                                Simpan Perpanjangan
                            </button>

                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
