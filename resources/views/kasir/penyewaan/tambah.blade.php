<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Penyewaan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div x-data="{
                jenisSewa: @js(old('jenis_sewa', 'di_tempat')),
                tempatId: @js((string) old('tempat_id', '')),
                unitPsId: @js((string) old('unit_ps_id', '')),
                unitTvId: @js((string) old('unit_tv_id', '')),
                lamaSewa: @js((int) old('lama_sewa', 1)),
                metodePembayaran: @js(old('metode_pembayaran', 'cash')),
                uangDibayar: @js(old('uang_dibayar', '')),
                konfirmasiQris: @js((bool) old('konfirmasi_qris', false)),
            
                daftarTempat: @js(
    $daftar_tempat
        ->map(
            fn($item) => [
                'id' => (string) $item->id,
                'kode' => $item->kode_tempat,
                'jenis_ps' => $item->unitPs?->jenis_ps,
            ],
        )
        ->values(),
),
            
                daftarPs: @js(
    $daftar_ps
        ->map(
            fn($item) => [
                'id' => (string) $item->id,
                'kode' => $item->kode_ps,
                'jenis_ps' => $item->jenis_ps,
            ],
        )
        ->values(),
),
            
                daftarTv: @js(
    $daftar_tv
        ->map(
            fn($item) => [
                'id' => (string) $item->id,
                'kode' => $item->kode_tv,
                'ukuran' => $item->ukuran_inci,
            ],
        )
        ->values(),
),
            
                daftarHarga: @js(
    $daftar_harga
        ->map(
            fn($item) => [
                'jenis_sewa' => $item->jenis_sewa,
                'jenis_ps' => $item->jenis_ps,
                'harga' => $item->harga,
            ],
        )
        ->values(),
),
            
                daftarHargaTv: @js(
    $daftar_harga_tv
        ->map(
            fn($item) => [
                'ukuran' => $item->ukuran_inci,
                'harga' => $item->harga,
            ],
        )
        ->values(),
),
            
                get jenisPs() {
                    if (this.jenisSewa === 'di_tempat') {
                        return this.daftarTempat.find(
                            item => item.id === this.tempatId
                        )?.jenis_ps ?? '';
                    }
            
                    return this.daftarPs.find(
                        item => item.id === this.unitPsId
                    )?.jenis_ps ?? '';
                },
            
                get hargaPs() {
                    const harga = this.daftarHarga.find(item =>
                        item.jenis_sewa === this.jenisSewa &&
                        item.jenis_ps === this.jenisPs
                    );
            
                    return harga ? Number(harga.harga) : 0;
                },
            
                get ukuranTv() {
                    return this.daftarTv.find(
                        item => item.id === this.unitTvId
                    )?.ukuran ?? '';
                },
            
                get hargaTv() {
                    if (
                        this.jenisSewa !== 'dibawa_pulang' ||
                        !this.unitTvId
                    ) {
                        return 0;
                    }
            
                    const harga = this.daftarHargaTv.find(
                        item => Number(item.ukuran) === Number(this.ukuranTv)
                    );
            
                    return harga ? Number(harga.harga) : 0;
                },
            
                get totalHarga() {
                    return (
                        (this.hargaPs + this.hargaTv) *
                        Number(this.lamaSewa || 0)
                    );
                },
            
                get kembalian() {
                    if (this.metodePembayaran !== 'cash') {
                        return 0;
                    }
            
                    return Math.max(
                        0,
                        Number(this.uangDibayar || 0) - this.totalHarga
                    );
                },
            
                formatRupiah(nilai) {
                    return 'Rp ' + Number(nilai || 0).toLocaleString('id-ID');
                }
            }" class="space-y-6">

                {{-- PESAN KESALAHAN UMUM --}}
                @if ($errors->any())
                    <div class="rounded-lg bg-red-50 border border-red-200 p-4">
                        <p class="font-semibold text-red-700 mb-2">
                            Periksa kembali data berikut:
                        </p>

                        <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('kasir.penyewaan.simpan') }}" class="space-y-6">
                    @csrf

                    {{-- DATA PELANGGAN --}}
                    <div class="bg-white shadow-sm rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-5">
                            Data Pelanggan
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Pelanggan
                                </label>

                                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                                    maxlength="255" required placeholder="Masukkan nama pelanggan"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                                @error('nama_pelanggan')
                                    <p class="text-sm text-red-600 mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nomor HP
                                    <span class="text-gray-400 font-normal">
                                        (Wajib untuk dibawa pulang)
                                    </span>
                                </label>

                                <input type="text" name="no_hp" value="{{ old('no_hp') }}" maxlength="20"
                                    placeholder="Contoh: 081234567890" x-bind:required="jenisSewa === 'dibawa_pulang'"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                                @error('no_hp')
                                    <p class="text-sm text-red-600 mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- JENIS PENYEWAAN --}}
                    <div class="bg-white shadow-sm rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-5">
                            Jenis Penyewaan
                        </h3>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Pilih Jenis Penyewaan
                            </label>

                            <select name="jenis_sewa" x-model="jenisSewa"
                                x-on:change="
                                    tempatId = '';
                                    unitPsId = '';
                                    unitTvId = '';
                                "
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="di_tempat">
                                    Sewa di Tempat
                                </option>

                                <option value="dibawa_pulang">
                                    Dibawa Pulang
                                </option>
                            </select>

                            @error('jenis_sewa')
                                <p class="text-sm text-red-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- PILIH TEMPAT --}}
                        <div class="mt-5" x-show="jenisSewa === 'di_tempat'" x-cloak>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Pilih Tempat
                            </label>

                            <select name="tempat_id" x-model="tempatId" x-bind:required="jenisSewa === 'di_tempat'"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">
                                    Pilih tempat bermain
                                </option>

                                @foreach ($daftar_tempat as $tempat)
                                    <option value="{{ $tempat->id }}">
                                        {{ $tempat->kode_tempat }}
                                        - {{ $tempat->unitPs?->jenis_ps }}
                                    </option>
                                @endforeach
                            </select>

                            @error('tempat_id')
                                <p class="text-sm text-red-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="text-sm text-gray-500 mt-2">
                                PS dan TV menggunakan unit yang sudah terpasang
                                di tempat tersebut. TV sudah termasuk biaya sewa.
                            </p>

                            @if ($daftar_tempat->isEmpty())
                                <p class="text-sm text-red-600 mt-2">
                                    Belum ada tempat dengan PS dan TV yang tersedia.
                                </p>
                            @endif
                        </div>

                        {{-- PILIH PS DIBAWA PULANG --}}
                        <div class="mt-5" x-show="jenisSewa === 'dibawa_pulang'" x-cloak>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Pilih Unit PS
                            </label>

                            <select name="unit_ps_id" x-model="unitPsId" x-bind:required="jenisSewa === 'dibawa_pulang'"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">
                                    Pilih PS yang akan dibawa pulang
                                </option>

                                @foreach ($daftar_ps as $ps)
                                    <option value="{{ $ps->id }}">
                                        {{ $ps->kode_ps }} - {{ $ps->jenis_ps }}
                                    </option>
                                @endforeach
                            </select>

                            @error('unit_ps_id')
                                <p class="text-sm text-red-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                            @if ($daftar_ps->isEmpty())
                                <p class="text-sm text-red-600 mt-2">
                                    Belum ada PS yang tersedia untuk dibawa pulang.
                                </p>
                            @endif

                            {{-- PILIH TV TAMBAHAN --}}
                            <div class="mt-5">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    TV Tambahan
                                </label>

                                <select name="unit_tv_id" x-model="unitTvId"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">
                                        Tidak membawa TV
                                    </option>

                                    @foreach ($daftar_tv as $tv)
                                        <option value="{{ $tv->id }}">
                                            {{ $tv->kode_tv }}
                                            - {{ $tv->ukuran_inci }}"
                                        </option>
                                    @endforeach
                                </select>

                                @error('unit_tv_id')
                                    <p class="text-sm text-red-600 mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <p class="text-sm text-gray-500 mt-2">
                                    TV bersifat pilihan. Biaya tambahan mengikuti
                                    ukuran inci TV yang dipilih.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- LAMA SEWA --}}
                    <div class="bg-white shadow-sm rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-5">
                            Lama Penyewaan
                        </h3>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Lama Sewa
                            </label>

                            <div class="flex items-center gap-3">
                                <input type="number" name="lama_sewa" min="1" max="999"
                                    x-model.number="lamaSewa" required
                                    class="w-full sm:max-w-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                                <span class="text-sm font-medium text-gray-600"
                                    x-text="jenisSewa === 'di_tempat' ? 'Jam' : 'Hari'"></span>
                            </div>

                            @error('lama_sewa')
                                <p class="text-sm text-red-600 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    {{-- RINCIAN HARGA --}}
                    <div class="bg-white shadow-sm rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-5">
                            Rincian Harga
                        </h3>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between gap-4">
                                <span class="text-gray-600">
                                    Jenis PS
                                </span>

                                <span class="font-medium text-gray-800" x-text="jenisPs || '-'"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-gray-600">
                                    Harga PS
                                </span>

                                <span class="font-medium text-gray-800" x-text="formatRupiah(hargaPs)"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-gray-600">
                                    Harga TV
                                </span>

                                <span class="font-medium text-gray-800" x-text="formatRupiah(hargaTv)"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-gray-600">
                                    Lama Sewa
                                </span>

                                <span class="font-medium text-gray-800"
                                    x-text="lamaSewa + (jenisSewa === 'di_tempat' ? ' jam' : ' hari')"></span>
                            </div>

                            <div class="border-t border-gray-200 pt-4 flex justify-between gap-4">
                                <span class="font-semibold text-gray-800">
                                    Total Pembayaran
                                </span>

                                <span class="text-lg font-bold text-indigo-600"
                                    x-text="formatRupiah(totalHarga)"></span>
                            </div>
                        </div>

                        <div class="mt-4 rounded-lg bg-yellow-50 border border-yellow-200 p-3 text-sm text-yellow-800"
                            x-show="jenisPs && hargaPs <= 0" x-cloak>
                            Harga sewa untuk jenis PS ini belum diatur oleh Owner.
                        </div>

                        <div class="mt-4 rounded-lg bg-yellow-50 border border-yellow-200 p-3 text-sm text-yellow-800"
                            x-show="jenisSewa === 'dibawa_pulang' && unitTvId && hargaTv <= 0" x-cloak>
                            Harga tambahan untuk ukuran TV ini belum diatur oleh Owner.
                        </div>
                    </div>

                    {{-- PEMBAYARAN --}}
                    <div class="bg-white shadow-sm rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-5">
                            Pembayaran
                        </h3>

                        <div class="space-y-5">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Metode Pembayaran
                                </label>

                                <select name="metode_pembayaran" x-model="metodePembayaran"
                                    x-on:change="konfirmasiQris = false" required
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="cash">
                                        Tunai / Cash
                                    </option>

                                    <option value="qris">
                                        QRIS
                                    </option>
                                </select>

                                @error('metode_pembayaran')
                                    <p class="text-sm text-red-600 mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- PEMBAYARAN CASH --}}
                            <div x-show="metodePembayaran === 'cash'" x-cloak>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Uang Diterima
                                </label>

                                <input type="number" name="uang_dibayar" min="0" step="1"
                                    x-model="uangDibayar" x-bind:required="metodePembayaran === 'cash'"
                                    placeholder="Masukkan jumlah uang"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                                @error('uang_dibayar')
                                    <p class="text-sm text-red-600 mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <div class="mt-3 flex justify-between text-sm">
                                    <span class="text-gray-600">
                                        Uang Kembalian
                                    </span>

                                    <span class="font-semibold text-green-700"
                                        x-text="formatRupiah(kembalian)"></span>
                                </div>

                                <p class="text-sm text-red-600 mt-2"
                                    x-show="uangDibayar !== '' && Number(uangDibayar) < totalHarga" x-cloak>
                                    Uang yang diterima masih kurang.
                                </p>
                            </div>

                            {{-- PEMBAYARAN QRIS --}}
                            <div x-show="metodePembayaran === 'qris'" x-cloak
                                class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
                                <p class="font-semibold">
                                    Pembayaran menggunakan QRIS
                                </p>

                                <p class="mt-2">
                                    Total yang harus diterima:
                                </p>

                                <p class="mt-1 text-xl font-bold" x-text="formatRupiah(totalHarga)"></p>

                                <p class="mt-3">
                                    Pastikan dana benar-benar masuk ke rekening
                                    atau aplikasi merchant rental. Jangan hanya
                                    mengandalkan tangkapan layar dari pelanggan.
                                </p>

                                <label
                                    class="mt-4 flex cursor-pointer items-start gap-3 rounded-lg border border-blue-200 bg-white p-3">
                                    <input type="checkbox" name="konfirmasi_qris" value="1"
                                        x-model="konfirmasiQris" x-bind:required="metodePembayaran === 'qris'"
                                        x-bind:disabled="metodePembayaran !== 'qris'"
                                        class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500">

                                    <span class="font-medium text-gray-800">
                                        Saya sudah memastikan pembayaran QRIS
                                        benar-benar diterima.
                                    </span>
                                </label>

                                @error('konfirmasi_qris')
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- INFORMASI KTP --}}
                    <div class="rounded-lg bg-blue-50 border border-blue-200 p-4 text-sm text-blue-800"
                        x-show="jenisSewa === 'dibawa_pulang'" x-cloak>
                        <p class="font-semibold mb-1">
                            Informasi Jaminan KTP
                        </p>

                        KTP asli pelanggan ditahan selama penyewaan dibawa pulang.
                        KTP dikembalikan setelah barang dikembalikan dan seluruh
                        denda, apabila ada, telah dilunasi.
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                        <a href="{{ route('kasir.penyewaan.index') }}"
                            class="inline-flex justify-center px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                            x-bind:disabled="totalHarga <= 0 ||
                                hargaPs <= 0 ||
                                (jenisSewa === 'dibawa_pulang' && unitTvId && hargaTv <= 0) ||
                                (metodePembayaran === 'cash' && Number(uangDibayar || 0) < totalHarga) ||
                                (metodePembayaran === 'qris' && !konfirmasiQris)"
                            class="inline-flex justify-center px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            Simpan Transaksi
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
