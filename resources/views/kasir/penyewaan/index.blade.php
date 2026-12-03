<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Penyewaan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola transaksi dan penyewaan pelanggan.
                </p>
            </div>

            <a href="{{ route('kasir.penyewaan.tambah') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                + Tambah Penyewaan
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-6">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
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

            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif


            {{-- RINGKASAN --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                <div class="rounded-lg border border-gray-200 bg-white p-4">
                    <p class="text-sm text-gray-500">
                        Total Penyewaan
                    </p>

                    <p class="mt-1 text-2xl font-semibold text-gray-800">
                        {{ $daftar_penyewaan->count() }}
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-4">
                    <p class="text-sm text-gray-500">
                        Sedang Berjalan
                    </p>

                    <p class="mt-1 text-2xl font-semibold text-green-600">
                        {{ $daftar_penyewaan->where('status_penyewaan', 'berjalan')->count() }}
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-4">
                    <p class="text-sm text-gray-500">
                        Sudah Selesai
                    </p>

                    <p class="mt-1 text-2xl font-semibold text-gray-700">
                        {{ $daftar_penyewaan->where('status_penyewaan', 'selesai')->count() }}
                    </p>
                </div>

            </div>


            {{-- FILTER --}}
            <div class="rounded-lg border border-gray-200 bg-white p-4">

                <div class="mb-4">
                    <h3 class="font-semibold text-gray-800">
                        Cari Penyewaan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Gunakan filter untuk menemukan transaksi.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

                    <div>
                        <label for="filter_pencarian" class="mb-1 block text-sm font-medium text-gray-700">
                            Pencarian
                        </label>

                        <input type="text" id="filter_pencarian" placeholder="Nama atau kode transaksi"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="filter_jenis" class="mb-1 block text-sm font-medium text-gray-700">
                            Jenis Sewa
                        </label>

                        <select id="filter_jenis"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Jenis</option>
                            <option value="di_tempat">Di Tempat</option>
                            <option value="dibawa_pulang">Dibawa Pulang</option>
                        </select>
                    </div>

                    <div>
                        <label for="filter_status" class="mb-1 block text-sm font-medium text-gray-700">
                            Status
                        </label>

                        <select id="filter_status"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="berjalan">Berjalan</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <div>
                        <label for="filter_tanggal" class="mb-1 block text-sm font-medium text-gray-700">
                            Tanggal Mulai
                        </label>

                        <input type="date" id="filter_tanggal"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-3">

                    <p id="jumlah_hasil" class="text-sm text-gray-500">
                        Menampilkan {{ $daftar_penyewaan->count() }} penyewaan
                    </p>

                    <button type="button" id="reset_filter"
                        class="text-sm font-medium text-blue-600 hover:text-blue-800">
                        Reset Filter
                    </button>

                </div>
            </div>


            {{-- DAFTAR TRANSAKSI --}}
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                <div class="border-b border-gray-200 px-4 py-4">
                    <h3 class="font-semibold text-gray-800">
                        Daftar Transaksi
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Informasi penyewaan pelanggan.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1050px] divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                    Transaksi
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                    Pelanggan
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                    Unit
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                    Durasi
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                    Waktu
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                    Total Harga
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                    Status
                                </th>

                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500">
                                    Aksi
                                </th>
                            </tr>
                        </thead>


                        <tbody id="tabel_penyewaan" class="divide-y divide-gray-100">

                            @forelse ($daftar_penyewaan as $penyewaan)

                                <tr class="baris-penyewaan hover:bg-gray-50"
                                    data-pencarian="{{ strtolower($penyewaan->nama_pelanggan . ' ' . $penyewaan->kode_penyewaan . ' ' . ($penyewaan->no_hp ?? '')) }}"
                                    data-jenis="{{ $penyewaan->jenis_sewa }}"
                                    data-status="{{ $penyewaan->status_penyewaan }}"
                                    data-tanggal="{{ $penyewaan->mulai_pada->format('Y-m-d') }}">

                                    {{-- TRANSAKSI --}}
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $penyewaan->kode_penyewaan }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $penyewaan->created_at?->format('d/m/Y H:i') }}
                                        </p>
                                    </td>


                                    {{-- PELANGGAN --}}
                                    <td class="px-4 py-4">
                                        <p class="text-sm font-medium text-gray-800">
                                            {{ $penyewaan->nama_pelanggan }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $penyewaan->no_hp ?? '-' }}
                                        </p>
                                    </td>


                                    {{-- UNIT --}}
                                    <td class="px-4 py-4 text-sm text-gray-700">
                                        <p class="font-medium">
                                            {{ $penyewaan->unitPs?->kode_ps ?? '-' }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $penyewaan->unitPs?->jenis_ps ?? '' }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            TV:
                                            {{ $penyewaan->unitTv?->kode_tv ?? 'Tanpa TV' }}
                                        </p>

                                        @if ($penyewaan->tempat)
                                            <p class="mt-1 text-xs text-gray-500">
                                                Tempat:
                                                {{ $penyewaan->tempat->kode_tempat }}
                                            </p>
                                        @endif
                                    </td>


                                    {{-- DURASI --}}
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        <p class="font-medium">
                                            {{ $penyewaan->lama_sewa }}
                                            {{ $penyewaan->jenis_sewa === 'di_tempat' ? 'Jam' : 'Hari' }}
                                        </p>

                                        @if ($penyewaan->jenis_sewa === 'di_tempat' && $penyewaan->perpanjangan->isNotEmpty())
                                            <p class="mt-1 text-xs text-blue-600">
                                                {{ $penyewaan->perpanjangan->count() }} kali diperpanjang
                                            </p>
                                        @endif
                                    </td>


                                    {{-- WAKTU --}}
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700">
                                        <p>
                                            {{ $penyewaan->mulai_pada->format('d/m/Y H:i') }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Sampai:
                                            {{ $penyewaan->batas_kembali->format('d/m/Y H:i') }}
                                        </p>

                                        @if ($penyewaan->status_penyewaan === 'berjalan')
                                            <p class="mt-2 text-xs font-semibold" data-hitung-mundur
                                                data-batas="{{ $penyewaan->batas_kembali->toIso8601String() }}"
                                                data-jenis="{{ $penyewaan->jenis_sewa }}"
                                                data-url="{{ route('kasir.penyewaan.akhiri-otomatis', $penyewaan) }}">
                                                Menghitung...
                                            </p>
                                        @endif

                                        @if ($penyewaan->selesai_pada)
                                            <p class="mt-1 text-xs text-green-600">
                                                Selesai:
                                                {{ $penyewaan->selesai_pada->format('d/m/Y H:i') }}
                                            </p>
                                        @endif
                                    </td>


                                    {{-- TOTAL --}}
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="text-sm font-semibold text-gray-800">
                                            Rp{{ number_format($penyewaan->total_harga, 0, ',', '.') }}
                                        </p>
                                    </td>


                                    {{-- STATUS --}}
                                    <td class="px-4 py-4">

                                        @if ($penyewaan->status_penyewaan === 'berjalan')
                                            <span
                                                class="inline-flex rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                                Berjalan
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                Selesai
                                            </span>
                                        @endif

                                        @if ($penyewaan->status_denda === 'belum_dibayar')
                                            <p class="mt-2 text-xs font-medium text-red-600">
                                                Denda belum dibayar
                                            </p>
                                        @elseif ($penyewaan->status_denda === 'lunas')
                                            <p class="mt-2 text-xs text-green-600">
                                                Denda lunas
                                            </p>
                                        @endif

                                        @if ($penyewaan->status_ktp === 'ditahan')
                                            <p class="mt-1 text-xs text-orange-600">
                                                KTP ditahan
                                            </p>
                                        @endif
                                    </td>


                                    {{-- AKSI --}}
                                    <td class="px-4 py-4">

                                        <div class="flex flex-col items-center gap-2">

                                            @if ($penyewaan->jenis_sewa === 'dibawa_pulang')
                                                <a href="{{ route('kasir.penyewaan.dokumentasi', $penyewaan) }}"
                                                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-center text-xs font-medium text-gray-700 hover:bg-gray-50">
                                                    Dokumentasi
                                                </a>

                                                @if ($penyewaan->status_penyewaan === 'berjalan')
                                                    <a href="{{ route('kasir.penyewaan.pengembalian', $penyewaan) }}"
                                                        class="w-full rounded-md bg-blue-600 px-3 py-2 text-center text-xs font-medium text-white hover:bg-blue-700">
                                                        Pengembalian
                                                    </a>
                                                @endif
                                            @endif


                                            @if ($penyewaan->jenis_sewa === 'di_tempat' && $penyewaan->status_penyewaan === 'berjalan')
                                                <a href="{{ route('kasir.penyewaan.perpanjangan', $penyewaan) }}"
                                                    class="w-full rounded-md bg-blue-600 px-3 py-2 text-center text-xs font-medium text-white hover:bg-blue-700">
                                                    Tambah Waktu
                                                </a>
                                            @endif


                                            @if ($penyewaan->status_penyewaan === 'selesai' && $penyewaan->status_denda === 'belum_dibayar')
                                                <a href="{{ route('kasir.penyewaan.denda', $penyewaan) }}"
                                                    class="w-full rounded-md bg-orange-500 px-3 py-2 text-center text-xs font-medium text-white hover:bg-orange-600">
                                                    Bayar Denda
                                                </a>
                                            @endif


                                            @if (
                                                $penyewaan->status_penyewaan === 'selesai' &&
                                                    $penyewaan->status_denda !== 'belum_dibayar' &&
                                                    $penyewaan->jenis_sewa !== 'dibawa_pulang')
                                                <span class="text-xs text-gray-400">
                                                    Selesai
                                                </span>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-4 py-12 text-center">
                                        <p class="text-sm font-medium text-gray-600">
                                            Belum ada penyewaan.
                                        </p>

                                        <p class="mt-1 text-xs text-gray-400">
                                            Transaksi yang dibuat akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse


                            {{-- FILTER KOSONG --}}
                            <tr id="hasil_filter_kosong" class="hidden">
                                <td colspan="8" class="px-4 py-10 text-center text-sm text-gray-500">
                                    Tidak ada penyewaan yang sesuai.
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>


    {{-- JAVASCRIPT FILTER DAN TIMER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // FILTER PENYEWAAN
            // ==========================================

            const inputPencarian = document.getElementById('filter_pencarian');
            const filterJenis = document.getElementById('filter_jenis');
            const filterStatus = document.getElementById('filter_status');
            const filterTanggal = document.getElementById('filter_tanggal');
            const tombolReset = document.getElementById('reset_filter');

            const barisPenyewaan = document.querySelectorAll('.baris-penyewaan');
            const hasilKosong = document.getElementById('hasil_filter_kosong');
            const jumlahHasil = document.getElementById('jumlah_hasil');

            function jalankanFilter() {
                const pencarian = inputPencarian.value.trim().toLowerCase();
                const jenis = filterJenis.value;
                const status = filterStatus.value;
                const tanggal = filterTanggal.value;

                let jumlahTampil = 0;

                barisPenyewaan.forEach(function(baris) {
                    const teks = baris.dataset.pencarian || '';
                    const jenisBaris = baris.dataset.jenis || '';
                    const statusBaris = baris.dataset.status || '';
                    const tanggalBaris = baris.dataset.tanggal || '';

                    const cocok =
                        (pencarian === '' || teks.includes(pencarian)) &&
                        (jenis === '' || jenisBaris === jenis) &&
                        (status === '' || statusBaris === status) &&
                        (tanggal === '' || tanggalBaris === tanggal);

                    baris.classList.toggle('hidden', !cocok);

                    if (cocok) {
                        jumlahTampil++;
                    }
                });

                hasilKosong?.classList.toggle('hidden', jumlahTampil !== 0);

                if (jumlahHasil) {
                    jumlahHasil.textContent =
                        'Menampilkan ' + jumlahTampil + ' penyewaan';
                }
            }

            inputPencarian.addEventListener('input', jalankanFilter);
            filterJenis.addEventListener('change', jalankanFilter);
            filterStatus.addEventListener('change', jalankanFilter);
            filterTanggal.addEventListener('change', jalankanFilter);

            tombolReset.addEventListener('click', function() {
                inputPencarian.value = '';
                filterJenis.value = '';
                filterStatus.value = '';
                filterTanggal.value = '';

                jalankanFilter();
            });


            // ==========================================
            // HITUNG MUNDUR
            // ==========================================

            const daftarTimer = document.querySelectorAll('[data-hitung-mundur]');

            daftarTimer.forEach(function(timer) {
                const batasKembali = new Date(timer.dataset.batas).getTime();
                const jenisSewa = timer.dataset.jenis;
                const url = timer.dataset.url;

                let sedangDiproses = false;

                function duaAngka(nilai) {
                    return String(nilai).padStart(2, '0');
                }

                function perbaruiTimer() {
                    const sekarang = Date.now();
                    const selisih = batasKembali - sekarang;

                    if (selisih <= 0) {

                        if (jenisSewa === 'di_tempat') {
                            timer.textContent = 'Waktu habis';
                            timer.classList.remove('text-blue-600');
                            timer.classList.add('text-red-600');

                            if (!sedangDiproses) {
                                sedangDiproses = true;
                                prosesPenyewaanSelesai();
                            }

                        } else {
                            const terlambat = Math.abs(selisih);

                            const hari = Math.floor(terlambat / 86400000);
                            const jam = Math.floor(
                                (terlambat % 86400000) / 3600000
                            );
                            const menit = Math.floor(
                                (terlambat % 3600000) / 60000
                            );

                            timer.textContent = hari > 0 ?
                                `Terlambat ${hari} hari ${jam} jam` :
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

                    if (hari > 0) {
                        timer.textContent =
                            `Sisa ${hari} hari ${duaAngka(jam)}:${duaAngka(menit)}:${duaAngka(detik)}`;
                    } else {
                        timer.textContent =
                            `Sisa ${duaAngka(jam)}:${duaAngka(menit)}:${duaAngka(detik)}`;
                    }

                    timer.classList.remove('text-red-600');
                    timer.classList.add('text-blue-600');
                }


                async function prosesPenyewaanSelesai() {
                    const token = document.querySelector(
                        'meta[name="csrf-token"]'
                    )?.content;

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
                            sedangDiproses = false;
                            timer.textContent = 'Waktu habis';
                        }

                    } catch (error) {
                        sedangDiproses = false;
                        timer.textContent = 'Waktu habis';
                    }
                }

                perbaruiTimer();
                setInterval(perbaruiTimer, 1000);
            });

        });
    </script>

</x-app-layout>
