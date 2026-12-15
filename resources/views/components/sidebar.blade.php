
@props(['logoUrl' => null])

@php
    $user = auth()->user();
    $role = $user?->role?->name ?? 'owner';

    $isOwner = $role === 'owner';
    $isKapster = $role === 'kapster';

    $logoPath = public_path('images/logo.png');
    $hasLogo = file_exists($logoPath) && is_readable($logoPath);

    $logoVersion = $hasLogo ? filemtime($logoPath) : time();

    $logoUrl = $logoUrl ?: asset('images/logo.png') . '?v=' . $logoVersion;
@endphp

{{-- Overlay Mobile --}}
<div
    x-show="mobileOpen"
    x-cloak
    x-transition.opacity
    @click="mobileOpen = false"
    class="fixed inset-0 z-40 bg-black/70 backdrop-blur-[2px] lg:hidden"
></div>

{{-- Sidebar --}}
<aside
    :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    :style="collapsed ? 'width:80px' : 'width:256px'"
    class="fixed inset-y-0 left-0 z-50 flex flex-col
           border-r border-[#303030] bg-[#111111] text-white
           transition-all duration-300 ease-in-out
           -translate-x-full lg:translate-x-0"
>
    {{-- Header / Logo --}}
    <div class="flex h-20 shrink-0 items-center border-b border-[#303030] px-4">

        <a
            href="{{ route('dashboard') }}"
            class="flex min-w-0 flex-1 items-center gap-3"
        >
            @if ($hasLogo)
                <img
                    src="{{ $logoUrl }}"
                    alt="Logo Downstreet"
                    class="h-12 w-12 shrink-0 object-contain"
                >
            @else
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg border border-[#C5A45B]/40 bg-[#252525] text-[#D9B96E]">
                    <i data-lucide="scissors" class="h-6 w-6"></i>
                </div>
            @endif

            <div
                x-show="!collapsed"
                x-cloak
                x-transition.opacity
                class="min-w-0"
            >
                <h2 class="whitespace-nowrap text-base font-bold tracking-[0.12em] text-white">
                    DOWNSTREET
                </h2>

                <p class="mt-0.5 whitespace-nowrap text-[10px] font-semibold tracking-[0.25em] text-[#C5A45B]">
                    BARBERSHOP
                </p>
            </div>
        </a>

        {{-- Tutup Mobile --}}
        <button
            type="button"
            @click="mobileOpen = false"
            class="ml-auto rounded-lg p-2 text-gray-400 transition hover:bg-[#292929] hover:text-[#D9B96E] lg:hidden"
            aria-label="Tutup menu"
        >
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>

    {{-- Tombol Collapse Desktop --}}
    <div
        class="hidden shrink-0 px-3 pt-3 lg:flex"
        :class="collapsed ? 'justify-center' : 'justify-end'"
    >
        <button
            type="button"
            @click="collapsed = !collapsed"
            class="flex h-9 w-9 items-center justify-center rounded-lg border border-transparent text-gray-400 transition-all duration-200 hover:border-[#45402F] hover:bg-[#252525] hover:text-[#D9B96E] active:scale-95"
            aria-label="Perkecil atau perbesar sidebar"
            :title="collapsed ? 'Perbesar sidebar' : 'Perkecil sidebar'"
        >
            <i
                :data-lucide="collapsed ? 'panel-left-open' : 'panel-left-close'"
                class="h-5 w-5"
            ></i>
        </button>
    </div>

    {{-- Navigasi --}}
    <nav class="flex-1 space-y-6 overflow-x-hidden overflow-y-auto px-3 py-5">

        {{-- MENU UTAMA --}}
        <div>
            <p
                x-show="!collapsed"
                x-cloak
                class="mb-3 whitespace-nowrap px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500"
            >
                Menu Utama
            </p>

            <a
                href="{{ route('dashboard') }}"
                @click="mobileOpen = false"
                title="Dashboard"
                class="group flex items-center gap-3 rounded-lg border-l-2 px-3 py-3 text-sm font-semibold transition-all duration-200"
                :class="collapsed ? 'justify-center' : ''"
                @if(request()->routeIs('dashboard'))
                    style="border-left-color:#C5A45B;background:#29251B;color:#D9B96E;"
                @else
                    style="border-left-color:transparent;"
                @endif
            >
                <i data-lucide="layout-dashboard" class="h-5 w-5 shrink-0"></i>

                <span
                    x-show="!collapsed"
                    x-cloak
                    class="whitespace-nowrap"
                >
                    Dashboard
                </span>
            </a>
        </div>

        @if ($isKapster)

            {{-- MENU KAPSTER --}}
            <div>
                <p
                    x-show="!collapsed"
                    x-cloak
                    class="mb-3 whitespace-nowrap px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500"
                >
                    Transaksi
                </p>

                <a
                    href="{{ route('transactions.create') }}"
                    @click="mobileOpen = false"
                    title="Tambah Transaksi"
                    class="mb-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                    :class="collapsed ? 'justify-center' : ''"
                >
                    <i data-lucide="plus-circle" class="h-5 w-5 shrink-0"></i>

                    <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                        Tambah Transaksi
                    </span>
                </a>

                <a
                    href="{{ route('transactions.my') }}"
                    @click="mobileOpen = false"
                    title="Riwayat Transaksi Saya"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                    :class="collapsed ? 'justify-center' : ''"
                >
                    <i data-lucide="history" class="h-5 w-5 shrink-0"></i>

                    <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                        Riwayat Transaksi Saya
                    </span>
                </a>
            </div>

        @else

            {{-- OPERASIONAL --}}
            <div>
                <p
                    x-show="!collapsed"
                    x-cloak
                    class="mb-3 whitespace-nowrap px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500"
                >
                    Operasional
                </p>

                <a
                    href="{{ route('transactions.create') }}"
                    @click="mobileOpen = false"
                    title="Pencatatan Transaksi"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm transition-all duration-200"
                    :class="collapsed ? 'justify-center' : ''"
                    @if(request()->routeIs('transactions.create'))
                        style="background:#29251B;color:#D9B96E;"
                    @else
                        style="color:#D1D5DB;"
                    @endif
                >
                    <i data-lucide="receipt" class="h-5 w-5 shrink-0"></i>

                    <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                        Pencatatan Transaksi
                    </span>
                </a>
            </div>

            {{-- DATA MASTER --}}
            <div>
                <p
                    x-show="!collapsed"
                    x-cloak
                    class="mb-3 whitespace-nowrap px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500"
                >
                    Data Master
                </p>

                @if ($isOwner)
                    <a
                        href="{{ route('barbers.index') }}"
                        @click="mobileOpen = false"
                        title="Data Kapster"
                        class="mb-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                        :class="collapsed ? 'justify-center' : ''"
                    >
                        <i data-lucide="scissors" class="h-5 w-5 shrink-0"></i>

                        <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                            Data Kapster
                        </span>
                    </a>
                @endif

                <a
                    href="{{ route('services.index') }}"
                    @click="mobileOpen = false"
                    title="Data Layanan"
                    class="mb-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                    :class="collapsed ? 'justify-center' : ''"
                >
                    <i data-lucide="concierge-bell" class="h-5 w-5 shrink-0"></i>

                    <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                        Data Layanan
                    </span>
                </a>

                <a
                    href="{{ route('customers.index') }}"
                    @click="mobileOpen = false"
                    title="Data Pelanggan"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                    :class="collapsed ? 'justify-center' : ''"
                >
                    <i data-lucide="users" class="h-5 w-5 shrink-0"></i>

                    <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                        Data Pelanggan
                    </span>
                </a>
            </div>

            {{-- MANAGEMENT OWNER --}}
            @if ($isOwner)
                <div>
                    <p
                        x-show="!collapsed"
                        x-cloak
                        class="mb-3 whitespace-nowrap px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500"
                    >
                        Management
                    </p>

                    <a
                        href="{{ route('transactions.index') }}"
                        @click="mobileOpen = false"
                        title="Riwayat Transaksi"
                        class="mb-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                        :class="collapsed ? 'justify-center' : ''"
                    >
                        <i data-lucide="clipboard-list" class="h-5 w-5 shrink-0"></i>

                        <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                            Riwayat Transaksi
                        </span>
                    </a>

                    <a
                        href="{{ route('reports.index') }}"
                        @click="mobileOpen = false"
                        title="Laporan"
                        class="mb-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                        :class="collapsed ? 'justify-center' : ''"
                    >
                        <i data-lucide="chart-no-axes-combined" class="h-5 w-5 shrink-0"></i>

                        <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                            Laporan
                        </span>
                    </a>

                    <a
                        href="{{ route('expenses.index') }}"
                        @click="mobileOpen = false"
                        title="Pengeluaran"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                        :class="collapsed ? 'justify-center' : ''"
                    >
                        <i data-lucide="wallet" class="h-5 w-5 shrink-0"></i>

                        <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                            Pengeluaran
                        </span>
                    </a>
                </div>

                {{-- PENGATURAN --}}
                <div>
                    <p
                        x-show="!collapsed"
                        x-cloak
                        class="mb-3 whitespace-nowrap px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500"
                    >
                        Pengaturan
                    </p>

                    <a
                        href="{{ route('users.index') }}"
                        @click="mobileOpen = false"
                        title="Manajemen Pengguna"
                        class="mb-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                        :class="collapsed ? 'justify-center' : ''"
                    >
                        <i data-lucide="user-cog" class="h-5 w-5 shrink-0"></i>

                        <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                            Manajemen Pengguna
                        </span>
                    </a>

                    <a
                        href="{{ route('settings.edit') }}"
                        @click="mobileOpen = false"
                        title="Pengaturan"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
                        :class="collapsed ? 'justify-center' : ''"
                    >
                        <i data-lucide="settings" class="h-5 w-5 shrink-0"></i>

                        <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                            Pengaturan
                        </span>
                    </a>
                </div>
            @endif

        @endif
    </nav>

    {{-- FOOTER --}}
    <div class="shrink-0 border-t border-[#303030] p-3">

        <a
            href="{{ route('profile.edit') }}"
            @click="mobileOpen = false"
            title="Profil Saya"
            class="mb-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#252525] hover:text-[#D9B96E]"
            :class="collapsed ? 'justify-center' : ''"
        >
            <i data-lucide="user-round" class="h-5 w-5 shrink-0"></i>

            <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                Profil Saya
            </span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                title="Logout"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-300 transition-all duration-200 hover:bg-[#302020] hover:text-red-300"
                :class="collapsed ? 'justify-center' : ''"
            >
                <i data-lucide="log-out" class="h-5 w-5 shrink-0"></i>

                <span x-show="!collapsed" x-cloak class="whitespace-nowrap">
                    Logout
                </span>
            </button>
        </form>
    </div>
</aside>
