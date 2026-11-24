<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ubah Unit TV
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                <form method="POST" action="{{ route($prefix . '.unit-tv.perbarui', $unitTv->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Kode TV
                            </label>

                            <input type="text" value="{{ $unitTv->kode_tv }}" readonly
                                class="w-full rounded-lg border-gray-300 bg-gray-100">

                            <p class="text-xs text-gray-500 mt-1">
                                Kode dibuat ulang otomatis jika merek TV diganti.
                            </p>
                        </div>

                        <div>
                            <label for="merek_tv" class="block text-sm font-medium text-gray-700 mb-1">
                                Merek TV
                            </label>

                            <input type="text" name="merek_tv" id="merek_tv"
                                value="{{ old('merek_tv', $unitTv->merek_tv) }}" maxlength="50" required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                            @error('merek_tv')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ukuran_inci" class="block text-sm font-medium text-gray-700 mb-1">
                                Ukuran TV
                            </label>

                            <div class="flex items-center gap-3">
                                <input type="number" name="ukuran_inci" id="ukuran_inci"
                                    value="{{ old('ukuran_inci', $unitTv->ukuran_inci) }}" min="1" max="200"
                                    required
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                                <span class="text-sm text-gray-600">Inci</span>
                            </div>

                            @error('ukuran_inci')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="penempatan" class="block text-sm font-medium text-gray-700 mb-1">
                                Penempatan TV
                            </label>

                            <select name="penempatan" id="penempatan" required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="di_tempat" @selected(old('penempatan', $unitTv->penempatan) === 'di_tempat')>
                                    Di Tempat
                                </option>

                                <option value="dibawa_pulang" @selected(old('penempatan', $unitTv->penempatan) === 'dibawa_pulang') @disabled($masihTerpasang)>
                                    Dibawa Pulang{{ $masihTerpasang ? ' — lepaskan dari Tempat dahulu' : '' }}
                                </option>
                            </select>

                            @error('penempatan')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror

                            @if ($masihTerpasang)
                                <p class="text-xs text-orange-600 mt-1">
                                    TV ini masih terpasang pada Tempat. Ganti TV di
                                    menu Tempat terlebih dahulu sebelum
                                    memindahkannya ke Dibawa Pulang.
                                </p>
                            @endif
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                Status TV
                            </label>

                            <select name="status" id="status" required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="tersedia" @selected(old('status', $unitTv->status) === 'tersedia')>
                                    Tersedia
                                </option>

                                <option value="perbaikan" @selected(old('status', $unitTv->status) === 'perbaikan')>
                                    Perbaikan
                                </option>
                            </select>

                            @error('status')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3">
                            <a href="{{ route($prefix . '.unit-tv.index') }}"
                                class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                                Batal
                            </a>

                            <button type="submit"
                                class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                                Simpan Perubahan
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
