<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Unit TV
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan unit TV baru ke dalam sistem rental.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                {{-- Judul Form --}}
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Tambah Unit TV
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Lengkapi informasi TV yang akan ditambahkan.
                    </p>
                </div>

                <form action="{{ route($prefix . '.unit-tv.simpan') }}" method="POST">
                    @csrf

                    <div class="space-y-5 p-5">

                        {{-- Merek TV --}}
                        <div>
                            <label for="merek_tv" class="mb-2 block text-sm font-medium text-gray-700">
                                Merek TV
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="text" name="merek_tv" id="merek_tv" value="{{ old('merek_tv') }}"
                                placeholder="Contoh: Samsung, LG, Sony" maxlength="50" required autofocus
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                            @error('merek_tv')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Ukuran TV --}}
                        <div>
                            <label for="ukuran_inci" class="mb-2 block text-sm font-medium text-gray-700">
                                Ukuran TV (inci)
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="flex items-center gap-3">
                                <input type="number" name="ukuran_inci" id="ukuran_inci"
                                    value="{{ old('ukuran_inci') }}" placeholder="Contoh: 32" min="1"
                                    max="200" step="1" required
                                    class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                                <span class="text-sm text-gray-500">
                                    Inci
                                </span>
                            </div>

                            @error('ukuran_inci')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Penempatan TV --}}
                        <div>
                            <label for="penempatan" class="mb-2 block text-sm font-medium text-gray-700">
                                Penempatan TV
                                <span class="text-red-500">*</span>
                            </label>

                            <select name="penempatan" id="penempatan" required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih penempatan TV</option>

                                <option value="di_tempat" @selected(old('penempatan') === 'di_tempat')>
                                    Di Tempat
                                </option>

                                <option value="dibawa_pulang" @selected(old('penempatan') === 'dibawa_pulang')>
                                    Dibawa Pulang
                                </option>
                            </select>

                            @error('penempatan')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Informasi Kode TV --}}
                        <div class="rounded-lg border border-blue-100 bg-blue-50 p-4">
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 text-blue-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0ZM9 9a1 1 0 0 1 2 0v4a1 1 0 1 1-2 0V9Zm1-4a1.25 1.25 0 1 0 0 2.5A1.25 1.25 0 0 0 10 5Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-blue-800">
                                        Kode TV dibuat otomatis
                                    </p>
                                    <p class="mt-1 text-xs leading-relaxed text-blue-700">
                                        Sistem akan membuat kode TV berdasarkan merek setelah data berhasil disimpan.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div
                        class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:flex-row sm:justify-end">

                        <a href="{{ route($prefix . '.unit-tv.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan TV
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>

</x-app-layout>
