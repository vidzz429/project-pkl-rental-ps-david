
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Unit PS
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan unit PlayStation baru ke dalam sistem rental.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                {{-- Judul Form --}}
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Tambah Unit PS
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Lengkapi jenis, model, dan penempatan PlayStation.
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route($prefix . '.unit-ps.simpan') }}"
                >
                    @csrf

                    <div class="space-y-5 p-5">

                        {{-- Jenis PS --}}
                        <div>
                            <label
                                for="generasi_ps"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Jenis PS
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="generasi_ps"
                                id="generasi_ps"
                                value="{{ old('generasi_ps') }}"
                                placeholder="Contoh: PS3"
                                maxlength="15"
                                required
                                autofocus
                                oninput="this.value = this.value.toUpperCase()"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >

                            @error('generasi_ps')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Model PS --}}
                        <div>
                            <label
                                for="model_ps"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Model PS
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="model_ps"
                                id="model_ps"
                                value="{{ old('model_ps') }}"
                                placeholder="Contoh: Slim, Fat, Super Slim, Pro"
                                maxlength="30"
                                required
                                oninput="this.value = this.value.toUpperCase()"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >

                            @error('model_ps')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Penempatan PS --}}
                        <div>
                            <label
                                for="penempatan"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Penempatan PS
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="penempatan"
                                id="penempatan"
                                required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option value="">
                                    Pilih penempatan PS
                                </option>

                                <option
                                    value="di_tempat"
                                    @selected(old('penempatan') === 'di_tempat')
                                >
                                    Di Tempat
                                </option>

                                <option
                                    value="dibawa_pulang"
                                    @selected(old('penempatan') === 'dibawa_pulang')
                                >
                                    Dibawa Pulang
                                </option>
                            </select>

                            @error('penempatan')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Informasi Kode PS --}}
                        <div class="rounded-lg border border-blue-100 bg-blue-50 p-4">
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 text-blue-600">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0ZM9 9a1 1 0 0 1 2 0v4a1 1 0 1 1-2 0V9Zm1-4a1.25 1.25 0 1 0 0 2.5A1.25 1.25 0 0 0 10 5Z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-blue-800">
                                        Kode PS dibuat otomatis
                                    </p>
                                    <p class="mt-1 text-xs leading-relaxed text-blue-700">
                                        Sistem akan membuat kode berdasarkan jenis dan model PS setelah data berhasil disimpan.
                                        Contoh: PS3-SLIM-001.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:flex-row sm:justify-end">

                        <a
                            href="{{ route($prefix . '.unit-ps.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
                        >
                            Simpan Unit PS
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>

</x-app-layout>
