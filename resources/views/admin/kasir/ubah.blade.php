<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Ubah Data Kasir
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi akun kasir yang terdaftar.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                {{-- Judul Form --}}
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-base font-semibold text-gray-800">
                        Form Ubah Data Kasir
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Periksa kembali informasi akun sebelum menyimpan perubahan.
                    </p>
                </div>

                {{-- Pesan Error --}}
                @if ($errors->any())
                    <div class="mx-5 mt-5 rounded-lg border border-red-200 bg-red-50 p-4">
                        <p class="mb-2 text-sm font-semibold text-red-700">
                            Periksa kembali data yang dimasukkan:
                        </p>

                        @foreach ($errors->all() as $error)
                            <p class="text-sm text-red-600">
                                {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('admin.kasir.perbarui', $kasir->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5 p-5">

                        {{-- Nama Kasir --}}
                        <div>
                            <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                                Nama Kasir
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="text" name="name" id="name" value="{{ old('name', $kasir->name) }}"
                                autocomplete="name" required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                            @error('name')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                                Email
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="email" name="email" id="email"
                                value="{{ old('email', $kasir->email) }}" autocomplete="email" required
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                            @error('email')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Password Baru --}}
                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-gray-700">
                                Password Baru
                            </label>

                            <input type="password" name="password" id="password" placeholder="Masukkan password baru"
                                autocomplete="new-password"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                            @error('password')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="mt-1 text-xs text-gray-500">
                                Kosongkan jika tidak ingin mengganti password.
                            </p>
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-gray-700">
                                Konfirmasi Password Baru
                            </label>

                            <input type="password" name="password_confirmation" id="password_confirmation"
                                placeholder="Masukkan ulang password baru" autocomplete="new-password"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        {{-- Informasi Akun --}}
                        <div class="rounded-lg border border-blue-100 bg-blue-50 p-4">
                            <p class="text-sm font-medium text-blue-800">
                                Perubahan akun kasir
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-blue-700">
                                Perubahan nama dan email akan langsung diterapkan setelah disimpan. Password hanya
                                berubah apabila kamu mengisi password baru.
                            </p>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div
                        class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:flex-row sm:justify-end">

                        <a href="{{ route('admin.kasir.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>

</x-app-layout>
