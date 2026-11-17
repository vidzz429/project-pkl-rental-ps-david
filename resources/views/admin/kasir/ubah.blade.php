
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ubah Data Kasir
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.kasir.perbarui', $kasir->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block mb-2">Nama Kasir</label>
                        <input type="text" name="name"
                            value="{{ old('name', $kasir->name) }}"
                            class="w-full rounded-md border-gray-300"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $kasir->email) }}"
                            class="w-full rounded-md border-gray-300"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2">Password Baru</label>
                        <input type="password" name="password"
                            class="w-full rounded-md border-gray-300">
                        <p class="text-sm text-gray-500 mt-1">
                            Kosongkan jika tidak ingin mengganti password.
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                            class="w-full rounded-md border-gray-300">
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.kasir.index') }}"
                            class="px-4 py-2 bg-gray-200 rounded-md">
                            Kembali
                        </a>

                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
