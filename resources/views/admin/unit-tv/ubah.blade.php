<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">
                RENTAL PLAYSTATION
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">
                Ubah Data TV
            </h2>
        </div>
    </x-slot>
    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                {{-- judulny --}}
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Formulir Ubah TV
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Ubah status unit TV yang dipilih.
                    </p>
                </div>

                {{-- formulir --}}
                <form method="POST" action="{{ route('admin.unit-tv.perbarui', $unitTv->id) }}" class="space-y-6 p-6">

                    @csrf
                    @method('PUT')

                    {{-- kode tv --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 ">
                            Kode TV
                        </label>

                        <input type="text"
                            class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-600 shadow-sm"
                            id="kodeTv" name="kodeTv" value="{{ $unitTv->kode_tv }}" readonly>
                    </div>

                    {{-- status --}}
                    <div>
                        <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                            Status TV
                        </label>
                        <select name="status" id="status"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="tersedia"
                                {{ old('status', $unitTv->status) === 'tersedia' ? 'selected' : '' }}>
                                Tersedia
                            </option>
                            <option value="perbaikan"
                                {{ old('status', $unitTv->status) === 'perbaikan' ? 'selected' : '' }}>
                                Perbaikan
                            </option>
                        </select>

                        @error('status')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    {{-- tombol --}}
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">
                        <a href="{{ route('admin.unit-tv.index') }}"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            Batal
                        </a>
                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
