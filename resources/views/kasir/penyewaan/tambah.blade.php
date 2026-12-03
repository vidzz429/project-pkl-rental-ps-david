<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Penyewaan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Masukkan data pelanggan dan pilihan penyewaan.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-6">
        <div class="mx-auto max-w-5xl space-y-5 px-4 sm:px-6 lg:px-8">

            <a href="{{ route('kasir.penyewaan.index') }}" class="text-sm text-blue-600 hover:underline">
                &larr; Kembali ke daftar penyewaan
            </a>

            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">
                        Periksa kembali data berikut:
                    </p>

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('kasir.penyewaan.simpan') }}" method="POST" enctype="multipart/form-data"
                x-data="{
                    jenisSewa: @js(old('jenis_sewa', 'di_tempat')),
                    tempatId: @js((string) old('tempat_id', '')),
                    unitPsId: @js((string) old('unit_ps_id', '')),
                    unitTvId: @js((string) old('unit_tv_id', '')),
                
                    lamaSewa: @js((int) old('lama_sewa', 1)),
                    metodePembayaran: @js(old('metode_pembayaran', 'cash')),
                    uangDibayar: @js(old('uang_dibayar', '')),
                    konfirmasiQris: @js((bool) old('konfirmasi_qris', false)),
                
                    jenisPsTempat: @js(
    $daftar_tempat->mapWithKeys(
        fn($tempat) => [
            $tempat->id => $tempat->unitPs->jenis_ps,
        ],
    ),
),
                
                    ukuranTvTempat: @js(
    $daftar_tempat->mapWithKeys(
        fn($tempat) => [
            $tempat->id => $tempat->unitTv->ukuran_inci,
        ],
    ),
),
                
                    jenisPsUnit: @js(
    $daftar_ps->mapWithKeys(
        fn($ps) => [
            $ps->id => $ps->jenis_ps,
        ],
    ),
),
                
                    ukuranTvUnit: @js(
    $daftar_tv->mapWithKeys(
        fn($tv) => [
            $tv->id => $tv->ukuran_inci,
        ],
    ),
),
                
                    tarifPs: @js(
    $daftar_harga
        ->map(
            fn($harga) => [
                'jenis_sewa' => $harga->jenis_sewa,
                'jenis_ps' => $harga->jenis_ps,
                'harga' => (float) $harga->harga,
            ],
        )
        ->values(),
),
                
                    tarifTv: @js(
    $daftar_harga_tv
        ->map(
            fn($harga) => [
                'ukuran_inci' => $harga->ukuran_inci,
                'harga' => (float) $harga->harga,
            ],
        )
        ->values(),
),
                
                    // Jenis PS yang dipilih.
                    get jenisPsTerpilih() {
                        if (this.jenisSewa === 'di_tempat') {
                            return this.jenisPsTempat[this.tempatId] ?? null;
                        }
                
                        return this.jenisPsUnit[this.unitPsId] ?? null;
                    },
                
                    // Ukuran TV yang dipilih.
                    get ukuranTvTerpilih() {
                        if (this.jenisSewa === 'di_tempat') {
                            return this.ukuranTvTempat[this.tempatId] ?? null;
                        }
                
                        return this.ukuranTvUnit[this.unitTvId] ?? null;
                    },
                
                    // Harga PS.
                    get hargaPsSatuan() {
                        if (!this.jenisPsTerpilih) {
                            return null;
                        }
                
                        const data = this.tarifPs.find(item =>
                            item.jenis_sewa === this.jenisSewa &&
                            item.jenis_ps === this.jenisPsTerpilih
                        );
                
                        return data ? data.harga : null;
                    },
                
                    // Harga TV hanya berlaku untuk Dibawa Pulang.
                    get hargaTvSatuan() {
                        if (this.jenisSewa === 'di_tempat') {
                            return 0;
                        }
                
                        if (this.unitTvId === '') {
                            return 0;
                        }
                
                        if (!this.ukuranTvTerpilih) {
                            return null;
                        }
                
                        const data = this.tarifTv.find(item =>
                            Number(item.ukuran_inci) === Number(this.ukuranTvTerpilih)
                        );
                
                        return data ? data.harga : null;
                    },
                
                    // Total harga.
                    get totalBayar() {
                        if (this.hargaPsSatuan === null) {
                            return null;
                        }
                
                        if (this.hargaTvSatuan === null) {
                            return null;
                        }
                
                        return (
                            this.hargaPsSatuan + this.hargaTvSatuan
                        ) * Number(this.lamaSewa || 0);
                    },
                
                    get pembayaranCashValid() {
                        return this.totalBayar !== null &&
                            Number(this.uangDibayar || 0) >= this.totalBayar;
                    },
                
                    get uangKembalian() {
                        if (this.totalBayar === null) {
                            return 0;
                        }
                
                        return Math.max(
                            Number(this.uangDibayar || 0) - this.totalBayar,
                            0
                        );
                    },
                
                    get kekuranganBayar() {
                        if (this.totalBayar === null) {
                            return 0;
                        }
                
                        return Math.max(
                            this.totalBayar - Number(this.uangDibayar || 0),
                            0
                        );
                    },
                
                    // Validasi pembayaran.
                    get pembayaranValid() {
                        if (
                            this.totalBayar === null ||
                            this.totalBayar <= 0
                        ) {
                            return false;
                        }
                
                        if (this.metodePembayaran === 'cash') {
                            return this.pembayaranCashValid;
                        }
                
                        return this.metodePembayaran === 'qris' &&
                            this.konfirmasiQris;
                    },
                
                    formatRupiah(value) {
                        return new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            maximumFractionDigits: 0
                        }).format(Number(value || 0));
                    },
                
                    resetSimulasi() {
                        this.konfirmasiQris = false;
                    },
                
                    gantiJenisSewa() {
                        this.tempatId = '';
                        this.unitPsId = '';
                        this.unitTvId = '';
                        this.resetSimulasi();
                    }
                }">
                @csrf

                {{-- JENIS PENYEWAAN --}}
                <section class="rounded-lg border border-gray-200 bg-white p-5">
                    <h3 class="font-semibold text-gray-800">
                        Jenis Penyewaan
                    </h3>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        <label class="flex cursor-pointer items-start gap-3 rounded-md border p-4"
                            :class="jenisSewa === 'di_tempat'
                                ?
                                'border-blue-500 bg-blue-50' :
                                'border-gray-200'">
                            <input type="radio" name="jenis_sewa" value="di_tempat" x-model="jenisSewa"
                                @change="gantiJenisSewa()" class="mt-1 text-blue-600">

                            <span>
                                <strong class="block text-sm text-gray-800">
                                    Di Tempat
                                </strong>

                                <span class="mt-1 block text-xs text-gray-500">
                                    Pelanggan bermain di rental menggunakan PS dan TV. TV merupakan fasilitas tempat.
                                </span>
                            </span>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 rounded-md border p-4"
                            :class="jenisSewa === 'dibawa_pulang'
                                ?
                                'border-blue-500 bg-blue-50' :
                                'border-gray-200'">
                            <input type="radio" name="jenis_sewa" value="dibawa_pulang" x-model="jenisSewa"
                                @change="gantiJenisSewa()" class="mt-1 text-blue-600">

                            <span>
                                <strong class="block text-sm text-gray-800">
                                    Dibawa Pulang
                                </strong>

                                <span class="mt-1 block text-xs text-gray-500">
                                    PS dibawa pelanggan. TV dapat ditambahkan dengan biaya terpisah.
                                </span>
                            </span>
                        </label>

                    </div>

                    @error('jenis_sewa')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </section>

                {{-- DATA PELANGGAN --}}
                <section class="rounded-lg border border-gray-200 bg-white p-5">
                    <h3 class="font-semibold text-gray-800">
                        Data Pelanggan
                    </h3>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <label for="nama_pelanggan" class="mb-1 block text-sm font-medium text-gray-700">
                                Nama Pelanggan
                            </label>

                            <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                                value="{{ old('nama_pelanggan') }}" maxlength="255" required
                                placeholder="Nama pelanggan"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                            @error('nama_pelanggan')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-show="jenisSewa === 'dibawa_pulang'">
                            <label for="no_hp" class="mb-1 block text-sm font-medium text-gray-700">
                                Nomor HP
                            </label>

                            <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}"
                                maxlength="20" placeholder="08xxxxxxxxxx" :required="jenisSewa === 'dibawa_pulang'"
                                :disabled="jenisSewa !== 'dibawa_pulang'"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                            @error('no_hp')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </section>

                {{-- PILIH TEMPAT --}}
                <section x-show="jenisSewa === 'di_tempat'" class="rounded-lg border border-gray-200 bg-white p-5">
                    <h3 class="font-semibold text-gray-800">
                        Pilih Tempat Bermain
                    </h3>

                    <div class="mt-4">
                        <label for="tempat_id" class="mb-1 block text-sm font-medium text-gray-700">
                            Tempat
                        </label>

                        <select name="tempat_id" id="tempat_id" x-model="tempatId" @change="resetSimulasi()"
                            :required="jenisSewa === 'di_tempat'" :disabled="jenisSewa !== 'di_tempat'"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih tempat</option>

                            @foreach ($daftar_tempat as $tempat)
                                <option value="{{ $tempat->id }}">
                                    {{ $tempat->kode_tempat }}
                                    — {{ $tempat->unitPs->kode_ps }}
                                    / {{ $tempat->unitTv->kode_tv }}
                                </option>
                            @endforeach
                        </select>

                        @error('tempat_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($daftar_tempat->isEmpty())
                            <p class="mt-2 text-xs text-red-600">
                                Tidak ada tempat bermain yang tersedia.
                            </p>
                        @endif
                    </div>
                </section>

                {{-- PILIH UNIT DIBAWA PULANG --}}
                <section x-show="jenisSewa === 'dibawa_pulang'" class="rounded-lg border border-gray-200 bg-white p-5">
                    <h3 class="font-semibold text-gray-800">
                        Pilihan Unit
                    </h3>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <label for="unit_ps_id" class="mb-1 block text-sm font-medium text-gray-700">
                                Unit PlayStation
                            </label>

                            <select name="unit_ps_id" id="unit_ps_id" x-model="unitPsId" @change="resetSimulasi()"
                                :required="jenisSewa === 'dibawa_pulang'" :disabled="jenisSewa !== 'dibawa_pulang'"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih unit PS</option>

                                @foreach ($daftar_ps as $ps)
                                    <option value="{{ $ps->id }}">
                                        {{ $ps->kode_ps }} — {{ $ps->jenis_ps }}
                                    </option>
                                @endforeach
                            </select>

                            @error('unit_ps_id')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            @if ($daftar_ps->isEmpty())
                                <p class="mt-1 text-xs text-red-600">
                                    Tidak ada PS tersedia untuk dibawa pulang.
                                </p>
                            @endif
                        </div>

                        <div>
                            <label for="unit_tv_id" class="mb-1 block text-sm font-medium text-gray-700">
                                Tambahan TV
                                <span class="text-gray-400">(Opsional)</span>
                            </label>

                            <select name="unit_tv_id" id="unit_tv_id" x-model="unitTvId" @change="resetSimulasi()"
                                :disabled="jenisSewa !== 'dibawa_pulang'"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Tanpa TV</option>

                                @foreach ($daftar_tv as $tv)
                                    <option value="{{ $tv->id }}">
                                        {{ $tv->kode_tv }} — {{ $tv->ukuran_inci }} inci
                                    </option>
                                @endforeach
                            </select>

                            @error('unit_tv_id')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- DOKUMEN PELANGGAN --}}
                    <div class="mt-5 border-t border-gray-100 pt-5">
                        <h4 class="text-sm font-semibold text-gray-800">
                            Dokumen Pelanggan
                        </h4>

                        <p class="mt-1 text-xs text-gray-500">
                            KTP dan foto kondisi PS wajib diunggah sebelum unit diserahkan.
                        </p>

                        <div class="mt-4 space-y-4">

                            <div>
                                <label for="ktp" class="mb-1 block text-sm font-medium text-gray-700">
                                    Foto KTP
                                </label>

                                <input type="file" name="ktp" id="ktp"
                                    accept="image/jpeg,image/png,image/webp" :required="jenisSewa === 'dibawa_pulang'"
                                    :disabled="jenisSewa !== 'dibawa_pulang'"
                                    class="block w-full rounded-md border border-gray-300 text-sm file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2.5 file:text-sm file:font-medium">

                                @error('ktp')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="foto_sebelum" class="mb-1 block text-sm font-medium text-gray-700">
                                    Foto Kondisi PS Sebelum Diserahkan
                                </label>

                                <input type="file" name="foto_sebelum[]" id="foto_sebelum"
                                    accept="image/jpeg,image/png,image/webp" multiple
                                    :required="jenisSewa === 'dibawa_pulang'"
                                    :disabled="jenisSewa !== 'dibawa_pulang'"
                                    class="block w-full rounded-md border border-gray-300 text-sm file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2.5 file:text-sm file:font-medium">

                                <p class="mt-1 text-xs text-gray-500">
                                    Bisa mengunggah beberapa foto. Maksimal 10 foto, 5 MB per foto.
                                </p>

                                @error('foto_sebelum')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                @error('foto_sebelum.*')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                </section>

                {{-- DURASI --}}
                <section class="rounded-lg border border-gray-200 bg-white p-5">
                    <h3 class="font-semibold text-gray-800">
                        Durasi Penyewaan
                    </h3>

                    <div class="mt-4 max-w-sm">
                        <label for="lama_sewa" class="mb-1 block text-sm font-medium text-gray-700">
                            Lama Penyewaan
                        </label>

                        <div class="flex gap-2">
                            <input type="number" name="lama_sewa" id="lama_sewa" x-model.number="lamaSewa"
                                @input="resetSimulasi()" min="1" max="999" step="1" required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                            <span
                                class="flex min-w-16 items-center justify-center rounded-md bg-gray-100 px-3 text-sm font-medium text-gray-700"
                                x-text="jenisSewa === 'di_tempat' ? 'Jam' : 'Hari'">
                                Jam
                            </span>
                        </div>

                        @error('lama_sewa')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- RINGKASAN HARGA --}}
                <section class="rounded-lg border border-gray-200 bg-white p-5">
                    <h3 class="font-semibold text-sm text-gray-800">
                        Ringkasan Harga
                    </h3>

                    <div class="mt-4 space-y-3 text-sm">

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">
                                Harga PS per satuan
                            </span>

                            <strong class="text-right text-gray-800"
                                x-text="hargaPsSatuan === null
                                    ? 'Belum tersedia'
                                    : formatRupiah(hargaPsSatuan)">
                                -
                            </strong>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">
                                Harga TV per satuan
                            </span>

                            <strong class="text-right text-gray-800"
                                x-text="
                                    jenisSewa === 'di_tempat'
                                        ? 'Gratis (Fasilitas Tempat)'
                                        : unitTvId === ''
                                            ? 'Tidak menggunakan TV'
                                            : hargaTvSatuan === null
                                                ? 'Belum tersedia'
                                                : formatRupiah(hargaTvSatuan)
                                ">
                                -
                            </strong>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">
                                Durasi
                            </span>

                            <strong class="text-gray-800"
                                x-text="lamaSewa + (jenisSewa === 'di_tempat' ? ' Jam' : ' Hari')">
                                1 Jam
                            </strong>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-semibold text-gray-800">
                                    Total Pembayaran
                                </span>

                                <strong class="text-sm text-blue-700"
                                    x-text="totalBayar === null
                                        ? 'Belum tersedia'
                                        : formatRupiah(totalBayar)">
                                    Rp0
                                </strong>
                            </div>
                        </div>

                    </div>
                </section>

                {{-- PEMBAYARAN --}}
                <section class="rounded-lg border border-gray-200 bg-white p-5">
                    <h3 class="font-semibold text-gray-800">
                        Pembayaran
                    </h3>

                    <div class="mt-4">
                        <p class="mb-2 text-sm font-medium text-gray-700">
                            Metode Pembayaran
                        </p>

                        <div class="flex gap-5">
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="metode_pembayaran" value="cash"
                                    x-model="metodePembayaran" @change="resetSimulasi()" class="text-blue-600"
                                    required>
                                Cash
                            </label>

                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="metode_pembayaran" value="qris"
                                    x-model="metodePembayaran" class="text-blue-600" required>
                                QRIS
                            </label>
                        </div>

                        @error('metode_pembayaran')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PEMBAYARAN CASH --}}
                    <div x-show="metodePembayaran === 'cash'" class="mt-5">
                        <label for="uang_dibayar" class="mb-1 block text-sm font-medium text-gray-700">
                            Uang yang Diterima
                        </label>

                        <div class="flex">
                            <span class="rounded-l-md border border-r-0 bg-gray-50 px-3 py-2 text-sm">
                                Rp
                            </span>

                            <input type="number" name="uang_dibayar" id="uang_dibayar" x-model="uangDibayar"
                                min="0" step="1" :required="metodePembayaran === 'cash'"
                                :disabled="metodePembayaran !== 'cash'" placeholder="Masukkan nominal"
                                class="w-full rounded-r-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        @error('uang_dibayar')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="mt-3 flex justify-between text-sm">
                            <span class="text-gray-500">
                                Kembalian
                            </span>

                            <strong class="text-gray-800" x-text="formatRupiah(uangKembalian)">
                                Rp0
                            </strong>
                        </div>

                        <p x-show="Number(uangDibayar || 0) < totalBayar && totalBayar !== null"
                            class="mt-2 text-xs text-red-600">
                            Uang masih kurang
                            <span x-text="formatRupiah(kekuranganBayar)"></span>.
                        </p>
                    </div>

                    {{-- KOMPONEN QRIS BERSAMA --}}
                    <x-qris-simulasi total-expression="totalBayar" show-expression="metodePembayaran === 'qris'"
                        confirmation-variable="konfirmasiQris" input-name="konfirmasi_qris" />

                    @error('konfirmasi_qris')
                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </section>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse justify-end gap-2 sm:flex-row">

                    <a href="{{ route('kasir.penyewaan.index') }}"
                        class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit" :disabled="!pembayaranValid"
                        class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300">
                        Simpan Penyewaan
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>
