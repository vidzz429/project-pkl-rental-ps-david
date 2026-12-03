
<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Daftar Unit PS
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-6">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- PESAN --}}
            @if (session('success'))
                <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- DATA UNIT PS --}}
            <section class="overflow-hidden rounded-md border border-gray-200 bg-white">

                {{-- JUDUL DAN TOMBOL --}}
                <div class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Data Unit PlayStation
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Daftar dan pengelolaan unit PS.
                        </p>
                    </div>

                    <a
                        href="{{ route($prefix . '.unit-ps.tambah') }}"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        + Tambah Unit PS
                    </a>

                </div>

                {{-- PENCARIAN --}}
                <div class="border-b border-gray-200 p-5">
                    <div class="max-w-sm">

                        <label
                            for="pencarianPS"
                            class="mb-1 block text-sm font-medium text-gray-700"
                        >
                            Cari Unit PS
                        </label>

                        <input
                            type="text"
                            id="pencarianPS"
                            placeholder="Kode atau jenis PS..."
                            class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                    </div>
                </div>

                {{-- TABEL --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[800px] text-left text-sm">

                        <thead class="bg-gray-50 text-xs text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">No.</th>
                                <th class="px-5 py-3 font-medium">Kode PS</th>
                                <th class="px-5 py-3 font-medium">Jenis / Model</th>
                                <th class="px-5 py-3 font-medium">Penempatan</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 font-medium">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="daftarUnitPS" class="divide-y divide-gray-100">

                            @forelse ($daftar_ps as $unit)

                                <tr class="baris-unit-ps hover:bg-gray-50">

                                    {{-- NOMOR --}}
                                    <td class="px-5 py-3 text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- KODE --}}
                                    <td class="whitespace-nowrap px-5 py-3 font-medium text-gray-800">
                                        {{ $unit->kode_ps }}
                                    </td>

                                    {{-- JENIS --}}
                                    <td class="px-5 py-3 text-gray-700">
                                        {{ $unit->jenis_ps }}
                                    </td>

                                    {{-- PENEMPATAN --}}
                                    <td class="px-5 py-3 text-gray-700">
                                        {{ $unit->penempatan === 'di_tempat' ? 'Di Tempat' : 'Dibawa Pulang' }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-5 py-3">

                                        @if ($unit->status === 'tersedia')
                                            <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                                Tersedia
                                            </span>

                                        @elseif ($unit->status === 'disewa')
                                            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                                Disewa
                                            </span>

                                        @elseif ($unit->status === 'perbaikan')
                                            <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                                Perbaikan
                                            </span>

                                        @elseif ($unit->status === 'nonaktif')
                                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                Nonaktif
                                            </span>

                                        @else
                                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                {{ ucfirst(str_replace('_', ' ', $unit->status)) }}
                                            </span>
                                        @endif

                                    </td>

                                    {{-- AKSI --}}
                                    <td class="whitespace-nowrap px-5 py-3">

                                        @if ($unit->status === 'disewa')

                                            <span class="text-xs text-gray-400">
                                                Sedang disewa
                                            </span>

                                        @else

                                            <div class="flex items-center gap-2">

                                                {{-- UBAH --}}
                                                <a
                                                    href="{{ route($prefix . '.unit-ps.ubah', $unit->id) }}"
                                                    class="inline-flex items-center justify-center rounded-md border border-blue-300 bg-white px-3 py-1.5 text-xs font-medium text-blue-600 transition-colors hover:border-blue-600 hover:bg-blue-600 hover:text-white"
                                                >
                                                    Ubah
                                                </a>

                                                {{-- HAPUS --}}
                                                @if ($unit->pernah_disewa)

                                                    <span
                                                        class="text-xs text-gray-400"
                                                        title="PS sudah memiliki riwayat penyewaan."
                                                    >
                                                        Riwayat sewa
                                                    </span>

                                                @else

                                                    <form
                                                        method="POST"
                                                        action="{{ route($prefix . '.unit-ps.hapus', $unit->id) }}"
                                                        onsubmit="return confirm('Yakin ingin menghapus unit PS ini?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                                                        >
                                                            Hapus
                                                        </button>

                                                    </form>

                                                @endif

                                            </div>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">
                                        Belum ada unit PS yang terdaftar.
                                    </td>
                                </tr>

                            @endforelse

                            {{-- PENCARIAN KOSONG --}}
                            <tr id="hasilTidakDitemukan" class="hidden">
                                <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-500">
                                    Unit PS tidak ditemukan.
                                </td>
                            </tr>

                        </tbody>

                    </table>
                </div>

                {{-- TOTAL --}}
                <div class="border-t border-gray-200 px-5 py-3">
                    <p class="text-sm text-gray-500">
                        Total unit PS:

                        <span class="font-semibold text-gray-800">
                            {{ $daftar_ps->count() }} unit
                        </span>
                    </p>
                </div>

            </section>

        </div>
    </div>

    {{-- PENCARIAN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('pencarianPS');
            const daftarBaris = document.querySelectorAll('.baris-unit-ps');
            const pesanKosong = document.getElementById('hasilTidakDitemukan');

            if (!input || !pesanKosong) {
                return;
            }

            input.addEventListener('input', function () {
                const kataKunci = this.value.trim().toLowerCase();
                let jumlahDitemukan = 0;

                daftarBaris.forEach(function (baris) {
                    const cocok = baris.textContent
                        .toLowerCase()
                        .includes(kataKunci);

                    baris.style.display = cocok ? '' : 'none';

                    if (cocok) {
                        jumlahDitemukan++;
                    }
                });

                pesanKosong.classList.toggle(
                    'hidden',
                    jumlahDitemukan > 0 || daftarBaris.length === 0
                );
            });
        });
    </script>

</x-app-layout>
