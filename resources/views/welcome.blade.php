<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RESPAWN - Sistem Penyewaan PlayStation</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-800 antialiased">

    <!-- Navbar -->
    <nav class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="#beranda" class="flex items-center gap-3">
                <svg viewBox="40 40 100 100" class="h-10 w-10 flex-shrink-0" role="img" aria-label="Logo RESPAWN">
                    <rect x="40" y="40" width="100" height="100" rx="22" fill="#2563EB" />
                    <path d="M112.5 77 A26 26 0 1 1 96.7 64.9" fill="none" stroke="#FFFFFF" stroke-width="6"
                        stroke-linecap="round" />
                    <polygon points="106,67 98.8,56 94.6,73" fill="#FFFFFF" />
                    <polygon points="84,79 84,101 101,90" fill="#FFFFFF" />
                </svg>

                <div>
                    <h1 class="text-xl font-bold tracking-wide text-gray-900">RESPAWN</h1>
                    <p class="text-xs text-gray-500">PlayStation Rental System</p>
                </div>
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a href="#beranda" class="text-gray-700 hover:text-blue-600">Beranda</a>
                <a href="#layanan" class="text-gray-700 hover:text-blue-600">Layanan</a>
                <a href="#pengguna" class="text-gray-700 hover:text-blue-600">Pengguna Sistem</a>
                <a href="#tentang" class="text-gray-700 hover:text-blue-600">Tentang</a>
            </div>

            <a href="{{ route('login') }}"
                class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                Login
            </a>
        </div>
    </nav>


    <!-- Beranda -->
    <section id="beranda" class="scroll-mt-20">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-28">

            <div>
                <p class="mb-4 inline-block rounded-md bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-600">
                    Sistem Pengelolaan Rental PlayStation
                </p>

                <h2 class="text-4xl font-bold leading-tight text-gray-900 md:text-5xl">
                    Kelola Rental PlayStation dengan Lebih Mudah
                </h2>

                <p class="mt-6 max-w-xl leading-7 text-gray-600">
                    RESPAWN merupakan sistem informasi penyewaan PlayStation
                    yang membantu pengelolaan data unit, transaksi penyewaan,
                    harga sewa, dan laporan pendapatan secara lebih teratur.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('login') }}"
                        class="rounded-md bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                        Masuk ke Sistem
                    </a>

                    <a href="#layanan"
                        class="rounded-md border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Lihat Layanan
                    </a>
                </div>
            </div>


            <!-- Kotak Informasi -->
            <div class="rounded-lg border border-gray-200 bg-slate-50 p-7">

                <h3 class="mb-6 text-xl font-bold text-gray-900">
                    Fitur Sistem RESPAWN
                </h3>

                <div class="space-y-4">

                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <div class="mb-3 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-md bg-blue-50 text-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                                </svg>
                            </div>

                            <h4 class="font-semibold text-gray-900">
                                Manajemen Unit
                            </h4>
                        </div>

                        <p class="text-sm leading-6 text-gray-600">
                            Mengelola data unit PlayStation dan televisi,
                            termasuk informasi serta status ketersediaannya.
                        </p>
                    </div>


                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <div class="mb-3 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-md bg-blue-50 text-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h6m-6 4h6" />
                                </svg>
                            </div>

                            <h4 class="font-semibold text-gray-900">
                                Riwayat Transaksi
                            </h4>
                        </div>

                        <p class="text-sm leading-6 text-gray-600">
                            Melihat dan memantau riwayat transaksi penyewaan
                            serta informasi pembayaran pelanggan.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- Layanan -->
    <section id="layanan" class="scroll-mt-20 border-t border-gray-100 bg-gray-50 py-20">
        <div class="mx-auto max-w-7xl px-6">

            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-gray-900">
                    Layanan Sistem
                </h2>

                <p class="mx-auto mt-3 max-w-2xl text-gray-600">
                    Berbagai fitur untuk membantu kegiatan operasional
                    rental PlayStation.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">

                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h3 class="mb-3 text-lg font-semibold text-gray-900">
                        Penyewaan PlayStation
                    </h3>

                    <p class="text-sm leading-6 text-gray-600">
                        Membantu pencatatan transaksi penyewaan PlayStation
                        untuk penggunaan di tempat maupun dibawa pulang.
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h3 class="mb-3 text-lg font-semibold text-gray-900">
                        Pengelolaan Data Unit
                    </h3>

                    <p class="text-sm leading-6 text-gray-600">
                        Mengelola data PlayStation, televisi, tempat bermain,
                        dan informasi ketersediaan unit.
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h3 class="mb-3 text-lg font-semibold text-gray-900">
                        Laporan Pendapatan
                    </h3>

                    <p class="text-sm leading-6 text-gray-600">
                        Membantu melihat catatan pendapatan dari transaksi
                        penyewaan dan pembayaran lainnya.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- Pengguna Sistem -->
    <section id="pengguna" class="scroll-mt-20 py-20">
        <div class="mx-auto max-w-7xl px-6">

            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-gray-900">
                    Pengguna Sistem
                </h2>

                <p class="mx-auto mt-3 max-w-2xl text-gray-600">
                    Sistem RESPAWN digunakan oleh tiga jenis pengguna
                    dengan hak akses yang berbeda.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">

                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h3 class="mb-3 text-xl font-semibold text-gray-900">
                        Owner
                    </h3>

                    <p class="text-sm leading-6 text-gray-600">
                        Memantau kegiatan rental, melihat laporan pendapatan,
                        dan mengelola informasi usaha.
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h3 class="mb-3 text-xl font-semibold text-gray-900">
                        Admin
                    </h3>

                    <p class="text-sm leading-6 text-gray-600">
                        Mengelola data unit, akun kasir, harga sewa,
                        serta pengaturan sistem.
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h3 class="mb-3 text-xl font-semibold text-gray-900">
                        Kasir
                    </h3>

                    <p class="text-sm leading-6 text-gray-600">
                        Melayani transaksi penyewaan, pembayaran,
                        dan proses pengembalian PlayStation.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- Tentang -->
    <section id="tentang" class="scroll-mt-20 border-t border-gray-100 bg-gray-50 py-20">
        <div class="mx-auto max-w-4xl px-6 text-center">

            <h2 class="text-3xl font-bold text-gray-900">
                Tentang RESPAWN
            </h2>

            <p class="mt-6 leading-8 text-gray-600">
                RESPAWN adalah sistem informasi yang dibuat untuk membantu
                pengelolaan usaha rental PlayStation. Sistem ini dirancang
                agar proses pencatatan penyewaan, pengelolaan unit,
                pembayaran, dan laporan pendapatan dapat dilakukan
                dengan lebih mudah dan terorganisir.
            </p>

        </div>
    </section>


    <!-- Footer -->
    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-7 md:flex-row">

            <div class="flex items-center gap-3">
                <svg viewBox="40 40 100 100" class="h-8 w-8 flex-shrink-0" role="img" aria-label="Logo RESPAWN">
                    <rect x="40" y="40" width="100" height="100" rx="22" fill="#2563EB" />
                    <path d="M112.5 77 A26 26 0 1 1 96.7 64.9" fill="none" stroke="#FFFFFF" stroke-width="6"
                        stroke-linecap="round" />
                    <polygon points="106,67 98.8,56 94.6,73" fill="#FFFFFF" />
                    <polygon points="84,79 84,101 101,90" fill="#FFFFFF" />
                </svg>

                <div>
                    <p class="font-bold text-gray-900">RESPAWN</p>
                    <p class="text-xs text-gray-500">PlayStation Rental System</p>
                </div>
            </div>

            <p class="text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} RESPAWN. Sistem Informasi Penyewaan PlayStation.
            </p>

        </div>
    </footer>

</body>

</html>
