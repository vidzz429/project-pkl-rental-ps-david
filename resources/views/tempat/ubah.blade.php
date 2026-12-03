@php
    $prefix = request()->routeIs('owner.*') ? 'owner' : 'admin';

    $pilihanPs = $daftar_ps ?? ($daftarPs ?? ($daftar_unit_ps ?? ($daftarUnitPs ?? collect())));

    $pilihanTv = $daftar_tv ?? ($daftarTv ?? ($daftar_unit_tv ?? ($daftarUnitTv ?? collect())));

    $ps = $tempat->unitPs;
    $tv = $tempat->unitTv;

    $sedangDigunakan = $ps?->status === 'disewa' || $tv?->status === 'disewa';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Ubah Pasangan Unit
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Atur unit PS dan TV untuk Tempat ini.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">

            <div class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8">

                <div
                    class="mb-6 flex flex-col gap-3 border-b border-gray-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-800">
                            Informasi Tempat
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Kode dan nama Tempat tidak dapat diubah.
                        </p>
                    </div>

                    @if (($tempat->status ?? 'aktif') === 'aktif')
                        <span class="w-fit rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                            Aktif
                        </span>
                    @else
                        <span class="w-fit rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                            Nonaktif
                        </span>
                    @endif
                </div>

                @if (session('success'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                        <p class="text-sm font-medium text-red-700">
                            Periksa kembali pasangan unit yang dipilih.
                        </p>
                    </div>
                @endif

                @if ($sedangDigunakan)
                    <div class="rounded-lg border border-orange-200 bg-orange-50 p-4">
                        <p class="text-sm font-medium text-orange-800">
                            Tempat sedang digunakan.
                        </p>
                        <p class="mt-1 text-sm text-orange-700">
                            Pasangan unit tidak dapat diubah selama penyewaan masih berjalan.
                        </p>
                    </div>
                @else
                    <form action="{{ route($prefix . '.tempat.perbarui', $tempat->id) }}" method="POST"
                        class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Kode Tempat --}}
                        <div>
                            <label for="kode_tempat" class="mb-2 block text-sm font-medium text-gray-700">
                                Kode Tempat
                            </label>

                            <input type="text" id="kode_tempat" value="{{ $tempat->kode_tempat }}" readonly
                                class="w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500">
                        </div>

                        {{-- Nama Tempat --}}
                        <div>
                            <label for="nama_tempat" class="mb-2 block text-sm font-medium text-gray-700">
                                Nama Tempat
                            </label>

                            <input type="text" id="nama_tempat" value="{{ $tempat->nama_tempat }}" readonly
                                class="w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500">
                        </div>

                        {{-- Pilih PS --}}
                        <div>
                            <label for="unit_ps_id" class="mb-2 block text-sm font-medium text-gray-700">
                                Pasangan Unit PS
                            </label>

                            <select id="unit_ps_id" name="unit_ps_id" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">Pilih unit PS</option>

                                @if ($ps && !$pilihanPs->contains('id', $ps->id))
                                    <option value="{{ $ps->id }}" @selected(old('unit_ps_id', $tempat->unit_ps_id) == $ps->id)>
                                        {{ $ps->kode_ps }} - {{ $ps->jenis_ps }} (Pasangan saat ini)
                                    </option>
                                @endif

                                @foreach ($pilihanPs as $unitPs)
                                    <option value="{{ $unitPs->id }}" @selected(old('unit_ps_id', $tempat->unit_ps_id) == $unitPs->id)>
                                        {{ $unitPs->kode_ps }} - {{ $unitPs->jenis_ps }}
                                        @if ($tempat->unit_ps_id == $unitPs->id)
                                            (Pasangan saat ini)
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('unit_ps_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs text-gray-500">
                                Pilih PS yang tersedia dengan penempatan Di Tempat.
                            </p>
                        </div>

                        {{-- Pilih TV --}}
                        <div>
                            <label for="unit_tv_id" class="mb-2 block text-sm font-medium text-gray-700">
                                Pasangan Unit TV
                            </label>

                            <select id="unit_tv_id" name="unit_tv_id" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">Pilih unit TV</option>

                                @if ($tv && !$pilihanTv->contains('id', $tv->id))
                                    <option value="{{ $tv->id }}" @selected(old('unit_tv_id', $tempat->unit_tv_id) == $tv->id)>
                                        {{ $tv->kode_tv }} - {{ $tv->merek_tv }} - {{ $tv->ukuran_inci }} inci
                                        (Pasangan saat ini)
                                    </option>
                                @endif

                                @foreach ($pilihanTv as $unitTv)
                                    <option value="{{ $unitTv->id }}" @selected(old('unit_tv_id', $tempat->unit_tv_id) == $unitTv->id)>
                                        {{ $unitTv->kode_tv }} - {{ $unitTv->merek_tv }} - {{ $unitTv->ukuran_inci }}
                                        inci
                                        @if ($tempat->unit_tv_id == $unitTv->id)
                                            (Pasangan saat ini)
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('unit_tv_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs text-gray-500">
                                Pilih TV yang tersedia dengan penempatan Di Tempat.
                            </p>
                        </div>

                        {{-- Informasi --}}
                        <div class="rounded-lg border border-blue-100 bg-blue-50 px-4 py-3">
                            <p class="text-sm font-medium text-blue-800">
                                Informasi
                            </p>

                            @if (($tempat->status ?? 'aktif') === 'nonaktif')
                                <p class="mt-1 text-sm text-blue-700">
                                    Tempat ini masih Nonaktif. Pasangkan PS dan TV terlebih dahulu, kemudian aktifkan
                                    dari halaman Daftar Tempat.
                                </p>
                            @else
                                <p class="mt-1 text-sm text-blue-700">
                                    Mengganti pasangan unit tidak mengubah kode, nama, atau riwayat penyewaan Tempat.
                                </p>
                            @endif
                        </div>

                        {{-- Tombol --}}
                        <div
                            class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                            <a href="{{ route($prefix . '.tempat.index') }}"
                                class="inline-flex justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                                Kembali
                            </a>

                            <button type="submit"
                                class="inline-flex justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                                Simpan Perubahan
                            </button>

                        </div>
                    </form>
                @endif

                @if ($sedangDigunakan)
                    <div class="mt-6 border-t border-gray-100 pt-6 text-right">
                        <a href="{{ route($prefix . '.tempat.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Kembali
                        </a>
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
