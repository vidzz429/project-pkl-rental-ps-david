<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">
                    Dokumentasi Penyewaan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Simpan bukti kondisi unit dan dokumen pelanggan.
                </p>
            </div>

            <a href="{{ route('kasir.penyewaan.index') }}"
               class="w-fit rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Kembali ke Penyewaan
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">
                        Dokumentasi belum berhasil disimpan:
                    </p>

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- INFORMASI TRANSAKSI --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Kode Transaksi
                        </p>

                        <h1 class="mt-1 text-2xl font-bold text-slate-900">
                            {{ $penyewaan->kode_penyewaan }}
                        </h1>

                        <p class="mt-1 text-sm text-slate-600">
                            {{ $penyewaan->nama_pelanggan }}
                        </p>
                    </div>

                    <span class="w-fit rounded-lg px-3 py-2 text-xs font-semibold
                        {{ $tahap === 'sebelum'
                            ? 'bg-blue-50 text-blue-700'
                            : 'bg-emerald-50 text-emerald-700' }}">
                        {{ $tahap === 'sebelum'
                            ? 'Dokumentasi Sebelum Dibawa Pulang'
                            : 'Dokumentasi Setelah Pengembalian' }}
                    </span>
                </div>
            </section>

            {{-- FORM UNGGAH FOTO --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h3 class="font-semibold text-slate-900">
                    {{ $tahap === 'sebelum'
                        ? 'Unggah KTP dan Kondisi Awal'
                        : 'Unggah Kondisi Setelah Dikembalikan' }}
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Format gambar JPG, JPEG, PNG, atau WEBP.
                    Maksimal 5 MB per file.
                    Foto disimpan secara privat dan hanya dapat dibuka oleh staf yang sudah login.
                </p>

                <form
                    action="{{ route('kasir.penyewaan.dokumentasi.simpan', $penyewaan) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="mt-6 space-y-6"
                >
                    @csrf

                    <input type="hidden" name="tahap" value="{{ $tahap }}">

                    @if ($tahap === 'sebelum')

                        @php
                            $sudahAdaKtp = $daftarDokumentasi->contains(
                                'jenis_dokumentasi',
                                'ktp'
                            );

                            $sudahAdaFotoSebelum = $daftarDokumentasi->contains(
                                'jenis_dokumentasi',
                                'foto_sebelum'
                            );
                        @endphp

                        {{-- FOTO KTP --}}
                        <div>
                            <label for="ktp"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Foto KTP Pelanggan
                                {{ $sudahAdaKtp ? '(sudah tersedia)' : '*' }}
                            </label>

                            @if (!$sudahAdaKtp)
                                <input
                                    type="file"
                                    name="ktp"
                                    id="ktp"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                    class="block w-full rounded-lg border border-slate-300 text-sm file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-3 file:font-semibold file:text-slate-700"
                                >

                                <p class="mt-1 text-xs text-slate-500">
                                    Unggah foto KTP yang jelas dan terbaca.
                                </p>
                            @else
                                <p class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700">
                                    Foto KTP sudah tersimpan. Tidak perlu mengunggah ulang.
                                </p>
                            @endif
                        </div>

                        {{-- FOTO KONDISI SEBELUM --}}
                        <div>
                            <label for="foto_sebelum"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Foto Kondisi PS Sebelum Dibawa Pulang
                                {{ $sudahAdaFotoSebelum ? '(boleh tambah foto)' : '*' }}
                            </label>

                            <input
                                type="file"
                                name="foto_sebelum[]"
                                id="foto_sebelum"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                {{ $sudahAdaFotoSebelum ? '' : 'required' }}
                                class="block w-full rounded-lg border border-slate-300 text-sm file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-3 file:font-semibold file:text-slate-700"
                            >

                            <p class="mt-1 text-xs text-slate-500">
                                Ambil beberapa sudut PS, stik, kabel, dan kelengkapan
                                yang diserahkan. Maksimal 10 foto per unggahan.
                            </p>
                        </div>

                    @else

                        @php
                            $sudahAdaFotoSesudah = $daftarDokumentasi->contains(
                                'jenis_dokumentasi',
                                'foto_sesudah'
                            );
                        @endphp

                        {{-- FOTO KONDISI SESUDAH --}}
                        <div>
                            <label for="foto_sesudah"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Foto Kondisi PS Setelah Dikembalikan
                                {{ $sudahAdaFotoSesudah ? '(boleh tambah foto)' : '*' }}
                            </label>

                            <input
                                type="file"
                                name="foto_sesudah[]"
                                id="foto_sesudah"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                {{ $sudahAdaFotoSesudah ? '' : 'required' }}
                                class="block w-full rounded-lg border border-slate-300 text-sm file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-3 file:font-semibold file:text-slate-700"
                            >

                            <p class="mt-1 text-xs text-slate-500">
                                Foto kondisi PS, stik, kabel, dan kelengkapan setelah
                                diterima kembali. Maksimal 10 foto per unggahan.
                            </p>
                        </div>

                    @endif

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <a
                            href="{{ route('kasir.penyewaan.index') }}"
                            class="rounded-lg border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Selesai Nanti
                        </a>

                        <button
                            type="submit"
                            class="rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800"
                        >
                            Simpan Dokumentasi
                        </button>
                    </div>
                </form>
            </section>

            {{-- DOKUMENTASI TERSIMPAN --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="font-semibold text-slate-900">
                            Dokumentasi yang Sudah Tersimpan
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Seluruh file terhubung ke transaksi
                            {{ $penyewaan->kode_penyewaan }}.
                        </p>
                    </div>

                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                        {{ $daftarDokumentasi->count() }} file
                    </span>
                </div>

                @if ($daftarDokumentasi->isEmpty())

                    <p class="mt-5 rounded-lg bg-slate-50 p-5 text-center text-sm text-slate-500">
                        Belum ada dokumentasi yang diunggah.
                    </p>

                @else

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($daftarDokumentasi as $dokumen)

                            <a
                                href="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                target="_blank"
                                rel="noopener"
                                class="overflow-hidden rounded-xl border border-slate-200 hover:border-blue-400"
                            >
                                <div class="flex h-40 items-center justify-center bg-slate-100">
                                    <img
                                        src="{{ route('penyewaan.dokumentasi.lihat', $dokumen) }}"
                                        alt="Dokumentasi {{ $dokumen->jenis_dokumentasi }}"
                                        class="h-full w-full object-contain"
                                        loading="lazy"
                                    >
                                </div>

                                <div class="p-3">
                                    <p class="text-sm font-semibold text-slate-800">
                                        @switch($dokumen->jenis_dokumentasi)
                                            @case('ktp')
                                                Foto KTP
                                                @break

                                            @case('foto_sebelum')
                                                Foto Sebelum
                                                @break

                                            @case('foto_sesudah')
                                                Foto Sesudah
                                                @break
                                        @endswitch
                                    </p>

                                    <p class="mt-1 truncate text-xs text-slate-500">
                                        {{ $dokumen->nama_asli }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Diunggah oleh
                                        {{ $dokumen->pengunggah?->name ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $dokumen->created_at?->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </a>

                        @endforeach
                    </div>

                @endif
            </section>

        </div>
    </div>
</x-app-layout>