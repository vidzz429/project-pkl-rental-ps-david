
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Unit PS
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 text-green-800 p-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-100 text-red-800 p-3">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-xl p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Data Unit PS
                        </h3>
                        <p class="text-sm text-gray-500">
                            Kelola PS untuk penggunaan di tempat dan dibawa pulang.
                        </p>
                    </div>

                    <a
                        href="{{ route($prefix . '.unit-ps.tambah') }}"
                        class="inline-flex justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700"
                    >
                        Tambah Unit PS
                    </a>
                </div>

                <div class="mb-4">
                    <input
                        type="text"
                        id="pencarianPS"
                        placeholder="Cari kode atau jenis PS..."
                        class="w-full sm:max-w-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No.</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kode PS</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jenis PS</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Penempatan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="daftarUnitPS" class="bg-white divide-y divide-gray-200">
                            @forelse ($daftar_ps as $unit)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                        {{ $unit->kode_ps }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $unit->jenis_ps }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $unit->penempatan === 'di_tempat' ? 'Di Tempat' : 'Dibawa Pulang' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        @if ($unit->status === 'tersedia')
                                            <span class="px-2 py-1 rounded-full bg-green-100 text-green-700">
                                                Tersedia
                                            </span>
                                        @elseif ($unit->status === 'disewa')
                                            <span class="px-2 py-1 rounded-full bg-blue-100 text-blue-700">
                                                Disewa
                                            </span>
                                        @else
                                            <span class="px-2 py-1 rounded-full bg-red-100 text-red-700">
                                                Perbaikan
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        @if ($unit->status !== 'disewa')
                                            <a
                                                href="{{ route($prefix . '.unit-ps.ubah', $unit->id) }}"
                                                class="text-indigo-600 hover:text-indigo-800"
                                            >
                                                Ubah Status
                                            </a>
                                        @else
                                            <span class="text-gray-400">Sedang disewa</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada unit PS.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.getElementById('pencarianPS').addEventListener('input', function () {
            const kataKunci = this.value.toLowerCase();

            document.querySelectorAll('#daftarUnitPS tr').forEach(function (baris) {
                baris.style.display = baris.textContent.toLowerCase().includes(kataKunci)
                    ? ''
                    : 'none';
            });
        });
    </script>
</x-app-layout>
