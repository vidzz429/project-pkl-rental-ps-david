<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Harga PS
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white" x-data="{
                jenisSewa: @js(old('jenis_sewa', 'di_tempat')),
                jenisPs: @js(old('jenis_ps', '')),
                daftarJenisPs: @js($jenis_ps_per_sewa),
                kodeUnitPerSewa: @js($kode_unit_per_sewa),
            
                get pilihanJenisPs() {
                    return this.daftarJenisPs[this.jenisSewa] || [];
                },
            
                get kodeUnit() {
                    return this.kodeUnitPerSewa[this.jenisSewa]?.[this.jenisPs] || [];
                }
            }">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Tambah Harga PS
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan harga penyewaan berdasarkan jenis PS.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mx-5 mt-5 rounded-lg border border-red-200 bg-red-50 p-3 sm:mx-6">
                        <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route($prefix . '.harga-sewa.simpan') }}" class="space-y-5 p-5 sm:p-6">
                    @csrf

                    {{-- Jenis Penyewaan --}}
                    <div>
                        <label for="jenis_sewa" class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis Penyewaan
                        </label>

                        <select name="jenis_sewa" id="jenis_sewa" x-model="jenisSewa" @change="jenisPs = ''" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="di_tempat">Sewa Di Tempat</option>
                            <option value="dibawa_pulang">Sewa Dibawa Pulang</option>
                        </select>

                        @error('jenis_sewa')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis PS --}}
                    <div>
                        <label for="jenis_ps" class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis dan Model PS
                        </label>

                        <select name="jenis_ps" id="jenis_ps" x-model="jenisPs" required
                            :disabled="pilihanJenisPs.length === 0"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100">
                            <option value="">Pilih Jenis PS</option>

                            <template x-for="jenis in pilihanJenisPs" :key="jenis">
                                <option :value="jenis" x-text="jenis"></option>
                            </template>
                        </select>

                        @error('jenis_ps')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <template x-if="pilihanJenisPs.length === 0">
                            <p class="mt-1 text-sm text-gray-500">
                                Tidak ada unit PS aktif yang belum memiliki harga untuk jenis penyewaan ini.
                            </p>
                        </template>
                    </div>

                    {{-- Kode Unit --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Kode Unit PS
                        </label>

                        <div class="min-h-12 rounded-lg border border-gray-200 bg-gray-50 p-3">
                            <template x-if="kodeUnit.length > 0">
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="kode in kodeUnit" :key="kode">
                                        <span
                                            class="rounded-md border border-gray-200 bg-white px-2.5 py-1 text-xs text-gray-700"
                                            x-text="kode"></span>
                                    </template>
                                </div>
                            </template>

                            <template x-if="kodeUnit.length === 0">
                                <p class="text-sm text-gray-500">
                                    Pilih jenis PS untuk melihat kode unit.
                                </p>
                            </template>
                        </div>
                    </div>

                    {{-- Harga --}}
                    <div>
                        <label for="harga" class="mb-2 block text-sm font-medium text-gray-700">
                            Harga Sewa PS (Rp)
                        </label>

                        <input type="number" name="harga" id="harga" value="{{ old('harga') }}" min="1"
                            step="1" placeholder="Contoh: 50000" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('harga')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-xs text-gray-500">
                            Di Tempat dihitung per jam. Dibawa Pulang dihitung per hari.
                        </p>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse gap-2 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                        <a href="{{ route($prefix . '.harga-sewa.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Kembali
                        </a>

                        <button type="submit" :disabled="pilihanJenisPs.length === 0"
                            class="inline-flex justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">
                            Simpan Harga
                        </button>

                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
