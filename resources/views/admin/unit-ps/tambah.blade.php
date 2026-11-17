
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Unit PS
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('admin.unit-ps.simpan') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="mb-2 block font-medium">
                            Jenis PS
                        </label>

                        <select name="jenis_ps"
                            class="w-full rounded-md border-gray-300" required>
                            <option value="">Pilih Jenis PS</option>
                            <option value="PS3">PS3</option>
                            <option value="PS4">PS4</option>
                        </select>

                        @error('jenis_ps')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <p class="mb-4 text-sm text-gray-500">
                        Kode PS akan dibuat otomatis setelah data disimpan.
                    </p>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.unit-ps.index') }}"
                           class="rounded bg-gray-500 px-4 py-2 text-white">
                            Kembali
                        </a>

                        <button type="submit"
                            class="rounded bg-blue-600 px-4 py-2 text-white">
                            Simpan PS
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
