
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Unit TV
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                {{-- Formulir tambah unit TV --}}
                <form action="{{ route('admin.unit-tv.simpan') }}" method="POST">
                    @csrf

                    {{-- Input merek TV --}}
                    <div class="mb-4">
                        <label for="merek_tv" class="mb-2 block font-medium">
                            Merek TV
                        </label>

                        <input
                            type="text"
                            name="merek_tv"
                            id="merek_tv"
                            value="{{ old('merek_tv') }}"
                            placeholder="Contoh: Samsung, Sony, LG"
                            maxlength="50"
                            required
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('merek_tv')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Input ukuran TV --}}
                    <div class="mb-4">
                        <label for="ukuran_inci" class="mb-2 block font-medium">
                            Ukuran TV (inci)
                        </label>

                        <input
                            type="number"
                            name="ukuran_inci"
                            id="ukuran_inci"
                            value="{{ old('ukuran_inci') }}"
                            placeholder="Contoh: 32"
                            min="1"
                            max="200"
                            step="1"
                            required
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('ukuran_inci')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Memilih penempatan TV --}}
                    <div class="mb-4">
                        <label for="penempatan" class="mb-2 block font-medium">
                            Penempatan TV
                        </label>

                        <select
                            name="penempatan"
                            id="penempatan"
                            required
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Pilih penempatan TV</option>

                            <option value="di_tempat"
                                @selected(old('penempatan') === 'di_tempat')>
                                Di Tempat
                            </option>

                            <option value="dibawa_pulang"
                                @selected(old('penempatan') === 'dibawa_pulang')>
                                Dibawa Pulang
                            </option>
                        </select>

                        @error('penempatan')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Kode TV dibuat otomatis --}}
                    <p class="mb-6 text-sm text-gray-500">
                        Kode TV akan dibuat otomatis berdasarkan merek setelah data disimpan.
                    </p>

                    {{-- Tombol aksi --}}
                    <div class="flex gap-3">
                        <a
                            href="{{ route('admin.unit-tv.index') }}"
                            class="rounded bg-gray-500 px-4 py-2 text-white hover:bg-gray-600"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                        >
                            Simpan TV
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
