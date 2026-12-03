
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Akun Kasir
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Buat akun baru untuk pengguna kasir.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                {{-- Judul Form --}}
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Tambah Kasir
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Lengkapi informasi akun kasir yang akan dibuat.
                    </p>
                </div>

                {{-- Form --}}
                <form
                    action="{{ route('admin.kasir.simpan') }}"
                    method="POST"
                >
                    @csrf

                    <div class="space-y-5 p-5">

                        {{-- Nama Kasir --}}
                        <div>
                            <label
                                for="name"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Nama Kasir
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap kasir"
                                autocomplete="name"
                                required
                                autofocus
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >

                            @error('name')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label
                                for="email"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Email
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                placeholder="Contoh: kasir@email.com"
                                autocomplete="email"
                                required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >

                            @error('email')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <label
                                for="password"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Password
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan password"
                                autocomplete="new-password"
                                required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >

                            @error('password')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div>
                            <label
                                for="password_confirmation"
                                class="mb-2 block text-sm font-medium text-gray-700"
                            >
                                Konfirmasi Password
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Masukkan ulang password"
                                autocomplete="new-password"
                                required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                        {{-- Informasi Akun --}}
                        <div class="rounded-lg border border-blue-100 bg-blue-50 p-4">
                            <p class="text-sm font-medium text-blue-800">
                                Informasi akun kasir
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-blue-700">
                                Akun yang dibuat akan memiliki peran kasir dan dapat digunakan untuk masuk ke aplikasi sesuai hak aksesnya.
                            </p>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:flex-row sm:justify-end">

                        <a
                            href="{{ route('admin.kasir.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
                        >
                            Simpan Kasir
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>

</x-app-layout>
