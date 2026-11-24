<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                Daftar Penyewaan
            </h2>

            <a href="{{ route('kasir.penyewaan.tambah') }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Tambah Penyewaan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="font-semibold text-gray-800">
                        Riwayat dan Status Penyewaan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Informasi transaksi, unit yang disewa, dan waktu pengembalian.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-[1200px] w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    No
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Transaksi / Pelanggan
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Jenis Sewa
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Unit PS
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    TV / Tempat
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Durasi
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Mulai Sewa
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Batas Kembali
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Total Harga
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">
                                    Status
                                </th>

                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($daftar_penyewaan as $index => $penyewaan)
                                <tr class="hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <p class="font-semibold text-gray-800">
                                            {{ $penyewaan->nama_pelanggan }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $penyewaan->kode_penyewaan }}
                                        </p>

                                        @if ($penyewaan->no_hp)
                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ $penyewaan->no_hp }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        @if ($penyewaan->jenis_sewa === 'di_tempat')
                                            <span
                                                class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                Di Tempat
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-purple-100 px-2.5 py-1 text-xs font-semibold text-purple-700">
                                                Dibawa Pulang
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        @if ($penyewaan->unitPs)
                                            <p class="font-medium">
                                                {{ $penyewaan->unitPs->kode_ps }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $penyewaan->unitPs->jenis_ps }}
                                            </p>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        @if ($penyewaan->unitTv)
                                            <p>
                                                TV: {{ $penyewaan->unitTv->kode_tv }}
                                            <div class="mt-1 text-xs text-gray-600">
                                                {{ $penyewaan->unitTv->merek_tv }}
                                                <span class="text-gray-400">·</span>
                                                {{ $penyewaan->unitTv->ukuran_inci }} inci
                                            </div>
                                            </p>
                                            @if ($penyewaan->tempat)
                                                <p class="text-xs text-gray-500">
                                                    {{ $penyewaan->tempat->kode_tempat }}
                                                </p>
                                            @endif
                                        @else
                                            <span class="text-gray-400">Tanpa TV</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $penyewaan->lama_sewa }}
                                        {{ $penyewaan->jenis_sewa === 'di_tempat' ? 'Jam' : 'Hari' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $penyewaan->mulai_pada->format('d/m/Y') }}
                                        <p class="text-xs text-gray-500">
                                            {{ $penyewaan->mulai_pada->format('H:i') }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        {{ $penyewaan->batas_kembali->format('d/m/Y') }}

                                        <p class="text-xs text-gray-500">
                                            {{ $penyewaan->batas_kembali->format('H:i') }}
                                        </p>

                                        @if ($penyewaan->status_penyewaan === 'berjalan')
                                            <p class="mt-2 font-semibold" data-hitung-mundur
                                                data-batas="{{ $penyewaan->batas_kembali->toIso8601String() }}"
                                                data-jenis="{{ $penyewaan->jenis_sewa }}"
                                                data-url="{{ route('kasir.penyewaan.akhiri-otomatis', $penyewaan) }}">
                                                Menghitung...
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-sm font-semibold text-gray-800">
                                        Rp{{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-4 text-sm">
                                        @if ($penyewaan->status_penyewaan === 'berjalan')
                                            <span
                                                class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                Berjalan
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                                Selesai
                                            </span>
                                        @endif

                                        @if ($penyewaan->status_denda === 'belum_dibayar')
                                            <p class="mt-2 text-xs font-semibold text-red-600">
                                                Denda belum dibayar
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                Rp{{ number_format($penyewaan->denda, 0, ',', '.') }}
                                            </p>
                                        @elseif ($penyewaan->status_denda === 'lunas')
                                            <p class="mt-2 text-xs font-semibold text-green-600">
                                                Denda lunas
                                            </p>
                                        @endif

                                        @if ($penyewaan->status_ktp === 'ditahan')
                                            <p class="mt-2 text-xs font-semibold text-orange-600">
                                                KTP ditahan
                                            </p>
                                        @elseif ($penyewaan->status_ktp === 'dikembalikan')
                                            <p class="mt-2 text-xs text-gray-500">
                                                KTP dikembalikan
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-center text-sm">
                                        @if ($penyewaan->jenis_sewa === 'dibawa_pulang' && $penyewaan->status_penyewaan === 'berjalan')
                                            <a href="{{ route('kasir.penyewaan.pengembalian', $penyewaan) }}"
                                                class="inline-flex rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                                                Pengembalian
                                            </a>
                                        @elseif ($penyewaan->status_penyewaan === 'selesai' && $penyewaan->status_denda === 'belum_dibayar')
                                            <a href="{{ route('kasir.penyewaan.denda', $penyewaan) }}"
                                                class="inline-flex rounded-lg bg-orange-500 px-3 py-2 text-xs font-semibold text-white hover:bg-orange-600">
                                                Bayar Denda
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Belum ada data penyewaan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const daftarTimer = document.querySelectorAll('[data-hitung-mundur]');

            daftarTimer.forEach(function(timer) {
                const batasKembali = new Date(timer.dataset.batas).getTime();
                const jenisSewa = timer.dataset.jenis;
                const url = timer.dataset.url;

                let sudahDiproses = false;

                function perbaruiTimer() {
                    const sekarang = Date.now();
                    const selisih = batasKembali - sekarang;

                    if (selisih <= 0) {
                        if (jenisSewa === 'di_tempat') {
                            timer.textContent = 'Waktu habis';

                            if (!sudahDiproses) {
                                sudahDiproses = true;
                                prosesPenyewaanSelesai();
                            }
                        } else {
                            const terlambat = Math.abs(selisih);
                            const totalHari = Math.floor(terlambat / 86400000);
                            const jam = Math.floor((terlambat % 86400000) / 3600000);
                            const menit = Math.floor((terlambat % 3600000) / 60000);

                            timer.textContent = totalHari > 0 ?
                                `Terlambat ${totalHari} hari ${jam} jam` :
                                `Terlambat ${jam} jam ${menit} menit`;

                            timer.classList.add('text-red-600');
                        }

                        return;
                    }

                    const totalDetik = Math.floor(selisih / 1000);
                    const hari = Math.floor(totalDetik / 86400);
                    const jam = Math.floor((totalDetik % 86400) / 3600);
                    const menit = Math.floor((totalDetik % 3600) / 60);
                    const detik = totalDetik % 60;

                    const format = (angka) => String(angka).padStart(2, '0');

                    if (hari > 0) {
                        timer.textContent =
                            `Sisa ${hari} hari ${format(jam)}:${format(menit)}:${format(detik)}`;
                    } else {
                        timer.textContent =
                            `Sisa ${format(jam)}:${format(menit)}:${format(detik)}`;
                    }

                    timer.classList.add('text-blue-600');
                }

                async function prosesPenyewaanSelesai() {
                    const token = document.querySelector('meta[name="csrf-token"]')?.content;

                    try {
                        const respons = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({})
                        });

                        if (respons.ok) {
                            window.location.reload();
                        } else {
                            sudahDiproses = false;
                            timer.textContent = 'Waktu habis';
                        }
                    } catch (error) {
                        sudahDiproses = false;
                        timer.textContent = 'Waktu habis';
                    }
                }

                perbaruiTimer();
                setInterval(perbaruiTimer, 1000);
            });
        });
    </script>
</x-app-layout>
