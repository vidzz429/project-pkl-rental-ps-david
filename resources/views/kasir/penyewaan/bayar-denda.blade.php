<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Pembayaran Denda
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Informasi Penyewaan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Periksa informasi pelanggan sebelum menerima pembayaran denda.
                    </p>
                </div>

                <div class="space-y-5 p-6">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-500">Kode Penyewaan</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->kode_penyewaan }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Nama Pelanggan</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $penyewaan->nama_pelanggan }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Nomor HP</p>
                            <p class="mt-1 font-medium text-gray-800">
                                {{ $penyewaan->no_hp ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Jenis Penyewaan</p>
                            <p class="mt-1 font-medium text-gray-800">
                                Dibawa Pulang
                            </p>
                        </div>
                    </div>

                    <div class="rounded-lg border border-red-200 bg-red-50 p-5">
                        <p class="text-sm font-medium text-red-700">
                            Total Denda yang Harus Dibayar
                        </p>

                        <p class="mt-2 text-3xl font-bold text-red-700">
                            Rp{{ number_format($penyewaan->denda, 0, ',', '.') }}
                        </p>

                        @if ($penyewaan->keterangan_denda)
                            <div class="mt-3 border-t border-red-200 pt-3">
                                <p class="text-xs font-medium text-red-700">
                                    Keterangan Denda
                                </p>
                                <p class="mt-1 text-sm text-red-700">
                                    {{ $penyewaan->keterangan_denda }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="rounded-lg bg-orange-50 p-4">
                        <p class="text-sm font-semibold text-orange-800">
                            Status KTP: Masih Ditahan
                        </p>
                        <p class="mt-1 text-sm text-orange-700">
                            KTP pelanggan dapat dikembalikan setelah pembayaran denda berhasil dilunasi.
                        </p>
                    </div>

                    <form action="{{ route('kasir.penyewaan.denda.lunas', $penyewaan) }}" method="POST"
                        x-data="{
                            metode: 'cash',
                            uangDibayar: '',
                            totalDenda: @js((float) $penyewaan->denda),
                        
                            get kembalian() {
                                return Math.max(0, Number(this.uangDibayar || 0) - this.totalDenda);
                            },
                        
                            get uangKurang() {
                                return Math.max(0, this.totalDenda - Number(this.uangDibayar || 0));
                            },
                        
                            get pembayaranValid() {
                                return this.metode === 'qris' ||
                                    (this.metode === 'cash' && Number(this.uangDibayar || 0) >= this.totalDenda);
                            },
                        
                            formatRupiah(angka) {
                                return new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    maximumFractionDigits: 0
                                }).format(angka);
                            }
                        }">
                        @csrf

                        <div class="border-t border-gray-200 pt-5">
                            <h3 class="font-semibold text-gray-800">
                                Metode Pembayaran
                            </h3>

                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                                <label class="flex cursor-pointer items-center gap-3 rounded-lg border p-4"
                                    :class="metode === 'cash' ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                                    <input type="radio" name="metode_pembayaran_denda" value="cash" x-model="metode"
                                        class="border-gray-300 text-blue-600 focus:ring-blue-500">

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            Cash
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Pembayaran tunai
                                        </p>
                                    </div>
                                </label>

                                <label class="flex cursor-pointer items-center gap-3 rounded-lg border p-4"
                                    :class="metode === 'qris' ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                                    <input type="radio" name="metode_pembayaran_denda" value="qris" x-model="metode"
                                        class="border-gray-300 text-blue-600 focus:ring-blue-500">

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            QRIS
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Pembayaran melalui QRIS
                                        </p>
                                    </div>
                                </label>

                            </div>

                            <div x-show="metode === 'cash'" x-cloak class="mt-5">
                                <label class="mb-2 block text-sm font-medium text-gray-700">
                                    Uang yang Diterima
                                </label>

                                <input type="number" name="uang_dibayar_denda" min="0" step="1000"
                                    x-model="uangDibayar" :required="metode === 'cash'"
                                    :disabled="metode !== 'cash'" placeholder="Masukkan jumlah uang"
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                <div x-show="uangDibayar !== '' && uangDibayar > 0"
                                    class="mt-4 space-y-3 rounded-lg bg-gray-50 p-4">
                                    <div class="flex justify-between gap-3 text-sm">
                                        <span class="text-gray-600">
                                            Total Denda
                                        </span>
                                        <span class="font-semibold text-gray-800" x-text="formatRupiah(totalDenda)">
                                        </span>
                                    </div>

                                    <div class="flex justify-between gap-3 text-sm">
                                        <span class="text-gray-600">
                                            Uang Diterima
                                        </span>
                                        <span class="font-semibold text-gray-800"
                                            x-text="formatRupiah(Number(uangDibayar || 0))">
                                        </span>
                                    </div>

                                    <div class="border-t border-gray-200 pt-3">
                                        <div x-show="uangDibayar >= totalDenda"
                                            class="flex justify-between gap-3 text-sm">
                                            <span class="font-semibold text-green-700">
                                                Uang Kembalian
                                            </span>
                                            <span class="font-bold text-green-700"
                                                x-text="formatRupiah(kembalian)"></span>
                                        </div>

                                        <div x-show="uangDibayar < totalDenda"
                                            class="flex justify-between gap-3 text-sm">
                                            <span class="font-semibold text-red-700">
                                                Uang Masih Kurang
                                            </span>
                                            <span class="font-bold text-red-700"
                                                x-text="formatRupiah(uangKurang)"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div x-show="metode === 'qris'" x-cloak class="mt-5 rounded-lg bg-blue-50 p-4">
                                <p class="font-semibold text-blue-800">
                                    Pembayaran menggunakan QRIS
                                </p>

                                <p class="mt-2 text-sm text-blue-700">
                                    Jumlah yang harus dibayar:
                                </p>

                                <p class="mt-1 text-xl font-bold text-blue-800" x-text="formatRupiah(totalDenda)"></p>

                                <p class="mt-2 text-xs text-blue-700">
                                    Pastikan pembayaran QRIS benar-benar berhasil diterima sebelum menekan tombol
                                    pelunasan.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                            <a href="{{ route('kasir.penyewaan.index') }}"
                                class="inline-flex justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Kembali
                            </a>

                            <button type="submit" :disabled="!pembayaranValid"
                                class="inline-flex justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">
                                Lunasi Denda
                            </button>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
