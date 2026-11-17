<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-500">
                Tambah TV
            </h2>
        </div>
    </x-slot>
    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- judulnya --}}
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Tambah TV
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Tambahkan unit TV baru ke dalam rental.
                    </p>
                </div>

                {{-- form tambah tv --}}
                <form action="{{ route('admin.unit-tv.simpan') }}" method="post" class="p-6">
                    @csrf

                    <div>
                        <label for="" class="mb-2 block text-sm font-medium text-gray-700">
                            Informasi Unit
                        </label>

                        <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                            <p class="text-sm text-gray-700">
                                Kode TV akan dibuat otomatis
                            </p>

                            <p class="mt-2 text-sm text-gray-500">
                                Contoh Kode: TV 001
                            </p>
                        </div>
                    </div>

                    {{-- tombol --}}
                    <div class="mt-6 flex justify-end gap-3 border-t border-gray-200 pt-5">
                        <a href="{{ route('admin.unit-tv.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            Batal
                        </a>
                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2 5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Tambah TV
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
