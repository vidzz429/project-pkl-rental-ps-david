<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Pembayaran Denda
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Catat pelunasan denda pelanggan.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">

            <a href="{{ route('kasir.penyewaan.index') }}"
                class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800">
                &larr; Kembali ke daftar penyewaan
            </a>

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

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="font-semibold">Periksa kembali data pembayaran:</p>

                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- INFORMASI PENYEWAAN --}}
            <div class="rounded-lg border border-gray-200 bg-white p-5">
                <h3 class="text-base font-semibold text-gray-800">
                    Informasi Penyewaan
                </h3>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-gray-500">Kode transaksi</p>
                        <p class="mt-1 font-medium text-gray-800">
                            {{ $penyewaan->kode_penyewaan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Nama pelanggan</p>
                        <p class="mt-1 font-medium text-gray-800">
                            {{ $penyewaan->nama_pelanggan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Jenis penyewaan</p>
                        <p class="mt-1 font-medium text-gray-800">
                            Bawa Pulang
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status denda</p>
                        <p class="mt-1">
                            <span
                                class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                                Belum Dibayar
                            </span>
                        </p>
                    </div>
                </div>

                @if ($penyewaan->keterangan_denda)
                    <div class="mt-5 border-t border-gray-100 pt-4">
                        <p class="text-sm text-gray-500">Keterangan denda</p>

                        <p class="mt-1 text-sm text-gray-800">
                            {{ $penyewaan->keterangan_denda }}
                        </p>
                    </div>
                @endif
            </div>

            {{-- RINCIAN DAN FORM PEMBAYARAN --}}
            <div class="rounded-lg border border-gray-200 bg-white p-5" x-data="{
                metode: @js(old('metode_pembayaran_denda', 'cash')),
                uangDibayar: @js((float) old('uang_dibayar_denda', $penyewaan->denda)),
                totalDenda: @js((float) $penyewaan->denda),
                konfirmasiQris: @js((bool) old('konfirmasi_qris_denda', false)),
            
                init() {
                    this.$watch('metode', () => {
                        this.konfirmasiQris = false;
                    });
                },
            
                get kembalian() {
                    return Math.max(
                        0,
                        Number(this.uangDibayar || 0) - this.totalDenda
                    );
                },
            
                get pembayaranValid() {
                    if (this.metode === 'cash') {
                        return Number(this.uangDibayar || 0) >= this.totalDenda;
                    }
            
                    return this.metode === 'qris' && this.konfirmasiQris;
                },
            
                formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID').format(
                        Number(angka || 0)
                    );
                }
            }">

                <h3 class="text-base font-semibold text-gray-800">
                    Rincian Pembayaran
                </h3>

                <div class="mt-4 rounded-lg bg-gray-50 p-4">
                    <p class="text-sm text-gray-500">
                        Total denda yang harus dibayar
                    </p>

                    <p class="mt-1 text-2xl font-bold text-gray-900">
                        Rp{{ number_format($penyewaan->denda, 0, ',', '.') }}
                    </p>
                </div>

                <form action="{{ route('kasir.penyewaan.denda.lunas', $penyewaan->id) }}" method="POST"
                    class="mt-6 space-y-5">
                    @csrf

                    {{-- METODE PEMBAYARAN --}}
                    <div>
                        <label for="metode_pembayaran_denda" class="mb-2 block text-sm font-medium text-gray-700">
                            Metode pembayaran
                        </label>

                        <select id="metode_pembayaran_denda" name="metode_pembayaran_denda" x-model="metode" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="cash">Tunai (Cash)</option>
                            <option value="qris">QRIS</option>
                        </select>

                        @error('metode_pembayaran_denda')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- CASH --}}
                    <div x-show="metode === 'cash'" x-cloak>
                        <label for="uang_dibayar_denda" class="mb-2 block text-sm font-medium text-gray-700">
                            Uang yang diterima
                        </label>

                        <input type="number" id="uang_dibayar_denda" name="uang_dibayar_denda"
                            x-model.number="uangDibayar" min="{{ $penyewaan->denda }}" step="1"
                            :disabled="metode !== 'cash'" :required="metode === 'cash'"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Masukkan nominal uang">

                        @error('uang_dibayar_denda')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <div class="mt-3 rounded-lg bg-gray-50 p-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Total denda</span>
                                <span class="font-medium text-gray-800">
                                    Rp{{ number_format($penyewaan->denda, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="mt-2 flex justify-between text-sm">
                                <span class="text-gray-500">Uang diterima</span>

                                <span class="font-medium text-gray-800"
                                    x-text="'Rp' + formatRupiah(uangDibayar)"></span>
                            </div>

                            <div class="mt-3 flex justify-between border-t border-gray-200 pt-3">
                                <span class="font-semibold text-gray-700">
                                    Kembalian
                                </span>

                                <span class="font-bold text-green-700" x-text="'Rp' + formatRupiah(kembalian)"></span>
                            </div>
                        </div>
                    </div>

                    {{-- QRIS MENGGUNAKAN KOMPONEN BERSAMA --}}
                    <x-qris-simulasi total-expression="totalDenda" show-expression="metode === 'qris'"
                        confirmation-variable="konfirmasiQris" input-name="konfirmasi_qris_denda" />

                    @error('konfirmasi_qris_denda')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    {{-- TOMBOL --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">

                        <a href="{{ route('kasir.penyewaan.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit" :disabled="!pembayaranValid"
                            class="inline-flex justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300">
                            Konfirmasi Pelunasan
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
