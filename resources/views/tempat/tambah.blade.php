@php
    $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';

    $pilihanPs = $daftar_ps ?? ($daftarPs ?? ($daftar_unit_ps ?? ($daftarUnitPs ?? collect())));

    $pilihanTv = $daftar_tv ?? ($daftarTv ?? ($daftar_unit_tv ?? ($daftarUnitTv ?? collect())));
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Tempat
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan tempat baru beserta pasangan PS dan TV.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">

            <div class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8">

                <div class="mb-6 border-b border-gray-100 pb-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Informasi Tempat
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Lengkapi informasi di bawah ini.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                        <p class="text-sm font-medium text-red-700">
                            Periksa kembali data yang dimasukkan.
                        </p>
                    </div>
                @endif

                <form action="{{ route($prefix . '.tempat.simpan') }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Nama Tempat --}}
                    <div>
                        <label for="nama_tempat" class="mb-2 block text-sm font-medium text-gray-700">
                            Nama Tempat
                        </label>

                        <input type="text" id="nama_tempat" name="nama_tempat" value="{{ old('nama_tempat') }}"
                            placeholder="Contoh: Tempat 01" maxlength="100" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        @error('nama_tempat')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pilih PS --}}
                    <div>
                        <label for="unit_ps_id" class="mb-2 block text-sm font-medium text-gray-700">
                            Pilih Unit PS
                        </label>

                        <select id="unit_ps_id" name="unit_ps_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="">Pilih unit PS</option>

                            @foreach ($pilihanPs as $unitPs)
                                <option value="{{ $unitPs->id }}" @selected(old('unit_ps_id') == $unitPs->id)>
                                    {{ $unitPs->kode_ps }} - {{ $unitPs->jenis_ps }}
                                </option>
                            @endforeach
                        </select>

                        @error('unit_ps_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($pilihanPs->isEmpty())
                            <p class="mt-2 text-xs text-orange-600">
                                Belum ada PS tersedia untuk ditempatkan.
                            </p>
                        @else
                            <p class="mt-2 text-xs text-gray-500">
                                Hanya PS yang tersedia dan memiliki penempatan Di Tempat yang dapat dipilih.
                            </p>
                        @endif
                    </div>

                    {{-- Pilih TV --}}
                    <div>
                        <label for="unit_tv_id" class="mb-2 block text-sm font-medium text-gray-700">
                            Pilih Unit TV
                        </label>

                        <select id="unit_tv_id" name="unit_tv_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="">Pilih unit TV</option>

                            @foreach ($pilihanTv as $unitTv)
                                <option value="{{ $unitTv->id }}" @selected(old('unit_tv_id') == $unitTv->id)>
                                    {{ $unitTv->kode_tv }} - {{ $unitTv->merek_tv }} - {{ $unitTv->ukuran_inci }} inci
                                </option>
                            @endforeach
                        </select>

                        @error('unit_tv_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($pilihanTv->isEmpty())
                            <p class="mt-2 text-xs text-orange-600">
                                Belum ada TV tersedia untuk ditempatkan.
                            </p>
                        @else
                            <p class="mt-2 text-xs text-gray-500">
                                Hanya TV yang tersedia dan memiliki penempatan Di Tempat yang dapat dipilih.
                            </p>
                        @endif
                    </div>

                    {{-- Informasi --}}
                    <div class="rounded-lg border border-blue-100 bg-blue-50 px-4 py-3">
                        <p class="text-sm font-medium text-blue-800">
                            Informasi
                        </p>
                        <p class="mt-1 text-sm text-blue-700">
                            Kode Tempat akan dibuat otomatis. Tempat baru akan langsung memiliki status Aktif.
                        </p>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route($prefix . '.tempat.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Tempat
                        </button>

                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
