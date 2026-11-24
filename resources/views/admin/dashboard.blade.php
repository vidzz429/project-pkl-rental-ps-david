<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Dashboard Admin
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Sambutan Admin -->
            <div class="overflow-hidden rounded-xl border-l-4 border-blue-600 bg-white shadow-sm">
                <div class="p-6 sm:p-8">
                    <p class="text-sm font-medium text-blue-600">
                        HALAMAN ADMIN
                    </p>

                    <h1 class="mt-3 text-2xl font-semibold text-gray-900">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h1>

                    <p class="mt-3 text-gray-600">
                        Anda masuk sebagai Admin Rental PlayStation.
                        Silakan kelola data rental melalui menu yang tersedia.
                    </p>
                </div>
            </div>

            <!-- Menu Pengelolaan -->
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-800">
                    Menu Pengelolaan
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Pilih halaman yang ingin Anda buka.
                </p>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <!-- Data PS -->
                    <a href="{{ route('admin.unit-ps.index') }}"
                        class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-blue-400 hover:shadow-md">

                        <h4 class="font-semibold text-gray-800">
                            Data PS
                        </h4>

                        <p class="mt-2 text-sm text-gray-500">
                            Melihat dan mengelola data unit PS3 dan PS4.
                        </p>

                        <span class="mt-4 inline-block text-sm font-medium text-blue-600">
                            Buka Halaman →
                        </span>
                    </a>

                    <!-- Manajemen Kasir -->
                    <a href="{{ route('admin.kasir.index') }}"
                        class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-blue-400 hover:shadow-md">

                        <h4 class="font-semibold text-gray-800">
                            Manajemen Kasir
                        </h4>

                        <p class="mt-2 text-sm text-gray-500">
                            Melihat dan mengelola akun Kasir.
                        </p>

                        <span class="mt-4 inline-block text-sm font-medium text-blue-600">
                            Buka Halaman →
                        </span>
                    </a>

                    <!-- Pengaturan Harga Sewa -->
                    <a href="{{ route('admin.harga-sewa.index') }}"
                        class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-blue-400 hover:shadow-md">

                        <h4 class="font-semibold text-gray-800">
                            Pengaturan Harga Sewa
                        </h4>

                        <p class="mt-2 text-sm text-gray-500">
                            Melihat, menambah, dan mengubah harga penyewaan PS.
                        </p>

                        <span class="mt-4 inline-block text-sm font-medium text-blue-600">
                            Buka Halaman →
                        </span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
