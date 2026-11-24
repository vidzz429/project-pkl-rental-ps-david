<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Ubah Harga Sewa PS
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Ubah Harga PS
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Ubah jenis PS, jenis penyewaan, atau nominal tarif.
                    </p>
                </div>

                <form method="POST" action="{{ route($prefix . '.harga-sewa.perbarui', $hargaSewa->id) }}"
                    x-data="{
                        jenisSewa: @js(old('jenis_sewa', $hargaSewa->jenis_sewa))
                    }" class="space-y-6 p-6">
                    @csrf
                    @method('PUT')

                    {{-- Jenis penyewaan --}}
                    <div>
                        <label for="jenis_sewa" class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis Penyewaan
                        </label>

                        <select name="jenis_sewa" id="jenis_sewa" x-model="jenisSewa" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
                        <label for="jenis_ps" class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis PS
                        </label>

                        <select name="jenis_ps" id="jenis_ps" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">
                                Pilih Jenis PS
                            </option>

                            @foreach ($daftar_jenis_ps as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_ps', $hargaSewa->jenis_ps) == $jenis)>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>

                        @error('jenis_ps')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div>
                        <label for="harga" class="mb-2 block text-sm font-medium text-gray-700">
                            Harga Sewa PS (Rp)
                        </label>

                        <input type="number" name="harga" id="harga"
                            value="{{ old('harga', $hargaSewa->harga) }}" min="1" step="1" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('harga')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-1 text-sm text-gray-500">
                            Tarif dihitung per
                            <span x-text="jenisSewa === 'di_tempat' ? 'jam' : 'hari'"></span>.
                        </p>
                    </div>

                    {{-- Keterangan --}}
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <p class="text-sm font-medium text-blue-800">
                            Ketentuan Tarif
                        </p>

                        <p x-show="jenisSewa === 'di_tempat'" class="mt-1 text-sm text-blue-700">
                            Harga sudah termasuk penggunaan TV yang disediakan rental.
                        </p>

                        <p x-show="jenisSewa === 'dibawa_pulang'" class="mt-1 text-sm text-blue-700">
                            Harga ini khusus untuk PS. Biaya TV dihitung terpisah berdasarkan ukuran inci.
                        </p>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">
                        <a href="{{ route($prefix . '.harga-sewa.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
