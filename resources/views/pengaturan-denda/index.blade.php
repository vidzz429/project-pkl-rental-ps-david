
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Pengaturan Denda
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Atur tarif keterlambatan dan patokan denda kerusakan.
            </p>
        </div>
    </x-slot>

    @php
        $peran = auth()->user()->peran;
        $prefix = $peran === 'cashier' ? 'kasir' : $peran;
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- PESAN BERHASIL --}}
            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- PESAN ERROR --}}
            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-3">
                    <p class="mb-2 text-sm font-medium text-red-700">
                        Periksa kembali data yang dimasukkan.
                    </p>

                    <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- PENGATURAN DENDA --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Pengaturan Denda
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Tarif keterlambatan dan nominal patokan kerusakan perangkat.
                    </p>
                </div>

                @if ($bisaMengubah)

                    <form
                        action="{{ route($prefix . '.pengaturan-denda.perbarui') }}"
                        method="POST"
                        class="space-y-6 p-5 sm:p-6"
                    >
                        @csrf
                        @method('PUT')

                        {{-- DENDA KETERLAMBATAN --}}
                        <div>
                            <h4 class="mb-4 text-sm font-semibold text-gray-800">
                                Denda Keterlambatan
                            </h4>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                {{-- TARIF PER JAM --}}
                                <div>
                                    <label
                                        for="tarif_per_jam"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Denda Keterlambatan per Jam
                                    </label>

                                    <div class="flex">
                                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 px-3 text-sm text-gray-600">
                                            Rp
                                        </span>

                                        <input
                                            type="number"
                                            id="tarif_per_jam"
                                            name="tarif_per_jam"
                                            min="0"
                                            step="1"
                                            required
                                            value="{{ old('tarif_per_jam', $pengaturanDenda->tarif_per_jam) }}"
                                            class="w-full rounded-r-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                                        >
                                    </div>

                                    @error('tarif_per_jam')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- TOLERANSI --}}
                                <div>
                                    <label
                                        for="toleransi_menit"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Toleransi Keterlambatan
                                    </label>

                                    <div class="flex">
                                        <input
                                            type="number"
                                            id="toleransi_menit"
                                            name="toleransi_menit"
                                            min="0"
                                            max="1440"
                                            required
                                            value="{{ old('toleransi_menit', $pengaturanDenda->toleransi_menit) }}"
                                            class="w-full rounded-l-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                                        >

                                        <span class="inline-flex items-center rounded-r-lg border border-l-0 border-gray-300 bg-gray-50 px-3 text-sm text-gray-600">
                                            Menit
                                        </span>
                                    </div>

                                    @error('toleransi_menit')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </div>


                        {{-- DENDA KERUSAKAN --}}
                        <div class="border-t border-gray-200 pt-6">

                            <h4 class="text-sm font-semibold text-gray-800">
                                Denda Kerusakan
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Tentukan nominal patokan berdasarkan tingkat kerusakan perangkat.
                            </p>

                            <p class="mt-3 rounded-lg border border-blue-100 bg-blue-50 p-3 text-xs leading-relaxed text-blue-700">
                                Gunakan kondisi fisik dan fungsi perangkat sebagai dasar
                                penentuan tingkat kerusakan. Nominal yang diatur di sini
                                menjadi patokan bagi kasir saat memproses pengembalian.
                            </p>
                        </div>


                        {{-- TIGA TINGKAT KERUSAKAN --}}
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                            {{-- KERUSAKAN RINGAN --}}
                            <div class="rounded-xl border border-green-200 bg-white p-4">

                                <div class="mb-3">
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                        Ringan
                                    </span>
                                </div>

                                <h5 class="text-sm font-bold text-gray-800">
                                    Kerusakan Ringan
                                </h5>

                                <p class="mt-2 min-h-24 text-xs leading-relaxed text-gray-500">
                                    Kerusakan kecil yang hanya memengaruhi tampilan luar
                                    dan tidak mengganggu fungsi utama perangkat.
                                </p>

                                <p class="mt-3 text-xs font-semibold text-gray-700">
                                    Contoh kerusakan:
                                </p>

                                <ul class="mt-2 min-h-32 list-inside list-disc space-y-1 text-xs leading-relaxed text-gray-600">
                                    <li>Casing PS tergores atau lecet.</li>
                                    <li>Bodi stik mengalami baret kecil.</li>
                                    <li>Tampilan luar perangkat sedikit rusak.</li>
                                    <li>Tombol sedikit keras tetapi masih berfungsi normal.</li>
                                </ul>

                                <div class="mt-4 border-t border-gray-100 pt-4">
                                    <label
                                        for="denda_kerusakan_ringan"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Nominal Patokan (Rp)
                                    </label>

                                    <input
                                        type="number"
                                        id="denda_kerusakan_ringan"
                                        name="denda_kerusakan_ringan"
                                        min="0"
                                        step="1"
                                        required
                                        value="{{ old('denda_kerusakan_ringan', $pengaturanDenda->denda_kerusakan_ringan) }}"
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-500 focus:ring-green-500"
                                    >

                                    @error('denda_kerusakan_ringan')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>


                            {{-- KERUSAKAN SEDANG --}}
                            <div class="rounded-xl border border-yellow-200 bg-white p-4">

                                <div class="mb-3">
                                    <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                        Sedang
                                    </span>
                                </div>

                                <h5 class="text-sm font-bold text-gray-800">
                                    Kerusakan Sedang
                                </h5>

                                <p class="mt-2 min-h-24 text-xs leading-relaxed text-gray-500">
                                    Kerusakan yang mengganggu sebagian fungsi perangkat,
                                    tetapi masih dapat digunakan atau diperbaiki.
                                </p>

                                <p class="mt-3 text-xs font-semibold text-gray-700">
                                    Contoh kerusakan:
                                </p>

                                <ul class="mt-2 min-h-32 list-inside list-disc space-y-1 text-xs leading-relaxed text-gray-600">
                                    <li>Analog stik mengalami drift.</li>
                                    <li>Tombol stik tidak berfungsi dengan baik.</li>
                                    <li>Kabel HDMI sering terputus atau bermasalah.</li>
                                    <li>Port atau konektor mulai longgar.</li>
                                    <li>Remote TV tidak berfungsi normal.</li>
                                </ul>

                                <div class="mt-4 border-t border-gray-100 pt-4">
                                    <label
                                        for="denda_kerusakan_sedang"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Nominal Patokan (Rp)
                                    </label>

                                    <input
                                        type="number"
                                        id="denda_kerusakan_sedang"
                                        name="denda_kerusakan_sedang"
                                        min="0"
                                        step="1"
                                        required
                                        value="{{ old('denda_kerusakan_sedang', $pengaturanDenda->denda_kerusakan_sedang) }}"
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-yellow-500 focus:ring-yellow-500"
                                    >

                                    @error('denda_kerusakan_sedang')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>


                            {{-- KERUSAKAN BERAT --}}
                            <div class="rounded-xl border border-red-200 bg-white p-4">

                                <div class="mb-3">
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                        Berat
                                    </span>
                                </div>

                                <h5 class="text-sm font-bold text-gray-800">
                                    Kerusakan Berat
                                </h5>

                                <p class="mt-2 min-h-24 text-xs leading-relaxed text-gray-500">
                                    Kerusakan serius yang membuat perangkat tidak dapat
                                    digunakan secara normal atau membutuhkan perbaikan besar.
                                </p>

                                <p class="mt-3 text-xs font-semibold text-gray-700">
                                    Contoh kerusakan:
                                </p>

                                <ul class="mt-2 min-h-32 list-inside list-disc space-y-1 text-xs leading-relaxed text-gray-600">
                                    <li>PS tidak dapat dinyalakan.</li>
                                    <li>Motherboard atau komponen utama rusak.</li>
                                    <li>Layar TV pecah.</li>
                                    <li>Perangkat mengalami kerusakan akibat cairan.</li>
                                    <li>Terjadi bekas terbakar pada komponen.</li>
                                </ul>

                                <div class="mt-4 border-t border-gray-100 pt-4">
                                    <label
                                        for="denda_kerusakan_berat"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Nominal Patokan (Rp)
                                    </label>

                                    <input
                                        type="number"
                                        id="denda_kerusakan_berat"
                                        name="denda_kerusakan_berat"
                                        min="0"
                                        step="1"
                                        required
                                        value="{{ old('denda_kerusakan_berat', $pengaturanDenda->denda_kerusakan_berat) }}"
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500"
                                    >

                                    @error('denda_kerusakan_berat')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>

                        </div>


                        {{-- KETERANGAN --}}
                        <div class="rounded-lg border border-blue-100 bg-blue-50 px-4 py-3">
                            <p class="text-sm font-semibold text-blue-800">
                                Catatan Pengaturan
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-blue-700">
                                Nominal kerusakan hanya sebagai patokan.
                                Kasir tetap menentukan nominal denda aktual
                                berdasarkan kondisi barang yang diperiksa.
                                Kerusakan harus dicatat secara jelas dan didukung
                                dokumentasi apabila diperlukan.
                            </p>
                        </div>


                        {{-- TOMBOL SIMPAN --}}
                        <div class="flex justify-end border-t border-gray-200 pt-5">
                            <button
                                type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
                            >
                                Simpan Pengaturan
                            </button>
                        </div>

                    </form>

                @else

                    {{-- ================================================= --}}
                    {{-- TAMPILAN KHUSUS KASIR --}}
                    {{-- ================================================= --}}

                    <div class="space-y-6 p-5 sm:p-6">

                        {{-- DENDA KETERLAMBATAN --}}
                        <div>
                            <h4 class="mb-4 text-sm font-semibold text-gray-800">
                                Denda Keterlambatan
                            </h4>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                <div>
                                    <p class="text-sm text-gray-500">
                                        Denda Keterlambatan per Jam
                                    </p>

                                    <p class="mt-2 text-lg font-semibold text-gray-800">
                                        Rp{{ number_format($pengaturanDenda->tarif_per_jam, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-500">
                                        Toleransi Keterlambatan
                                    </p>

                                    <p class="mt-2 text-lg font-semibold text-gray-800">
                                        {{ $pengaturanDenda->toleransi_menit }} menit
                                    </p>
                                </div>

                            </div>
                        </div>


                        {{-- PATOKAN DENDA KERUSAKAN --}}
                        <div class="border-t border-gray-200 pt-6">

                            <h4 class="text-sm font-semibold text-gray-800">
                                Patokan Denda Kerusakan
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Gunakan keterangan berikut sebagai panduan
                                saat memeriksa kondisi barang yang dikembalikan.
                            </p>

                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">

                                {{-- RINGAN --}}
                                <div class="rounded-lg border border-green-200 bg-green-50 p-4">
                                    <p class="text-sm font-bold text-green-800">
                                        Kerusakan Ringan
                                    </p>

                                    <p class="mt-2 text-xs leading-relaxed text-green-700">
                                        Kerusakan kecil yang tidak mengganggu
                                        fungsi utama perangkat.
                                    </p>

                                    <p class="mt-2 text-xs font-semibold text-green-800">
                                        Contoh:
                                    </p>

                                    <ul class="mt-1 list-inside list-disc space-y-1 text-xs text-green-700">
                                        <li>Goresan casing PS.</li>
                                        <li>Bodi stik lecet.</li>
                                        <li>Baret kecil.</li>
                                        <li>Kerusakan tampilan luar.</li>
                                    </ul>

                                    <div class="mt-4 border-t border-green-200 pt-3">
                                        <p class="text-xs text-green-700">
                                            Patokan denda
                                        </p>

                                        <p class="mt-1 text-lg font-bold text-green-800">
                                            Rp{{ number_format($pengaturanDenda->denda_kerusakan_ringan, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>


                                {{-- SEDANG --}}
                                <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                                    <p class="text-sm font-bold text-yellow-800">
                                        Kerusakan Sedang
                                    </p>

                                    <p class="mt-2 text-xs leading-relaxed text-yellow-700">
                                        Kerusakan yang mengganggu sebagian
                                        fungsi perangkat, tetapi masih bisa diperbaiki.
                                    </p>

                                    <p class="mt-2 text-xs font-semibold text-yellow-800">
                                        Contoh:
                                    </p>

                                    <ul class="mt-1 list-inside list-disc space-y-1 text-xs text-yellow-700">
                                        <li>Analog stik drift.</li>
                                        <li>Tombol tidak normal.</li>
                                        <li>Kabel HDMI bermasalah.</li>
                                        <li>Konektor longgar.</li>
                                        <li>Remote TV bermasalah.</li>
                                    </ul>

                                    <div class="mt-4 border-t border-yellow-200 pt-3">
                                        <p class="text-xs text-yellow-700">
                                            Patokan denda
                                        </p>

                                        <p class="mt-1 text-lg font-bold text-yellow-800">
                                            Rp{{ number_format($pengaturanDenda->denda_kerusakan_sedang, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>


                                {{-- BERAT --}}
                                <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                                    <p class="text-sm font-bold text-red-800">
                                        Kerusakan Berat
                                    </p>

                                    <p class="mt-2 text-xs leading-relaxed text-red-700">
                                        Kerusakan serius yang membuat perangkat
                                        tidak dapat digunakan secara normal.
                                    </p>

                                    <p class="mt-2 text-xs font-semibold text-red-800">
                                        Contoh:
                                    </p>

                                    <ul class="mt-1 list-inside list-disc space-y-1 text-xs text-red-700">
                                        <li>PS tidak menyala.</li>
                                        <li>Motherboard rusak.</li>
                                        <li>Layar TV pecah.</li>
                                        <li>Kerusakan akibat cairan.</li>
                                        <li>Komponen terbakar.</li>
                                    </ul>

                                    <div class="mt-4 border-t border-red-200 pt-3">
                                        <p class="text-xs text-red-700">
                                            Patokan denda
                                        </p>

                                        <p class="mt-1 text-lg font-bold text-red-800">
                                            Rp{{ number_format($pengaturanDenda->denda_kerusakan_berat, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>


                        {{-- CATATAN KASIR --}}
                        <div class="border-t border-gray-200 pt-5">
                            <p class="text-sm font-semibold text-gray-800">
                                Catatan Pemeriksaan
                            </p>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                Periksa fungsi dan kondisi fisik perangkat sebelum
                                menentukan tingkat kerusakan. Contoh di atas merupakan
                                pedoman pemeriksaan, bukan penetapan otomatis nominal denda.
                                Nominal aktual mengikuti hasil pemeriksaan dan patokan
                                yang ditetapkan Owner atau Admin.
                            </p>
                        </div>

                    </div>

                @endif

            </div>


            {{-- ================================================= --}}
            {{-- RIWAYAT PERUBAHAN DENDA --}}
            {{-- ================================================= --}}

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Riwayat Perubahan Denda
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Menampilkan 10 perubahan pengaturan denda terakhir.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-[1000px] w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">
                                    Waktu
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">
                                    Pengubah
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">
                                    Denda per Jam
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">
                                    Toleransi
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">
                                    Ringan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">
                                    Sedang
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">
                                    Berat
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">

                            @forelse ($riwayatPerubahan as $riwayat)

                                <tr class="hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $riwayat->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        {{ $riwayat->pengubah?->name ?? 'Tidak tersedia' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        @if (!is_null(data_get($riwayat, 'tarif_per_jam')))
                                            Rp{{ number_format($riwayat->tarif_per_jam, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        @if (!is_null(data_get($riwayat, 'toleransi_menit')))
                                            {{ $riwayat->toleransi_menit }} menit
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        Rp{{ number_format((float) $riwayat->denda_kerusakan_ringan, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        Rp{{ number_format((float) $riwayat->denda_kerusakan_sedang, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                        Rp{{ number_format((float) $riwayat->denda_kerusakan_berat, 0, ',', '.') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">
                                        Belum ada riwayat perubahan pengaturan denda.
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
