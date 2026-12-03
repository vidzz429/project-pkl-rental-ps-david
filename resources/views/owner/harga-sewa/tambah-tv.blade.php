<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Harga TV
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan tarif tambahan penyewaan TV.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                {{-- Judul Form --}}
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Tambah Harga TV
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan harga tambahan TV berdasarkan ukuran layar.
                    </p>
                </div>

                {{-- Pesan Kesalahan --}}
                @if ($errors->any())
                    <div class="mx-5 mt-5 rounded-lg border border-red-200 bg-red-50 p-3 sm:mx-6">
                        <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route($prefix . '.harga-sewa.tv.simpan') }}"
                    class="space-y-5 p-5 sm:p-6">
                    @csrf

                    {{-- Ukuran TV --}}
                    <div>
                        <label for="ukuran_inci" class="mb-2 block text-sm font-medium text-gray-700">
                            Ukuran TV
                        </label>

                        <select name="ukuran_inci" id="ukuran_inci" required @disabled($daftar_ukuran_tv->isEmpty())
                            class="w-full rounded-lg border-gray-300 bg-white text-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100">
                            <option value="">Pilih ukuran TV</option>

                            @foreach ($daftar_ukuran_tv as $opsi)
                                <option value="{{ $opsi['ukuran_inci'] }}" @selected((string) old('ukuran_inci') === (string) $opsi['ukuran_inci'])>
                                    {{ $opsi['ukuran_inci'] }} inci — {{ implode(', ', $opsi['merek_tv']) }}
                                </option>
                            @endforeach
                        </select>

                        @error('ukuran_inci')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        @if ($daftar_ukuran_tv->isEmpty())
                            <p class="mt-2 text-sm text-gray-500">
                                Belum ada ukuran TV aktif yang belum memiliki harga.
                            </p>
                        @else
                            <p class="mt-2 text-xs text-gray-500">
                                Pilih ukuran TV yang akan diberi tarif tambahan.
                            </p>
                        @endif
                    </div>

                    {{-- Harga TV --}}
                    <div>
                        <label for="harga" class="mb-2 block text-sm font-medium text-gray-700">
                            Harga Tambahan TV (Rp)
                        </label>

                        <input type="number" name="harga" id="harga" value="{{ old('harga') }}" min="1"
                            step="1" placeholder="Contoh: 50000" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('harga')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-500">
                            Harga tambahan TV dihitung per hari.
                        </p>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse gap-2 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                        <a href="{{ route($prefix . '.harga-sewa.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Kembali
                        </a>

                        <button type="submit" @disabled($daftar_ukuran_tv->isEmpty())
                            class="inline-flex justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">
                            Simpan Harga
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
