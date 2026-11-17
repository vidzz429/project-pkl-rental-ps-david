<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Tambah Harga Sewa
            </h2>
        </div>
    </x-slot>
    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                {{-- judulnya --}}
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Tambah Harga
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Masukan tarif penyewaan PS
                    </p>
                </div>

                {{-- formulir --}}
                <form method="POST" action="{{ route('owner.harga-sewa.simpan') }}" x-data="{ jenisSewa: '{{ old('jenis_sewa', 'di_tempat') }}' }"
                    class="space-y-6 p-6">
                    @csrf

                    {{-- jenis sewa --}}
                    <div>
                        <label for="jenis_sewa" class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis Penyewaan
                        </label>

                        <select name="jenis_sewa" id="jenis_sewa" x-model="jenisSewa"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="di_tempat">Sewa Ditempat</option>
                            <option value="dibawa_pulang">Sewa Dibawa Pulang</option>
                        </select>

                        @error('jenis_sewa')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    {{-- jenis ps --}}
                    <div>
                        <label for="jenis_ps" class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis PS
                        </label>
                        <select name="jenis_ps" id="jenis_ps"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="PS3" {{ old('jenis_ps') === 'PS3' ? 'selected' : '' }}>
                                PS3
                            </option>

                            <option value="PS4" {{ old('jenis_ps') === 'PS4' ? 'selected' : '' }}>
                                PS4
                            </option>
                        </select>
                        @error('jenis_ps')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- tambahan tv --}}
                    <div x-show="jenisSewa === 'dibawa_pulang'" x-transition>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="dengan_tv" value="1"
                                {{ old('dengan_tv') ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">

                            <span class="text-sm font-medium text-gray-700">
                                Termasuk TV
                            </span>
                        </label>
                        <p class="mt-1 text-sm text-gray-500">
                            Centang jika penyewaan PS disertai TV.
                        </p>

                        @error('dengan_tv')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- iinformasi durasi --}}
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <p class="text-sm font-medium text-blue-800">
                            Ketentuan Tarif
                        </p>
                        <p class="mt-1 text-sm text-blue-700" x-show="jenisSewa === 'di_tempat'">
                            Harga yang dimasukan adalah tarif per jam.
                            Durasi akan ditentukan oleh kasir saat transaksi.
                        </p>

                        <p class="mt-1 text-sm text-blue-700" x-show="jenisSewa === 'dibawa_pulang'">
                            Harga yang dimasukan adalah tarif perhari.
                        </p>
                    </div>
                    {{-- harga --}}
                    <div>
                        <label for="harga" class="mb-2 block text-sm font-medium text-gray-700">
                            Harga Sewa(Rp)
                        </label>

                        <input type="number" name="harga" value="{{ old('harga') }}" min="1" step="1"
                            placeholder="Contoh:5000"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            required>
                        @error('harga')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justfy-end gap-3 border-t border-gray-500 pt-5">
                        <a href="{{ route('owner.harga-sewa.index') }}"
                            class=" rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Harga
                        </button>
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>
