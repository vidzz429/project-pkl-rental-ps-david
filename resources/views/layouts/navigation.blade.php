@php
    $pengguna = auth()->user();

    // label: teks menu | route: tujuan | aktif: pola route supaya menu tetap menyala
    // anak: submenu (kalau ada, menu jadi dropdown)
    $menu = match ($pengguna->peran) {
        'owner' => [
            ['label' => 'Dashboard', 'route' => 'owner.dashboard', 'aktif' => 'owner.dashboard'],
            ['label' => 'Penyewaan', 'route' => 'kasir.penyewaan.index', 'aktif' => 'kasir.penyewaan.*'],
            [
                'label' => 'Data Unit',
                'anak' => [
                    ['label' => 'Data PS', 'route' => 'admin.unit-ps.index', 'aktif' => 'admin.unit-ps.*'],
                    ['label' => 'Data TV', 'route' => 'admin.unit-tv.index', 'aktif' => 'admin.unit-tv.*'],
                    ['label' => 'Data Tempat', 'route' => 'owner.tempat.index', 'aktif' => 'owner.tempat.*'],
                ],
            ],
            ['label' => 'Manajemen Kasir', 'route' => 'admin.kasir.index', 'aktif' => 'admin.kasir.*'],
            ['label' => 'Pengaturan Harga', 'route' => 'owner.harga-sewa.index', 'aktif' => 'owner.harga-sewa.*'],
        ],

        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'aktif' => 'admin.dashboard'],
            [
                'label' => 'Data Unit',
                'anak' => [
                    ['label' => 'Data PS', 'route' => 'admin.unit-ps.index', 'aktif' => 'admin.unit-ps.*'],
                    ['label' => 'Data TV', 'route' => 'admin.unit-tv.index', 'aktif' => 'admin.unit-tv.*'],
                    ['label' => 'Data Tempat', 'route' => 'admin.tempat.index', 'aktif' => 'admin.tempat.*'],
                ],
            ],
            ['label' => 'Manajemen Kasir', 'route' => 'admin.kasir.index', 'aktif' => 'admin.kasir.*'],
        ],

        'cashier' => [
            ['label' => 'Dashboard', 'route' => 'kasir.dashboard', 'aktif' => 'kasir.dashboard'],
            ['label' => 'Penyewaan', 'route' => 'kasir.penyewaan.index', 'aktif' => 'kasir.penyewaan.*'],
        ],

        default => [],
    };

    $namaPeran =
        [
            'owner' => 'Owner',
            'admin' => 'Admin',
            'cashier' => 'Kasir',
        ][$pengguna->peran] ?? ucfirst($pengguna->peran);
@endphp

<div>

    <!-- Latar belakang menu mobile -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden">
    </div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-[#080D35] text-white transition-transform duration-200">

        <!-- Logo -->
        <div class="flex h-16 items-center justify-between border-b border-blue-900 px-6">

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <svg viewBox="40 40 100 100" class="h-10 w-10" role="img" aria-label="Respawn">
                    <rect x="40" y="40" width="100" height="100" rx="22" class="fill-blue-600" />
                    <path d="M112.5 77 A26 26 0 1 1 96.7 64.9" fill="none" stroke="#fff" stroke-width="6"
                        stroke-linecap="round" />
                    <polygon points="106,67 98.8,56 94.6,73" fill="#fff" />
                    <polygon points="84,79 84,101 101,90" fill="#fff" />
                </svg>
                <span class="text-lg font-bold tracking-wide">RESPAWN</span>
            </a>

            <button @click="sidebarOpen = false" aria-label="Tutup menu"
                class="text-xl text-blue-200 hover:text-white lg:hidden">
                &times;
            </button>

        </div>

        <!-- Menu -->
        <nav class="flex flex-1 flex-col overflow-y-auto px-4 py-5">

            <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-blue-300">
                Menu Utama
            </p>

            <div class="space-y-1.5">

                @foreach ($menu as $item)
                    @if (isset($item['anak']))
                        {{-- Menu dropdown --}}
                        @php
                            $adaAnakAktif = collect($item['anak'])->contains(
                                fn($anak) => request()->routeIs($anak['aktif']),
                            );
                        @endphp

                        <div x-data="{ buka: @js($adaAnakAktif) }">
                            <button type="button" @click="buka = !buka" :aria-expanded="buka"
                                class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-blue-100 transition hover:bg-blue-900">

                                {{ $item['label'] }}

                                <svg class="h-4 w-4 transition-transform" :class="buka ? 'rotate-180' : ''"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="m19 9-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="buka" x-transition class="ml-3 mt-1 space-y-1 border-l border-blue-800 pl-3">

                                @foreach ($item['anak'] as $anak)
                                    @php $anakAktif = request()->routeIs($anak['aktif']); @endphp

                                    <a href="{{ route($anak['route']) }}"
                                        @if ($anakAktif) aria-current="page" @endif
                                        @class([
                                            'block rounded-lg px-3 py-2 text-sm transition',
                                            'bg-blue-600 text-white' => $anakAktif,
                                            'text-blue-200 hover:bg-blue-900' => !$anakAktif,
                                        ])>
                                        {{ $anak['label'] }}
                                    </a>
                                @endforeach

                            </div>
                        </div>
                    @else
                        {{-- Menu biasa --}}
                        @php $menuAktif = request()->routeIs($item['aktif']); @endphp

                        <a href="{{ route($item['route']) }}"
                            @if ($menuAktif) aria-current="page" @endif @class([
                                'block rounded-lg px-3 py-2.5 text-sm font-medium transition',
                                'bg-blue-600 text-white' => $menuAktif,
                                'text-blue-100 hover:bg-blue-900' => !$menuAktif,
                            ])>
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach

            </div>

            <!-- Profil dan Keluar -->
            <div class="mt-auto border-t border-blue-900 pt-4">

                <div class="mb-4 px-3">
                    <p class="truncate text-sm font-semibold text-white">{{ $pengguna->name }}</p>
                    <p class="mt-1 truncate text-xs text-blue-300">{{ $pengguna->email }}</p>
                </div>

                <a href="{{ route('profile.edit') }}"
                    class="block rounded-lg px-3 py-2.5 text-sm text-blue-100 transition hover:bg-blue-900">
                    Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="mt-1 w-full rounded-lg px-3 py-2.5 text-left text-sm text-blue-100 transition hover:bg-blue-900">
                        Keluar
                    </button>
                </form>

            </div>

        </nav>
    </aside>

    <!-- Header dan Tombol Sidebar -->
    <div :class="sidebarOpen ? 'lg:ml-72' : 'lg:ml-0'"
        class="sticky top-0 z-30 flex h-16 items-center border-b border-gray-200 bg-white px-4 transition-all duration-200">

        <button @click="sidebarOpen = !sidebarOpen" :aria-expanded="sidebarOpen" aria-label="Buka atau tutup menu"
            class="rounded-md p-2 text-gray-700 hover:bg-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                <path d="M0 0h24v24H0z" fill="none" />
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="1.5">
                    <rect width="6" height="6" x="3.667" y="3.667" rx="1.333" ry="1.333" />
                    <circle cx="17.333" cy="17.333" r="3.333" />
                    <path
                        d="m9.667 14.333l-6 6m0-6l6 6m7.089-16.898l-3.021 5.232a.667.667 0 0 0 .577 1h6.041a.667.667 0 0 0 .578-1l-3.022-5.232a.667.667 0 0 0-1.154 0Z" />
                </g>
            </svg>
        </button>

        <span class="ml-3 font-bold text-[#080D35]">{{ $namaPeran }}</span>

    </div>

</div>
