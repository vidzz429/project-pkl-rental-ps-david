<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Tambah Tempat
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            @php
                $awalanRoute = auth()->user()->peran === 'owner' ? 'owner' : 'admin';
            @endphp

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- Judul --}}
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Tambah Tempat
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Tambahkan tempat bermain beserta unit PS dan TV.
                    </p>
                </div>

                {{-- Formulir --}}
                <form method="POST" action="{{ route($awalanRoute . '.tempat.simpan') }}" class="space-y-6 p-6">

                    @csrf

                    {{-- Nama Tempat --}}
                    <div>
                        <label for="nama_tempat" class="mb-2 block text-sm font-medium text-gray-700">
                            Nama Tempat
                        </label>

                        <input type="text" name="nama_tempat" id="nama_tempat" value="{{ old('nama_tempat') }}"
                            placeholder="Contoh: Tempat 1" maxlength="100" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('nama_tempat')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Pilih PS --}}
                    <div>
                        <label for="unit_ps_id" class="mb-2 block text-sm font-medium text-gray-700">
                            Pilih Unit PS
                        </label>

                        <select name="unit_ps_id" id="unit_ps_id" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                            <option value="">
                                -- Pilih Unit PS --
                            </option>

                            @foreach ($daftar_ps as $unitPs)
                                <option value="{{ $unitPs->id }}"
                                    {{ old('unit_ps_id') == $unitPs->id ? 'selected' : '' }}>
                                    {{ $unitPs->kode_ps }} - {{ $unitPs->jenis_ps }}
                                </option>
                            @endforeach

                        </select>

                        @error('unit_ps_id')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        @if ($daftar_ps->isEmpty())
                            <p class="mt-2 text-sm text-red-600">
                                Tidak ada unit PS tersedia yang belum dipasangkan.
                            </p>
                        @endif
                    </div>

                    {{-- Pilih TV --}}
                    <div>
                        <label for="unit_tv_id" class="mb-2 block text-sm font-medium text-gray-700">
                            Pilih Unit TV
                        </label>

                        <select name="unit_tv_id" id="unit_tv_id" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">

                            <option value="">
                                -- Pilih Unit TV --
                            </option>

                            @foreach ($daftar_tv as $unitTv)
                                <option value="{{ $unitTv->id }}"
                                    {{ old('unit_tv_id') == $unitTv->id ? 'selected' : '' }}>
                                    {{ $unitTv->kode_tv }}
                                </option>
                            @endforeach

                        </select>

                        @error('unit_tv_id')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        @if ($daftar_tv->isEmpty())
                            <p class="mt-2 text-sm text-red-600">
                                Tidak ada unit TV tersedia yang belum dipasangkan.
                            </p>
                        @endif
                    </div>

                    {{-- Informasi --}}
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <p class="text-sm font-medium text-blue-800">
                            Informasi
                        </p>

                        <p class="mt-1 text-sm text-blue-700">
                            Kode tempat akan dibuat otomatis oleh sistem.
                            Setiap tempat menggunakan satu unit PS dan satu unit TV.
                            Unit yang sudah dipasangkan tidak bisa digunakan di tempat lain.
                        </p>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">

                        <a href="{{ route($awalanRoute . '.tempat.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            Batal
                        </a>

                        <button type="submit" @disabled($daftar_ps->isEmpty() || $daftar_tv->isEmpty())
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                            Simpan Tempat
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
