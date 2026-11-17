
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Ubah Harga Sewa
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <!-- Judul -->
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Ubah Harga
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Perbarui tarif penyewaan PS.
                    </p>
                </div>

                <!-- Formulir -->
                <form method="POST"
                    action="{{ route('owner.harga-sewa.perbarui', $hargaSewa->id) }}"
                    class="space-y-6 p-6">

                    @csrf
                    @method('PUT')

                    <!-- Jenis Sewa -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis Penyewaan
                        </label>

                        <input type="text"
                            value="{{ $hargaSewa->jenis_sewa === 'di_tempat' ? 'Sewa di Tempat' : 'Sewa Dibawa Pulang' }}"
                            readonly
                            class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-600 shadow-sm">
                    </div>

                    <!-- Pilihan Unit -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Pilihan Unit
                        </label>

                        <input type="text"
                            value="{{ $hargaSewa->jenis_ps }}{{ $hargaSewa->jenis_sewa === 'di_tempat' ? ' (Termasuk TV)' : ($hargaSewa->dengan_tv ? ' + TV' : ' Saja') }}"
                            readonly
                            class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-600 shadow-sm">
                    </div>

                    <!-- Harga -->
                    <div>
                        <label for="harga"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Harga Sewa (Rp)
                        </label>

                        <input type="number"
                            name="harga"
                            id="harga"
                            value="{{ old('harga', $hargaSewa->harga) }}"
                            min="1"
                            step="1"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('harga')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-1 text-sm text-gray-500">
                            Tarif dihitung per {{ $hargaSewa->jenis_sewa === 'di_tempat' ? 'jam' : 'hari' }}.
                        </p>
                    </div>

                    <!-- Tombol -->
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">

                        <a href="{{ route('owner.harga-sewa.index') }}"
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
