
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Ubah Unit TV
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi dan status unit TV.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Ubah Unit TV
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Periksa informasi TV sebelum menyimpan perubahan.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mx-5 mt-5 rounded-lg border border-red-200 bg-red-50 p-4">
                        <p class="mb-2 text-sm font-semibold text-red-700">
                            Periksa kembali data yang dimasukkan:
                        </p>

                        @foreach ($errors->all() as $error)
                            <p class="text-sm text-red-600">
                                {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route($prefix . '.unit-tv.perbarui', $unitTv->id) }}"
                >
                    @csrf
                    @method('PUT')

                    <div class="space-y-5 p-5">

                        @if ($pernahDisewa)
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                                <p class="text-sm font-medium text-amber-800">
                                    TV sudah pernah disewa
                                </p>
                                <p class="mt-1 text-xs leading-relaxed text-amber-700">
                                    Merek dan ukuran terkunci untuk menjaga riwayat penyewaan. Penempatan dan status masih dapat diubah sesuai kondisi unit.
                                </p>
                            </div>
                        @endif

                        {{-- Kode TV --}}
                        <div>
                            <label for="kode_tv" class="mb-2 block text-sm font-medium text-gray-700">
                                Kode TV
                            </label>

                            <input
                                type="text"
                                id="kode_tv"
                                value="{{ $unitTv->kode_tv }}"
                                readonly
                                class="w-full rounded-md border-gray-300 bg-gray-100 text-sm text-gray-600"
                            >

                            <p class="mt-1 text-xs text-gray-500">
                                Kode TV tidak dapat diubah secara manual.
                            </p>
                        </div>

                        {{-- Merek TV --}}
                        <div>
                            <label for="merek_tv" class="mb-2 block text-sm font-medium text-gray-700">
                                Merek TV
                            </label>

                            <input
                                type="text"
                                name="merek_tv"
                                id="merek_tv"
                                value="{{ old('merek_tv', $unitTv->merek_tv) }}"
                                maxlength="50"
                                @readonly($pernahDisewa)
                                required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 {{ $pernahDisewa ? 'bg-gray-100 text-gray-500' : '' }}"
                            >

                            @error('merek_tv')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            @if ($pernahDisewa)
                                <p class="mt-1 text-xs text-gray-500">
                                    Merek tidak dapat diubah karena TV pernah disewa.
                                </p>
                            @endif
                        </div>

                        {{-- Ukuran TV --}}
                        <div>
                            <label for="ukuran_inci" class="mb-2 block text-sm font-medium text-gray-700">
                                Ukuran TV (inci)
                            </label>

                            <div class="flex items-center gap-3">
                                <input
                                    type="number"
                                    name="ukuran_inci"
                                    id="ukuran_inci"
                                    value="{{ old('ukuran_inci', $unitTv->ukuran_inci) }}"
                                    min="1"
                                    max="200"
                                    step="1"
                                    @readonly($pernahDisewa)
                                    required
                                    class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 {{ $pernahDisewa ? 'bg-gray-100 text-gray-500' : '' }}"
                                >

                                <span class="text-sm text-gray-500">
                                    Inci
                                </span>
                            </div>

                            @error('ukuran_inci')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            @if ($pernahDisewa)
                                <p class="mt-1 text-xs text-gray-500">
                                    Ukuran tidak dapat diubah karena TV pernah disewa.
                                </p>
                            @endif
                        </div>

                        {{-- Penempatan TV --}}
                        <div>
                            <label for="penempatan" class="mb-2 block text-sm font-medium text-gray-700">
                                Penempatan TV
                            </label>

                            <select
                                name="penempatan"
                                id="penempatan"
                                required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option
                                    value="di_tempat"
                                    @selected(old('penempatan', $unitTv->penempatan) === 'di_tempat')
                                >
                                    Di Tempat
                                </option>

                                <option
                                    value="dibawa_pulang"
                                    @selected(old('penempatan', $unitTv->penempatan) === 'dibawa_pulang')
                                    @disabled($masihTerpasang && $unitTv->penempatan !== 'dibawa_pulang')
                                >
                                    Dibawa Pulang
                                </option>
                            </select>

                            @error('penempatan')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            @if ($masihTerpasang)
                                <p class="mt-1 text-xs text-amber-600">
                                    TV masih terpasang pada Tempat. Lepaskan atau ganti TV melalui menu Tempat terlebih dahulu sebelum memindahkannya ke Dibawa Pulang.
                                </p>
                            @else
                                <p class="mt-1 text-xs text-gray-500">
                                    Penempatan TV boleh diubah sesuai kebutuhan rental.
                                </p>
                            @endif
                        </div>

                        {{-- Status TV --}}
                        <div>
                            <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                                Status TV
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="status"
                                id="status"
                                required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option
                                    value="tersedia"
                                    @selected(old('status', $unitTv->status) === 'tersedia')
                                >
                                    Tersedia
                                </option>

                                <option
                                    value="perbaikan"
                                    @selected(old('status', $unitTv->status) === 'perbaikan')
                                >
                                    Perbaikan
                                </option>

                                <option
                                    value="nonaktif"
                                    @selected(old('status', $unitTv->status) === 'nonaktif')
                                    @disabled($masihTerpasang)
                                >
                                    Nonaktif
                                </option>
                            </select>

                            @error('status')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            @if ($masihTerpasang)
                                <p class="mt-1 text-xs text-amber-600">
                                    Lepaskan TV dari Tempat terlebih dahulu sebelum menonaktifkannya.
                                </p>
                            @endif
                        </div>

                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:flex-row sm:justify-end">

                        <a
                            href="{{ route($prefix . '.unit-tv.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
                        >
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>

</x-app-layout>
