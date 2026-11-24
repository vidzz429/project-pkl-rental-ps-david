<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>

            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Pengaturan Denda
            </h2>
        </div>
    </x-slot>

    @php
        $peran = auth()->user()->peran;

        $prefix = $peran === 'cashier'
            ? 'kasir'
            : $peran;
    @endphp

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- INFORMASI --}}
            <div class="rounded-xl border-l-4 border-blue-600 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-800">
                    Aturan Denda Penyewaan
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-600">
                    Pengaturan ini digunakan untuk menghitung denda
                    keterlambatan pengembalian PS yang dibawa pulang.
                    Setiap kelebihan waktu setelah toleransi dihitung
                    sebagai satu jam denda berikutnya.
                </p>

                <p class="mt-2 text-sm text-gray-600">
                    Denda kerusakan tetap ditentukan oleh Kasir berdasarkan
                    kondisi barang saat dikembalikan.
                </p>
            </div>

            {{-- FORM PENGATURAN --}}
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800">
                    Tarif Denda
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Atur nominal denda dan waktu toleransi keterlambatan.
                </p>

                @if ($bisaMengubah)
                    <form
                        action="{{ route($prefix . '.pengaturan-denda.perbarui') }}"
                        method="POST"
                        class="mt-6 space-y-5"
                    >
                        @csrf
                        @method('PUT')

                        <div>
                            <label
                                for="tarif_per_jam"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Denda Keterlambatan per Jam
                            </label>

                            <div class="flex items-center">
                                <span class="rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 px-4 py-2.5 text-sm text-gray-600">
                                    Rp
                                </span>

                                <input
                                    type="number"
                                    name="tarif_per_jam"
                                    id="tarif_per_jam"
                                    value="{{ old('tarif_per_jam', $pengaturanDenda->tarif_per_jam) }}"
                                    min="0"
                                    max="10000000"
                                    step="1"
                                    required
                                    class="w-full rounded-r-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <p class="mt-1 text-xs text-gray-500">
                                Masukkan angka bulat tanpa koma.
                                Isi 0 apabila denda keterlambatan ingin dinonaktifkan.
                            </p>

                            @error('tarif_per_jam')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label
                                for="toleransi_menit"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Toleransi Keterlambatan
                            </label>

                            <div class="flex items-center">
                                <input
                                    type="number"
                                    name="toleransi_menit"
                                    id="toleransi_menit"
                                    value="{{ old('toleransi_menit', $pengaturanDenda->toleransi_menit) }}"
                                    min="0"
                                    max="1440"
                                    step="1"
                                    required
                                    class="w-full rounded-l-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                >

                                <span class="rounded-r-lg border border-l-0 border-gray-300 bg-gray-50 px-4 py-2.5 text-sm text-gray-600">
                                    Menit
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-gray-500">
                                Contoh: 20 menit berarti pelanggan mendapatkan
                                toleransi selama 20 menit setelah batas pengembalian.
                            </p>

                            @error('toleransi_menit')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="rounded-lg bg-blue-50 p-4 text-sm text-blue-800">
                            Perubahan hanya berlaku untuk transaksi yang dibuat
                            setelah pengaturan disimpan. Transaksi sebelumnya
                            tetap menggunakan aturan yang lama.
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                            >
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                @else
                    <div class="mt-6 space-y-5">
                        <div>
                            <p class="text-sm text-gray-500">
                                Denda Keterlambatan per Jam
                            </p>

                            <p class="mt-1 text-2xl font-bold text-gray-900">
                                Rp{{ number_format($pengaturanDenda->tarif_per_jam, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Toleransi Keterlambatan
                            </p>

                            <p class="mt-1 text-2xl font-bold text-gray-900">
                                {{ $pengaturanDenda->toleransi_menit }} menit
                            </p>
                        </div>

                        <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-600">
                            Kasir hanya dapat melihat pengaturan ini.
                            Perubahan tarif dan toleransi dilakukan oleh Owner atau Admin.
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIWAYAT PERUBAHAN --}}
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="border-b border-gray-200 p-6">
                    <h3 class="font-semibold text-gray-800">
                        Riwayat Perubahan Pengaturan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Menampilkan 10 perubahan pengaturan terbaru.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Waktu
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Diubah Oleh
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-gray-600">
                                    Denda per Jam
                                </th>

                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-gray-600">
                                    Toleransi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($riwayatPerubahan as $riwayat)
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        {{ $riwayat->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        {{ $riwayat->pengubah?->name ?? 'Akun tidak tersedia' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-gray-800">
                                        Rp{{ number_format($riwayat->tarif_per_jam, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right text-sm text-gray-700">
                                        {{ $riwayat->toleransi_menit }} menit
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-sm text-gray-500">
                                        Belum ada perubahan pengaturan denda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>