
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Tambah Harga Sewa PS
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- Judul formulir --}}
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Tambah Harga PS
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan tarif penyewaan PlayStation.
                    </p>
                </div>

                {{-- Formulir tambah harga --}}
                <form
                    method="POST"
                    action="{{ route($prefix . '.harga-sewa.simpan') }}"
                    x-data="{ jenisSewa: @js(old('jenis_sewa', 'di_tempat')) }"
                    class="space-y-6 p-6"
                >
                    @csrf

                    {{-- Jenis penyewaan --}}
                    <div>
                        <label
                            for="jenis_sewa"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Jenis Penyewaan
                        </label>

                        <select
                            name="jenis_sewa"
                            id="jenis_sewa"
                            x-model="jenisSewa"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="di_tempat">
                                Sewa Di Tempat
                            </option>

                            <option value="dibawa_pulang">
                                Sewa Dibawa Pulang
                            </option>
                        </select>

                        @error('jenis_sewa')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Jenis PS --}}
                    <div>
                        <label
                            for="jenis_ps"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Jenis PS
                        </label>

                        <select
                            name="jenis_ps"
                            id="jenis_ps"
                            required
                            @disabled($daftar_jenis_ps->isEmpty())
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100"
                        >
                            <option value="">
                                Pilih Jenis PS
                            </option>

                            {{-- Mengambil jenis PS dari tabel unit_ps --}}
                            @foreach ($daftar_jenis_ps as $jenis)
                                <option
                                    value="{{ $jenis }}"
                                    @selected(old('jenis_ps') === $jenis)
                                >
                                    {{ $jenis }}
                                </option>
                            @endforeach

                        </select>

                        @error('jenis_ps')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        @if ($daftar_jenis_ps->isEmpty())
                            <p class="mt-2 text-sm text-red-600">
                                Belum ada unit PS. Tambahkan unit PS terlebih dahulu.
                            </p>
                        @endif
                    </div>

                    {{-- Keterangan tarif --}}
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">

                        <p class="text-sm font-medium text-blue-800">
                            Ketentuan Tarif
                        </p>

                        <p
                            class="mt-1 text-sm text-blue-700"
                            x-show="jenisSewa === 'di_tempat'"
                        >
                            Harga yang dimasukkan adalah tarif per jam.
                            Penggunaan TV di tempat sudah termasuk dalam fasilitas rental.
                        </p>

                        <p
                            class="mt-1 text-sm text-blue-700"
                            x-show="jenisSewa === 'dibawa_pulang'"
                        >
                            Harga yang dimasukkan adalah tarif PS per hari.
                            Biaya TV dihitung terpisah berdasarkan ukuran inci.
                        </p>

                    </div>

                    {{-- Harga PS --}}
                    <div>
                        <label
                            for="harga"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Harga Sewa PS (Rp)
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
                            @disabled($daftar_jenis_ps->isEmpty())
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
