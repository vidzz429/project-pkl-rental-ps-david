<x-app-layout>

    @php
        $jenisTersimpan = strtoupper(str_replace(['-', '_'], ' ', trim($unitPs->jenis_ps)));

        $bagianJenis = preg_split('/\s+/', $jenisTersimpan, 2);

        $generasiTersimpan = $bagianJenis[0] ?? '';
        $modelTersimpan = $bagianJenis[1] ?? '';
    @endphp

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Ubah Unit PS
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi dan status unit PlayStation.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Ubah Unit PS
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Periksa informasi PS sebelum menyimpan perubahan.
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

                <form method="POST" action="{{ route($prefix . '.unit-ps.perbarui', $unitPs->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5 p-5">

                        @if ($pernahDisewa)
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                                <p class="text-sm font-medium text-amber-800">
                                    PS sudah pernah disewa
                                </p>
                                <p class="mt-1 text-xs leading-relaxed text-amber-700">
                                    Jenis dan model PS terkunci untuk menjaga riwayat penyewaan. Penempatan dan status
                                    masih dapat diubah sesuai kondisi unit.
                                </p>
                            </div>
                        @endif

                        {{-- Kode PS --}}
                        <div>
                            <label for="kode_ps" class="mb-2 block text-sm font-medium text-gray-700">
                                Kode PS
                            </label>

                            <input type="text" id="kode_ps" value="{{ $unitPs->kode_ps }}" readonly
                                class="w-full rounded-md border-gray-300 bg-gray-100 text-sm text-gray-600">

                            <p class="mt-1 text-xs text-gray-500">
                                Kode PS tidak dapat diubah secara manual.
                            </p>
                        </div>

                        @if ($pernahDisewa)
                            {{-- Jenis PS Terkunci --}}
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">
                                    Jenis PS
                                </label>

                                <input type="text" value="{{ $generasiTersimpan }}" readonly
                                    class="w-full rounded-md border-gray-300 bg-gray-100 text-sm text-gray-500">
                                <p class="mt-1 text-xs text-gray-500">
                                    Jenis PS tidak dapat diubah karena sudah pernah disewa.
                                </p>
                            </div>

                            {{-- Model PS Terkunci --}}
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">
                                    Model PS
                                </label>

                                <input type="text" value="{{ $modelTersimpan ?: '-' }}" readonly
                                    class="w-full rounded-md border-gray-300 bg-gray-100 text-sm text-gray-500">
                                <p class="mt-1 text-xs text-gray-500">
                                    Model PS tidak dapat diubah karena sudah pernah disewa.
                                </p>
                            </div>
                        @else
                            {{-- Jenis PS --}}
                            <div>
                                <label for="generasi_ps" class="mb-2 block text-sm font-medium text-gray-700">
                                    Jenis PS
                                    <span class="text-red-500">*</span>
                                </label>

                                <input type="text" name="generasi_ps" id="generasi_ps"
                                    value="{{ old('generasi_ps', $generasiTersimpan) }}" placeholder="Contoh: PS3"
                                    maxlength="15" required oninput="this.value = this.value.toUpperCase()"
                                    class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                                @error('generasi_ps')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Model PS --}}
                            <div>
                                <label for="model_ps" class="mb-2 block text-sm font-medium text-gray-700">
                                    Model PS
                                    <span class="text-red-500">*</span>
                                </label>

                                <input type="text" name="model_ps" id="model_ps"
                                    value="{{ old('model_ps', $modelTersimpan) }}"
                                    placeholder="Contoh: Slim, Fat, Super Slim, Pro" maxlength="30" required
                                    oninput="this.value = this.value.toUpperCase()"
                                    class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                                @error('model_ps')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        @endif

                        {{-- Penempatan PS --}}
                        <div>
                            <label for="penempatan" class="mb-2 block text-sm font-medium text-gray-700">
                                Penempatan PS
                                <span class="text-red-500">*</span>
                            </label>

                            <select name="penempatan" id="penempatan" required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="di_tempat" @selected(old('penempatan', $unitPs->penempatan) === 'di_tempat')>
                                    Di Tempat
                                </option>

                                <option value="dibawa_pulang" @selected(old('penempatan', $unitPs->penempatan) === 'dibawa_pulang') @disabled($masihTerpasang && $unitPs->penempatan !== 'dibawa_pulang')>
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
                                    PS masih terpasang pada Tempat. Lepaskan atau ganti PS melalui menu Tempat terlebih
                                    dahulu sebelum memindahkannya ke Dibawa Pulang.
                                </p>
                            @else
                                <p class="mt-1 text-xs text-gray-500">
                                    Penempatan PS boleh diubah sesuai kebutuhan rental.
                                </p>
                            @endif
                        </div>

                        {{-- Status PS --}}
                        <div>
                            <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                                Status PS
                                <span class="text-red-500">*</span>
                            </label>

                            <select name="status" id="status" required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="tersedia" @selected(old('status', $unitPs->status) === 'tersedia')>
                                    Tersedia
                                </option>

                                <option value="perbaikan" @selected(old('status', $unitPs->status) === 'perbaikan')>
                                    Perbaikan
                                </option>

                                <option value="nonaktif" @selected(old('status', $unitPs->status) === 'nonaktif') @disabled($masihTerpasang)>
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
                                    Lepaskan PS dari Tempat terlebih dahulu sebelum menonaktifkannya.
                                </p>
                            @endif
                        </div>

                    </div>

                    <div
                        class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:flex-row sm:justify-end">

                        <a href="{{ route($prefix . '.unit-ps.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>

</x-app-layout>
