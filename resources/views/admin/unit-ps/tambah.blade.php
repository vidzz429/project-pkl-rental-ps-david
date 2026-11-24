
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Unit PS
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                <form method="POST" action="{{ route($prefix . '.unit-ps.simpan') }}">
                    @csrf

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jenis PS
                            </label>

                            <input
                                type="text"
                                name="jenis_ps"
                                value="{{ old('jenis_ps') }}"
                                placeholder="Contoh: PS3, PS4, PS5"
                                maxlength="30"
                                required
                                oninput="this.value = this.value.toUpperCase()"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('jenis_ps')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Penempatan PS
                            </label>

                            <select
                                name="penempatan"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Pilih Penempatan</option>
                                <option value="di_tempat" @selected(old('penempatan') === 'di_tempat')>
                                    Di Tempat
                                </option>
                                <option value="dibawa_pulang" @selected(old('penempatan') === 'dibawa_pulang')>
                                    Dibawa Pulang
                                </option>
                            </select>

                            @error('penempatan')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-600">
                            Kode PS dibuat otomatis setelah unit disimpan.
                            Contoh: PS5-001.
                        </div>

                        <div class="flex justify-end gap-3">
                            <a
                                href="{{ route($prefix . '.unit-ps.index') }}"
                                class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                            >
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700"
                            >
                                Simpan Unit PS
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
