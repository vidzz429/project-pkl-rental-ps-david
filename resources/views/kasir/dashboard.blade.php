<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Dashboard Kasir
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Sambutan Kasir -->
            <div class="overflow-hidden rounded-xl border-l-4 border-blue-600 bg-white shadow-sm">
                <div class="p-6 sm:p-8">

                    <p class="text-sm font-medium text-blue-600">
                        HALAMAN KASIR
                    </p>

                    <h1 class="mt-3 text-2xl font-semibold text-gray-900">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h1>

                    <p class="mt-3 text-gray-600">
                        Anda masuk sebagai Kasir Rental PlayStation.
                        Silakan gunakan aplikasi untuk membantu kegiatan penyewaan rental.
                    </p>

                </div>
            </div>

            <!-- Informasi -->
            <div class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h3 class="text-lg font-semibold text-gray-800">
                    pp
                </h3>

                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Belum ada
                </p>

            </div>

        </div>
    </div>
</x-app-layout>
