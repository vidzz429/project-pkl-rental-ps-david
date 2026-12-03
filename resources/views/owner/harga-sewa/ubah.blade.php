<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Ubah Harga PS
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui tarif penyewaan PS.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                {{-- Judul Form --}}
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Ubah Harga PS
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Perbarui nominal harga penyewaan PS.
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

                <form method="POST" action="{{ route($prefix . '.harga-sewa.perbarui', $hargaSewa->id) }}"
                    class="space-y-5 p-5 sm:p-6">
                    @csrf
                    @method('PUT')

                    {{-- Jenis Penyewaan --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis Penyewaan
                        </label>

                        <input type="text"
                            value="{{ $hargaSewa->jenis_sewa === 'di_tempat' ? 'Sewa Di Tempat' : 'Sewa Dibawa Pulang' }}"
                            readonly
                            class="w-full cursor-not-allowed rounded-lg border-gray-300 bg-gray-100 text-sm text-gray-600">
                    </div>

                    {{-- Jenis dan Model PS --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Jenis dan Model PS
                        </label>

                        <input type="text" value="{{ $hargaSewa->jenis_ps }}" readonly
                            class="w-full cursor-not-allowed rounded-lg border-gray-300 bg-gray-100 text-sm text-gray-600">
                    </div>

                    {{-- Kode Unit --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Kode Unit PS
                        </label>

                        <div class="min-h-12 rounded-lg border border-gray-200 bg-gray-50 p-3">
                            <div class="flex flex-wrap gap-2">
                                @forelse ($kode_unit as $unit)
                                    <span
                                        class="rounded-md border border-gray-200 bg-white px-2.5 py-1 text-xs text-gray-700">
                                        {{ $unit->kode_ps }}
                                        ({{ ucfirst($unit->status) }})
                                    </span>
                                @empty
                                    <span class="text-sm text-gray-500">
                                        Belum ada unit PS untuk jenis ini.
                                    </span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Harga --}}
                    <div>
                        <label for="harga" class="mb-2 block text-sm font-medium text-gray-700">
                            Harga Sewa PS (Rp)
                        </label>

                        <input type="number" name="harga" id="harga"
                            value="{{ old('harga', $hargaSewa->harga) }}" min="1" step="1"
                            placeholder="Masukkan harga sewa" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('harga')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-1 text-xs text-gray-500">
                            {{ $hargaSewa->jenis_sewa === 'di_tempat' ? 'Harga dihitung per jam.' : 'Harga dihitung per hari.' }}
                        </p>
                    </div>

                    {{-- Informasi --}}
                    <div class="border-t border-gray-200 pt-5">
                        <p class="text-sm text-gray-600">
                            Perubahan harga hanya berlaku untuk transaksi baru. Transaksi lama tetap menggunakan harga
                            saat transaksi dibuat.
                        </p>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse gap-2 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                        <a href="{{ route($prefix . '.harga-sewa.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
