
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Ubah Harga TV
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- Judul formulir --}}
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Ubah Harga TV
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Perbarui tarif tambahan TV berdasarkan ukuran inci.
                    </p>
                </div>

                {{-- Formulir ubah harga TV --}}
                <form
                    method="POST"
                    action="{{ route($prefix . '.harga-sewa.tv.perbarui', $hargaTv->id) }}"
                    class="space-y-6 p-6"
                >
                    @csrf
                    @method('PUT')

                    {{-- Ukuran TV --}}
                    <div>
                        <label
                            for="ukuran_inci"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Ukuran TV (inci)
                        </label>

                        <input
                            type="number"
                            name="ukuran_inci"
                            id="ukuran_inci"
                            value="{{ old('ukuran_inci', $hargaTv->ukuran_inci) }}"
                            min="1"
                            max="200"
                            step="1"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('ukuran_inci')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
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
                            value="{{ old('harga', $hargaTv->harga) }}"
                            min="1"
                            step="1"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('harga')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-1 text-sm text-gray-500">
                            Tarif tambahan dihitung per hari.
                        </p>
                    </div>

                    {{-- Keterangan --}}
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <p class="text-sm font-medium text-blue-800">
                            Ketentuan Tarif
                        </p>

                        <p class="mt-1 text-sm text-blue-700">
                            Tarif TV berlaku berdasarkan ukuran inci.
                            Merek TV tidak memengaruhi harga sewa.
                        </p>
                    </div>

                    {{-- Tombol aksi --}}
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">

                        <a
                            href="{{ route($prefix . '.harga-sewa.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
                        >
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
