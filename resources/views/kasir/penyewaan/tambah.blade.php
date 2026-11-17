
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Tambah Penyewaan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Buat Transaksi Baru
                    </h1>
                    <p class="mt-1 text-sm text-gray-600">
                        Masukkan data pelanggan dan detail penyewaan.
                    </p>
                </div>

                <a href="{{ route('kasir.penyewaan.index') }}"
                   class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-4">
                    <p class="font-semibold text-red-700">
                        Ada data yang belum sesuai. Periksa kembali formulir.
                    </p>

                    <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('kasir.penyewaan.simpan') }}"
                x-data="{
                    jenisSewa: @js(old('jenis_sewa', 'di_tempat')),
                    pilihanBawaPulang: @js(old('pilihan_bawa_pulang', 'ps_saja')),

                    tempatId: @js((string) old('tempat_id', '')),
                    unitPsId: @js((string) old('unit_ps_id', '')),

                    lamaSewa: @js((int) old('lama_sewa', 1)),
                    metodePembayaran: @js(old('metode_pembayaran', 'cash')),
                    uangDibayar: @js(old('uang_dibayar', '')),

                    jenisPsTempat: @js($daftar_tempat->mapWithKeys(fn ($tempat) => [
                        $tempat->id => $tempat->unitPs->jenis_ps
                    ])),

                    jenisPsUnit: @js($daftar_ps->mapWithKeys(fn ($ps) => [
                        $ps->id => $ps->jenis_ps
                    ])),

                    tarif: @js($daftar_harga->map(fn ($harga) => [
                        'jenis_sewa' => $harga->jenis_sewa,
                        'jenis_ps' => $harga->jenis_ps,
                        'dengan_tv' => (bool) $harga->dengan_tv,
                        'harga' => (float) $harga->harga,
                    ])->values()),

                    get pakaiTempat() {
                        return this.jenisSewa === 'di_tempat' ||
                            (
                                this.jenisSewa === 'dibawa_pulang' &&
                                this.pilihanBawaPulang === 'paket_tempat'
                            );
                    },

                    get jenisPsTerpilih() {
                        if (this.pakaiTempat) {
                            return this.jenisPsTempat[this.tempatId] ?? null;
                        }

                        return this.jenisPsUnit[this.unitPsId] ?? null;
                    },

                    get denganTv() {
                        return this.pakaiTempat;
                    },

                    get hargaSatuan() {
                        const data = this.tarif.find(t =>
                            t.jenis_sewa === this.jenisSewa &&
                            t.jenis_ps === this.jenisPsTerpilih &&
                            t.dengan_tv === this.denganTv
                        );

                        return data ? data.harga : null;
                    },

                    get totalBayar() {
                        if (this.hargaSatuan === null) {
                            return null;
                        }

                        return this.hargaSatuan * Number(this.lamaSewa || 0);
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

                    formatRupiah(value) {
                        return new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            maximumFractionDigits: 0
                        }).format(Number(value || 0));
                    }
                }"
            >
                @csrf

                <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

                    {{-- BAGIAN KIRI --}}
                    <div class="space-y-5 lg:col-span-2">

                        {{-- Jenis penyewaan --}}
                        <div class="rounded-lg border border-gray-200 bg-white p-5">
                            <h3 class="mb-4 font-semibold text-gray-800">
                                1. Jenis Penyewaan
                            </h3>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="flex cursor-pointer items-start gap-3 rounded-md border p-4">
                                    <input
                                        type="radio"
                                        name="jenis_sewa"
                                        value="di_tempat"
                                        x-model="jenisSewa"
                                        class="mt-1 text-blue-600 focus:ring-blue-500"
                                    >

                                    <div>
                                        <p class="font-medium text-gray-800">
                                            Sewa di Tempat
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            PS dan TV otomatis menjadi satu paket.
                                        </p>
                                    </div>
                                </label>

                                <label class="flex cursor-pointer items-start gap-3 rounded-md border p-4">
                                    <input
                                        type="radio"
                                        name="jenis_sewa"
                                        value="dibawa_pulang"
                                        x-model="jenisSewa"
                                        class="mt-1 text-blue-600 focus:ring-blue-500"
                                    >

                                    <div>
                                        <p class="font-medium text-gray-800">
                                            Dibawa Pulang
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Pelanggan membawa unit pulang.
                                        </p>
                                    </div>
                                </label>
                            </div>

                            @error('jenis_sewa')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Data pelanggan --}}
                        <div class="rounded-lg border border-gray-200 bg-white p-5">
                            <h3 class="mb-4 font-semibold text-gray-800">
                                2. Data Pelanggan
                            </h3>

                            <div class="space-y-4">

                                {{-- Nama pelanggan --}}
                                <div>
                                    <label for="nama_pelanggan"
                                           class="mb-1 block text-sm font-medium text-gray-700">
                                        Nama Pelanggan
                                    </label>

                                    <input
                                        type="text"
                                        name="nama_pelanggan"
                                        id="nama_pelanggan"
                                        value="{{ old('nama_pelanggan') }}"
                                        maxlength="255"
                                        required
                                        placeholder="Masukkan nama pelanggan"
                                        oninput="this.value = this.value.replace(/[^\p{L}\s.'’-]/gu, '')"
                                        class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >

                                    @error('nama_pelanggan')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <p class="mt-1 text-xs text-gray-500">
                                        Nama hanya boleh menggunakan huruf dan spasi.
                                    </p>
                                </div>

                                {{-- Nomor HP --}}
                                <div x-show="jenisSewa === 'dibawa_pulang'">
                                    <label for="no_hp"
                                           class="mb-1 block text-sm font-medium text-gray-700">
                                        Nomor HP
                                    </label>

                                    <input
                                        type="tel"
                                        name="no_hp"
                                        id="no_hp"
                                        value="{{ old('no_hp') }}"
                                        maxlength="20"
                                        inputmode="tel"
                                        pattern="\+?[0-9][0-9 ()-]*"
                                        placeholder="Contoh: 081234567890"
                                        :required="jenisSewa === 'dibawa_pulang'"
                                        :disabled="jenisSewa !== 'dibawa_pulang'"
                                        oninput="this.value = this.value.replace(/[^0-9+() -]/g, '').replace(/(?!^)\+/g, '')"
                                        class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >

                                    @error('no_hp')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <p class="mt-1 text-xs text-gray-500">
                                        Nomor HP hanya boleh menggunakan angka.
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- Pilihan dibawa pulang --}}
                        <div
                            x-show="jenisSewa === 'dibawa_pulang'"
                            class="rounded-lg border border-gray-200 bg-white p-5"
                        >
                            <h3 class="mb-4 font-semibold text-gray-800">
                                3. Pilihan Paket Dibawa Pulang
                            </h3>

                            <div class="space-y-3">
                                <label class="flex cursor-pointer items-start gap-3 rounded-md border p-4">
                                    <input
                                        type="radio"
                                        name="pilihan_bawa_pulang"
                                        value="ps_saja"
                                        x-model="pilihanBawaPulang"
                                        @change="tempatId = ''; unitPsId = ''"
                                        :disabled="jenisSewa !== 'dibawa_pulang'"
                                        class="mt-1 text-blue-600 focus:ring-blue-500"
                                    >

                                    <div>
                                        <p class="font-medium text-gray-800">
                                            PS Saja
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Pelanggan hanya membawa unit PS tanpa TV.
                                        </p>
                                    </div>
                                </label>

                                <label class="flex cursor-pointer items-start gap-3 rounded-md border p-4">
                                    <input
                                        type="radio"
                                        name="pilihan_bawa_pulang"
                                        value="paket_tempat"
                                        x-model="pilihanBawaPulang"
                                        @change="tempatId = ''; unitPsId = ''"
                                        :disabled="jenisSewa !== 'dibawa_pulang'"
                                        class="mt-1 text-blue-600 focus:ring-blue-500"
                                    >

                                    <div>
                                        <p class="font-medium text-gray-800">
                                            PS + TV
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Pelanggan membawa PS dan TV yang tersedia di satu tempat.
                                        </p>
                                    </div>
                                </label>
                            </div>

                            @error('pilihan_bawa_pulang')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pilihan unit --}}
                        <div
                            x-show="jenisSewa === 'di_tempat' || jenisSewa === 'dibawa_pulang'"
                            class="rounded-lg border border-gray-200 bg-white p-5"
                        >
                            <h3 class="mb-4 font-semibold text-gray-800">
                                4. Pilihan Unit
                            </h3>

                            {{-- Pilih tempat --}}
                            <div x-show="pakaiTempat">
                                <label for="tempat_id"
                                       class="mb-1 block text-sm font-medium text-gray-700">
                                    Tempat Bermain
                                </label>

                                <select
                                    name="tempat_id"
                                    id="tempat_id"
                                    x-model="tempatId"
                                    :required="pakaiTempat"
                                    :disabled="!pakaiTempat"
                                    class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                                    <option value="">Pilih tempat</option>

                                    @foreach ($daftar_tempat as $tempat)
                                        <option value="{{ $tempat->id }}">
                                            {{ $tempat->kode_tempat }} - {{ $tempat->nama_tempat }}
                                            ({{ $tempat->unitPs->kode_ps }} + {{ $tempat->unitTv->kode_tv }})
                                        </option>
                                    @endforeach
                                </select>

                                @error('tempat_id')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                @if ($daftar_tempat->isEmpty())
                                    <p class="mt-2 text-sm text-red-600">
                                        Belum ada tempat dengan PS dan TV yang tersedia.
                                    </p>
                                @endif

                                <p class="mt-2 text-sm text-gray-500">
                                    PS dan TV otomatis mengikuti tempat yang dipilih.
                                </p>
                            </div>

                            {{-- Pilih PS saja --}}
                            <div x-show="jenisSewa === 'dibawa_pulang' && pilihanBawaPulang === 'ps_saja'">
                                <label for="unit_ps_id"
                                       class="mb-1 block text-sm font-medium text-gray-700">
                                    Unit PlayStation
                                </label>

                                <select
                                    name="unit_ps_id"
                                    id="unit_ps_id"
                                    x-model="unitPsId"
                                    :required="jenisSewa === 'dibawa_pulang' && pilihanBawaPulang === 'ps_saja'"
                                    :disabled="jenisSewa !== 'dibawa_pulang' || pilihanBawaPulang !== 'ps_saja'"
                                    class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                                    <option value="">Pilih unit PS</option>

                                    @foreach ($daftar_ps as $unitPs)
                                        <option value="{{ $unitPs->id }}">
                                            {{ $unitPs->kode_ps }} - {{ $unitPs->jenis_ps }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('unit_ps_id')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                @if ($daftar_ps->isEmpty())
                                    <p class="mt-2 text-sm text-red-600">
                                        Tidak ada unit PS mandiri yang tersedia.
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Informasi KTP --}}
                        <div
                            x-show="jenisSewa === 'dibawa_pulang'"
                            class="rounded-lg border border-amber-200 bg-amber-50 p-5"
                        >
                            <h3 class="font-semibold text-amber-900">
                                Jaminan KTP Asli
                            </h3>

                            <p class="mt-2 text-sm text-amber-800">
                                Pelanggan wajib menyerahkan KTP asli untuk ditahan
                                selama masa penyewaan. KTP dikembalikan setelah
                                unit dikembalikan dan seluruh denda dilunasi.
                            </p>
                        </div>

                        {{-- Durasi --}}
                        <div class="rounded-lg border border-gray-200 bg-white p-5">
                            <h3 class="mb-4 font-semibold text-gray-800">
                                5. Durasi Penyewaan
                            </h3>

                            <label for="lama_sewa"
                                   class="mb-1 block text-sm font-medium text-gray-700">
                                Lama Penyewaan
                            </label>

                            <div class="flex items-center gap-3">
                                <input
                                    type="number"
                                    name="lama_sewa"
                                    id="lama_sewa"
                                    x-model.number="lamaSewa"
                                    min="1"
                                    step="1"
                                    required
                                    class="w-full max-w-xs rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >

                                <span
                                    class="text-sm font-medium text-gray-700"
                                    x-text="jenisSewa === 'di_tempat' ? 'Jam' : 'Hari'"
                                >
                                    Jam
                                </span>
                            </div>

                            @error('lama_sewa')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs text-gray-500">
                                Sewa di tempat dihitung per jam, sedangkan dibawa pulang dihitung per hari.
                            </p>
                        </div>
                    </div>

                    {{-- BAGIAN KANAN --}}
                    <div class="space-y-5">

                        {{-- Ringkasan --}}
                        <div class="rounded-lg border border-gray-200 bg-white p-5">
                            <h3 class="mb-4 font-semibold text-gray-800">
                                Ringkasan Pembayaran
                            </h3>

                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-500">Jenis Sewa</span>
                                    <span class="font-medium text-gray-800"
                                          x-text="jenisSewa === 'di_tempat' ? 'Di Tempat' : 'Dibawa Pulang'">
                                    </span>
                                </div>

                                <div x-show="jenisSewa === 'dibawa_pulang'"
                                     class="flex justify-between gap-3">
                                    <span class="text-gray-500">Paket</span>
                                    <span class="font-medium text-gray-800"
                                          x-text="pilihanBawaPulang === 'ps_saja' ? 'PS Saja' : 'PS + TV'">
                                    </span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-500">Durasi</span>
                                    <span class="font-medium text-gray-800"
                                          x-text="lamaSewa + (jenisSewa === 'di_tempat' ? ' Jam' : ' Hari')">
                                    </span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-500">Harga Satuan</span>
                                    <span class="font-medium text-gray-800"
                                          x-text="hargaSatuan === null ? 'Belum tersedia' : formatRupiah(hargaSatuan)">
                                    </span>
                                </div>

                                <div class="border-t border-gray-200 pt-4">
                                    <p class="text-gray-600">Total Pembayaran</p>
                                    <p class="mt-1 text-2xl font-bold text-blue-600"
                                       x-text="totalBayar === null ? 'Belum tersedia' : formatRupiah(totalBayar)">
                                    </p>
                                </div>
                            </div>

                            <p class="mt-3 text-xs text-gray-500">
                                Pembayaran dilakukan lunas di awal.
                            </p>
                        </div>

                        {{-- Pembayaran --}}
                        <div class="rounded-lg border border-gray-200 bg-white p-5">
                            <h3 class="mb-4 font-semibold text-gray-800">
                                6. Pembayaran
                            </h3>

                            <div class="space-y-3">
                                <label class="flex cursor-pointer items-center gap-2">
                                    <input
                                        type="radio"
                                        name="metode_pembayaran"
                                        value="cash"
                                        x-model="metodePembayaran"
                                        required
                                        class="text-blue-600 focus:ring-blue-500"
                                    >
                                    <span class="text-sm text-gray-700">Cash</span>
                                </label>

                                <label class="flex cursor-pointer items-center gap-2">
                                    <input
                                        type="radio"
                                        name="metode_pembayaran"
                                        value="qris"
                                        x-model="metodePembayaran"
                                        required
                                        class="text-blue-600 focus:ring-blue-500"
                                    >
                                    <span class="text-sm text-gray-700">QRIS</span>
                                </label>
                            </div>

                            @error('metode_pembayaran')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            {{-- Cash --}}
                            <div
                                x-show="metodePembayaran === 'cash'"
                                class="mt-5"
                            >
                                <label for="uang_dibayar"
                                       class="mb-1 block text-sm font-medium text-gray-700">
                                    Uang yang Diterima
                                </label>

                                <input
                                    type="number"
                                    name="uang_dibayar"
                                    id="uang_dibayar"
                                    x-model="uangDibayar"
                                    min="0"
                                    step="1"
                                    :required="metodePembayaran === 'cash'"
                                    :disabled="metodePembayaran !== 'cash'"
                                    placeholder="Masukkan jumlah uang"
                                    class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >

                                @error('uang_dibayar')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="mt-4 rounded-md bg-gray-50 p-3">
                                    <div class="flex justify-between gap-3 text-sm">
                                        <span class="text-gray-600">Kembalian</span>
                                        <span class="font-semibold text-gray-800"
                                              x-text="formatRupiah(uangKembalian)">
                                        </span>
                                    </div>

                                    <p
                                        x-show="totalBayar !== null && uangDibayar !== '' && !pembayaranCashValid"
                                        class="mt-2 text-xs text-red-600"
                                    >
                                        Uang kurang
                                        <span x-text="formatRupiah(kekuranganBayar)"></span>.
                                    </p>

                                    <p
                                        x-show="pembayaranCashValid && totalBayar !== null"
                                        class="mt-2 text-xs text-green-700"
                                    >
                                        Uang sudah mencukupi.
                                    </p>
                                </div>
                            </div>

                            {{-- QRIS --}}
                            <div
                                x-show="metodePembayaran === 'qris'"
                                class="mt-4 rounded-md bg-blue-50 p-3 text-sm text-blue-800"
                            >
                                Pastikan pembayaran QRIS sudah berhasil diterima
                                sebelum menyimpan transaksi.
                            </div>
                        </div>

                        {{-- Tombol --}}
                        <div class="space-y-3">
                            <button
                                type="submit"
                                :disabled="
                                    totalBayar === null ||
                                    totalBayar <= 0 ||
                                    (metodePembayaran === 'cash' && !pembayaranCashValid)
                                "
                                class="w-full rounded-md bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400"
                            >
                                Simpan Penyewaan
                            </button>

                            <a href="{{ route('kasir.penyewaan.index') }}"
                               class="block w-full rounded-md border border-gray-300 bg-white px-4 py-3 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Batalkan
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
