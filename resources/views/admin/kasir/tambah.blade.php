
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Akun Kasir
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    Formulir Kasir Baru
                </h3>

                <form action="{{ route('admin.kasir.simpan') }}"
                      method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">
                            Nama Kasir
                        </label>
                        <input type="text" name="name"
                               value="{{ old('name') }}"
                               class="w-full rounded-lg border-gray-300"
                               required>

                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">
                            Email
                        </label>
                        <input type="email" name="email"
                               value="{{ old('email') }}"
                               class="w-full rounded-lg border-gray-300"
                               required>

                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">
                            Password
                        </label>
                        <input type="password" name="password"
                               class="w-full rounded-lg border-gray-300"
                               required>

                        @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-2">
                            Konfirmasi Password
                        </label>
                        <input type="password" name="password_confirmation"
                               class="w-full rounded-lg border-gray-300"
                               required>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.kasir.index') }}"
                           class="rounded-lg bg-gray-200 px-5 py-3 text-sm font-semibold text-gray-700">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                            Simpan Kasir
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
