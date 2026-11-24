<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Tambah Harga Sewa TV
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- Judul formulir --}}
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Tambah Harga TV
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan tarif tambahan TV berdasarkan ukuran layar.
                    </p>
                </div>

                {{-- Formulir tambah harga --}}
                <form
                    method="POST"
                    action="{{ route($prefix . '.harga-sewa.tv.simpan') }}"
                    class="space-y-6 p-6"
                >
                    @csrf

                    {{-- Ukuran TV --}}
                    <div
                        x-data="{
                            buka: false,
                            ukuranTerpilih: @js((string) old('ukuran_inci', '')),
                            daftarUkuran: @js($daftar_ukuran_tv)
                        }"
                        @click.outside="buka = false"
                        @keydown.escape.window="buka = false"
                    >
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Ukuran TV
                        </label>

                        <input
                            type="hidden"
                            name="ukuran_inci"
                            :value="ukuranTerpilih"
                        >

                        {{-- Tombol dropdown --}}
                        <button
                            type="button"
                            @click="buka = !buka"
                            @disabled($daftar_ukuran_tv->isEmpty())
                            class="flex w-full items-center justify-between rounded-lg border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:bg-gray-100"
                        >
                            <div class="text-left">
                                <template x-if="ukuranTerpilih">
                                    <div>
                                        <p
                                            class="font-medium text-gray-800"
                                            x-text="ukuranTerpilih + ' inci'"
                                        ></p>

                                        <p
                                            class="mt-1 text-sm text-gray-500"
                                            x-text="(daftarUkuran.find(item => String(item.ukuran_inci) === String(ukuranTerpilih))?.merek_tv || []).join(', ')"
                                        ></p>
                                    </div>
                                </template>

                                <template x-if="!ukuranTerpilih">
                                    <span class="text-gray-500">
                                        Pilih ukuran TV
                                    </span>
                                </template>
                            </div>

                            <svg
                                class="h-5 w-5 text-gray-400"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M5.22 7.22a.75.75 0 0 1 1.06 0L10 10.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.28a.75.75 0 0 1 0-1.06Z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </button>

                        {{-- Isi dropdown --}}
                        <div
                            x-show="buka"
                            x-transition
                            x-cloak
                            class="relative z-20 mt-2 max-h-64 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg"
                        >
                            <template
                                x-for="opsi in daftarUkuran"
                                :key="opsi.ukuran_inci"
                            >
                                <button
                                    type="button"
                                    @click="ukuranTerpilih = String(opsi.ukuran_inci); buka = false"
                                    class="block w-full border-b border-gray-100 px-4 py-3 text-left transition last:border-b-0 hover:bg-gray-50"
                                    :class="String(ukuranTerpilih) === String(opsi.ukuran_inci) ? 'bg-blue-50' : 'bg-white'"
                                >
                                    <p
                                        class="font-semibold text-gray-800"
                                        x-text="opsi.ukuran_inci + ' inci'"
                                    ></p>

                                    <p
                                        class="mt-1 text-sm text-gray-500"
                                        x-text="(opsi.merek_tv || []).join(', ')"
                                    ></p>
                                </button>
                            </template>
                        </div>

                        @error('ukuran_inci')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        @if ($daftar_ukuran_tv->isEmpty())
                            <p class="mt-2 text-sm text-red-600">
                                Belum ada TV untuk dibawa pulang.
                                Tambahkan unit TV terlebih dahulu.
                            </p>
                        @endif
                    </div>

                    {{-- Ketentuan tarif --}}
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <p class="text-sm font-medium text-blue-800">
                            Ketentuan Tarif
                        </p>

                        <p class="mt-1 text-sm text-blue-700">
                            Harga yang dimasukkan adalah tarif TV per hari.
                            Merek TV dengan ukuran inci yang sama menggunakan
                            satu tarif.
                        </p>
                    </div>

                    {{-- Harga TV --}}
                    <div>
                        <label
                            for="harga"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Harga Tambahan TV (Rp)
                        </label>

                        <input
                            type="number"
                            name="harga"
                            id="harga"
                            value="{{ old('harga') }}"
                            min="1"
                            step="1"
                            placeholder="Contoh: 50000"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('harga')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol aksi --}}
                    <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">

                        <a
                            href="{{ route($prefix . '.harga-sewa.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            @disabled($daftar_ukuran_tv->isEmpty())
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400"
                        >
                            Simpan Harga
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>