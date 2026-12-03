
@php
    $pengguna = auth()->user();

    // ==================================================
    // MENU OWNER
    // ==================================================

    $menuOwner = [
        [
            'label' => 'Dashboard',
            'route' => 'owner.dashboard',
            'aktif' => 'owner.dashboard',
        ],
        [
            'label' => 'Riwayat Penyewaan',
            'route' => 'owner.penyewaan.index',
            'aktif' => 'owner.penyewaan.*',
        ],
        [
            'label' => 'Data Unit',
            'anak' => [
                [
                    'label' => 'Data PS',
                    'route' => 'admin.unit-ps.index',
                    'aktif' => 'admin.unit-ps.*',
                ],
                [
                    'label' => 'Data TV',
                    'route' => 'admin.unit-tv.index',
                    'aktif' => 'admin.unit-tv.*',
                ],
                [
                    'label' => 'Data Tempat',
                    'route' => 'owner.tempat.index',
                    'aktif' => 'owner.tempat.*',
                ],
            ],
        ],
        [
            'label' => 'Manajemen Kasir',
            'route' => 'admin.kasir.index',
            'aktif' => 'admin.kasir.*',
        ],
        [
            'label' => 'Pengaturan Harga',
            'route' => 'owner.harga-sewa.index',
            'aktif' => 'owner.harga-sewa.*',
        ],
        [
            'label' => 'Pengaturan Denda',
            'route' => 'owner.pengaturan-denda.index',
            'aktif' => 'owner.pengaturan-denda.*',
        ],
        [
            'label' => 'Laporan',
            'anak' => [
                [
                    'label' => 'Pendapatan',
                    'route' => 'owner.keuangan.pendapatan.index',
                    'aktif' => 'owner.keuangan.pendapatan.*',
                ],
                [
                    'label' => 'Pengeluaran',
                    'route' => 'owner.keuangan.pengeluaran.index',
                    'aktif' => 'owner.keuangan.pengeluaran.*',
                ],
            ],
        ],
    ];


    // ==================================================
    // MENU ADMIN
    // ==================================================

    $menuAdmin = [
        [
            'label' => 'Dashboard',
            'route' => 'admin.dashboard',
            'aktif' => 'admin.dashboard',
        ],
        [
            'label' => 'Riwayat Penyewaan',
            'route' => 'admin.penyewaan.index',
            'aktif' => 'admin.penyewaan.*',
        ],
        [
            'label' => 'Data Unit',
            'anak' => [
                [
                    'label' => 'Data PS',
                    'route' => 'admin.unit-ps.index',
                    'aktif' => 'admin.unit-ps.*',
                ],
                [
                    'label' => 'Data TV',
                    'route' => 'admin.unit-tv.index',
                    'aktif' => 'admin.unit-tv.*',
                ],
                [
                    'label' => 'Data Tempat',
                    'route' => 'admin.tempat.index',
                    'aktif' => 'admin.tempat.*',
                ],
            ],
        ],
        [
            'label' => 'Manajemen Kasir',
            'route' => 'admin.kasir.index',
            'aktif' => 'admin.kasir.*',
        ],
        [
            'label' => 'Pengaturan Harga',
            'route' => 'admin.harga-sewa.index',
            'aktif' => 'admin.harga-sewa.*',
        ],
        [
            'label' => 'Pengaturan Denda',
            'route' => 'admin.pengaturan-denda.index',
            'aktif' => 'admin.pengaturan-denda.*',
        ],
        [
            'label' => 'Laporan',
            'anak' => [
                [
                    'label' => 'Pendapatan',
                    'route' => 'admin.keuangan.pendapatan.index',
                    'aktif' => 'admin.keuangan.pendapatan.*',
                ],
                [
                    'label' => 'Pengeluaran',
                    'route' => 'admin.keuangan.pengeluaran.index',
                    'aktif' => 'admin.keuangan.pengeluaran.*',
                ],
            ],
        ],
    ];


    // ==================================================
    // MENU KASIR
    // ==================================================

    $menuKasir = [
        [
            'label' => 'Dashboard',
            'route' => 'kasir.dashboard',
            'aktif' => 'kasir.dashboard',
        ],
        [
            'label' => 'Penyewaan',
            'route' => 'kasir.penyewaan.index',
            'aktif' => 'kasir.penyewaan.*',
        ],
        [
            'label' => 'Pengaturan Denda',
            'route' => 'kasir.pengaturan-denda.index',
            'aktif' => 'kasir.pengaturan-denda.index',
        ],
    ];


    // ==================================================
    // MEMILIH MENU BERDASARKAN PERAN
    // ==================================================

    $menu = match ($pengguna->peran) {
        'owner' => $menuOwner,
        'admin' => $menuAdmin,
        'cashier' => $menuKasir,
        default => [],
    };


    // ==================================================
    // FILTER MENU BERDASARKAN KETERSEDIAAN ROUTE
    // ==================================================

    $menu = collect($menu)
        ->map(function ($item) {

            // Filter submenu
            if (isset($item['anak'])) {
                $item['anak'] = collect($item['anak'])
                    ->filter(function ($anak) {
                        return \Illuminate\Support\Facades\Route::has(
                            $anak['route']
                        );
                    })
                    ->values()
                    ->all();
            }

            return $item;
        })
        ->filter(function ($item) {

            // Menu dengan submenu
            if (isset($item['anak'])) {
                return count($item['anak']) > 0;
            }

            // Menu biasa
            return \Illuminate\Support\Facades\Route::has(
                $item['route']
            );
        })
        ->values();


    // ==================================================
    // NAMA PERAN
    // ==================================================

    $namaPeran = [
        'owner' => 'Owner',
        'admin' => 'Admin',
        'cashier' => 'Kasir',
    ][$pengguna->peran] ?? ucfirst($pengguna->peran);

@endphp


{{-- ================================================== --}}
{{-- LATAR BELAKANG SIDEBAR PADA HP --}}
{{-- ================================================== --}}

<div
    x-cloak
    x-show="sidebarOpen"
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-black/40 lg:hidden"
></div>


{{-- ================================================== --}}
{{-- SIDEBAR --}}
{{-- ================================================== --}}

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col
        bg-[#080D35] text-white -translate-x-full
        transition-transform duration-200
        lg:translate-x-0 lg:transition-none"
>

    {{-- LOGO --}}
    <div class="flex h-16 items-center justify-between border-b border-blue-900 px-5">

        <a
            href="{{ route('dashboard') }}"
            class="text-lg font-bold tracking-wide"
        >
            RESPAWN
        </a>

        <button
            type="button"
            @click="sidebarOpen = false"
            aria-label="Tutup menu"
            class="text-xl text-blue-200 hover:text-white lg:hidden"
        >
            &times;
        </button>

    </div>


    {{-- ================================================== --}}
    {{-- MENU UTAMA --}}
    {{-- ================================================== --}}

    <nav class="flex flex-1 flex-col overflow-y-auto px-3 py-5">

        <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wide text-blue-300">
            Menu Utama
        </p>

        <div class="space-y-1">

            @foreach ($menu as $item)

                {{-- MENU DENGAN SUBMENU --}}
                @if (isset($item['anak']))

                    @php
                        $submenuAktif = collect($item['anak'])->contains(
                            fn($anak) => request()->routeIs($anak['aktif'])
                        );
                    @endphp

                    <div x-data="{ buka: @js($submenuAktif) }">

                        <button
                            type="button"
                            @click="buka = !buka"
                            :aria-expanded="buka"
                            class="flex w-full items-center justify-between
                                rounded-md px-3 py-2.5 text-left text-sm
                                text-blue-100 hover:bg-blue-900"
                        >

                            <span>
                                {{ $item['label'] }}
                            </span>

                            <svg
                                class="h-4 w-4 transition-transform"
                                :class="buka ? 'rotate-180' : ''"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m6 9 6 6 6-6"
                                />
                            </svg>

                        </button>


                        {{-- ISI SUBMENU --}}
                        <div
                            x-show="buka"
                            x-cloak
                            class="ml-3 mt-1 space-y-1 border-l border-blue-800 pl-3"
                        >

                            @foreach ($item['anak'] as $anak)

                                @php
                                    $anakAktif = request()->routeIs(
                                        $anak['aktif']
                                    );
                                @endphp

                                <a
                                    href="{{ route($anak['route']) }}"
                                    @if ($anakAktif)
                                        aria-current="page"
                                    @endif
                                    @class([
                                        'block rounded-md px-3 py-2 text-sm',
                                        'bg-blue-700 text-white' => $anakAktif,
                                        'text-blue-200 hover:bg-blue-900' => !$anakAktif,
                                    ])
                                >
                                    {{ $anak['label'] }}
                                </a>

                            @endforeach

                        </div>

                    </div>

                @else

                    {{-- MENU BIASA --}}
                    @php
                        $menuAktif = request()->routeIs($item['aktif']);
                    @endphp

                    <a
                        href="{{ route($item['route']) }}"
                        @if ($menuAktif)
                            aria-current="page"
                        @endif
                        @class([
                            'block rounded-md px-3 py-2.5 text-sm',
                            'bg-blue-700 text-white' => $menuAktif,
                            'text-blue-100 hover:bg-blue-900' => !$menuAktif,
                        ])
                    >
                        {{ $item['label'] }}
                    </a>

                @endif

            @endforeach

        </div>


        {{-- ================================================== --}}
        {{-- INFORMASI PENGGUNA --}}
        {{-- ================================================== --}}

        <div class="mt-auto border-t border-blue-900 pt-4">

            <div class="mb-3 px-3">

                <p class="truncate text-sm font-semibold">
                    {{ $pengguna->name }}
                </p>

                <p class="mt-1 text-xs text-blue-300">
                    {{ $namaPeran }}
                </p>

            </div>


            {{-- PENGATURAN PROFIL --}}
            <a
                href="{{ route('profile.edit') }}"
                class="block rounded-md px-3 py-2.5 text-sm
                    text-blue-100 hover:bg-blue-900"
            >
                Pengaturan Profil
            </a>


            {{-- KELUAR --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="mt-1 w-full rounded-md px-3 py-2.5
                        text-left text-sm text-blue-100 hover:bg-blue-900"
                >
                    Keluar
                </button>
            </form>

        </div>

    </nav>

</aside>


{{-- ================================================== --}}
{{-- HEADER BAGIAN ATAS --}}
{{-- ================================================== --}}

<div class="sticky top-0 z-30 flex h-16 items-center
    border-b border-gray-200 bg-white px-4 lg:ml-64">

    {{-- TOMBOL MENU KHUSUS HP --}}
    <button
        type="button"
        @click="sidebarOpen = !sidebarOpen"
        :aria-expanded="sidebarOpen"
        aria-label="Buka menu"
        class="rounded-md p-2 text-gray-700 hover:bg-gray-100 lg:hidden"
    >

        <svg
            class="h-6 w-6"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
            />
        </svg>

    </button>

    <span class="ml-3 text-sm font-semibold text-gray-800">
        {{ $namaPeran }}
    </span>

</div>
