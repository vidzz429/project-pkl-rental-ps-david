<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Pengeluaran
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Catat pengeluaran operasional rental PS.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                {{-- Judul Form --}}
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Formulir Pengeluaran
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Isi informasi pengeluaran dengan benar.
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

                <form method="POST" action="{{ route($prefix . '.keuangan.pengeluaran.simpan') }}"
                    enctype="multipart/form-data" class="space-y-5 p-5 sm:p-6">
                    @csrf

                    {{-- Kategori --}}
                    <div>
                        <label for="kategori" class="mb-2 block text-sm font-medium text-gray-700">
                            Kategori Pengeluaran
                        </label>

                        <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}"
                            maxlength="100" required placeholder="Contoh: Listrik, WiFi, Perawatan PS"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('kategori')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="keterangan" class="mb-2 block text-sm font-medium text-gray-700">
                            Keterangan
                        </label>

                        <textarea id="keterangan" name="keterangan" rows="3" maxlength="1000" required
                            placeholder="Tuliskan rincian pengeluaran..."
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Jumlah --}}
                    <div>
                        <label for="jumlah" class="mb-2 block text-sm font-medium text-gray-700">
                            Jumlah Pengeluaran (Rp)
                        </label>

                        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="1"
                            step="1" required placeholder="Contoh: 150000"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('jumlah')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div>
                        <label for="tanggal_pengeluaran" class="mb-2 block text-sm font-medium text-gray-700">
                            Tanggal Pengeluaran
                        </label>

                        <input type="date" id="tanggal_pengeluaran" name="tanggal_pengeluaran"
                            value="{{ old('tanggal_pengeluaran', now()->toDateString()) }}" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        @error('tanggal_pengeluaran')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div>
                        <label for="metode_pembayaran" class="mb-2 block text-sm font-medium text-gray-700">
                            Metode Pembayaran
                        </label>

                        <select id="metode_pembayaran" name="metode_pembayaran" required
                            class="w-full rounded-lg border-gray-300 bg-white text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih metode pembayaran</option>
                            <option value="cash" @selected(old('metode_pembayaran') === 'cash')>
                                Tunai
                            </option>
                            <option value="qris" @selected(old('metode_pembayaran') === 'qris')>
                                QRIS
                            </option>
                        </select>

                        @error('metode_pembayaran')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Bukti Pembayaran --}}
                    <div>
                        <label for="bukti_pembayaran" class="mb-2 block text-sm font-medium text-gray-700">
                            Bukti Pembayaran
                            <span class="font-normal text-gray-400">
                                (Opsional)
                            </span>
                        </label>

                        <input type="file" id="bukti_pembayaran" name="bukti_pembayaran"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2 text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200">

                        <p class="mt-2 text-xs text-gray-500">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>

                        @error('bukti_pembayaran')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse gap-2 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                        <a href="{{ route($prefix . '.keuangan.pengeluaran.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                            Simpan Pengeluaran
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
