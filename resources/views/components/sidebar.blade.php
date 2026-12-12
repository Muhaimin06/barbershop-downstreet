@props(['logoUrl' => null])

@php
    $user = auth()->user();
    $role = $user?->role?->name ?? 'owner';
    $isOwner = $role === 'owner';
    $isKapster = $role === 'kapster';
    $isAdmin = $role === 'admin';

    $logoPath = public_path('images/logo.png');
    $logoVersion = file_exists($logoPath) ? filemtime($logoPath) : time();
    $resolvedLogoUrl = $logoUrl ?: (asset('images/logo.png') . '?v=' . $logoVersion);

    $navClass = fn (string $pattern) => request()->routeIs($pattern)
        ? 'bg-gradient-to-r from-[#D4AF37]/20 via-[#1E1E1E] to-[#1E1E1E] text-[#D4AF37] border-l-4 border-[#D4AF37] font-semibold shadow-sm'
        : 'text-neutral-300 hover:bg-[#1E1E1E] hover:text-[#D4AF37] border-l-4 border-transparent';
@endphp

{{-- Backdrop Mobile Off-Canvas --}}
<div
    x-show="mobileOpen"
    x-cloak
    x-transition:enter="transition-opacity ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="mobileOpen = false"
    class="fixed inset-0 z-40 bg-black/70 backdrop-blur-[2px] lg:hidden no-print"
></div>

{{-- Fixed Left Sidebar --}}
<aside
    :class="[
        mobileOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full lg:translate-x-0',
        collapsed ? 'lg:w-20' : 'lg:w-64'
    ]"
    class="fixed top-0 left-0 z-50 flex h-screen w-64 flex-col border-r border-neutral-800/90 bg-[#171717] text-white transition-all duration-200 ease-in-out no-print"
>
    {{-- Brand Header --}}
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-neutral-800 bg-[#111111] px-3.5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden min-w-0">
            <img
                src="{{ $resolvedLogoUrl }}"
                alt="Downstreet Barbershop"
                class="h-10 w-10 shrink-0 rounded-xl border border-[#D4AF37]/30 bg-[#171717] p-1 object-contain shadow-md shadow-[#D4AF37]/10"
            >
            <div x-show="!collapsed" class="leading-tight whitespace-nowrap min-w-0">
                <span class="block text-sm font-extrabold tracking-wider text-[#D4AF37]">DOWNSTREET</span>
                <span class="block text-[10px] font-semibold tracking-[0.2em] text-neutral-400">BARBERSHOP</span>
            </div>
        </a>

        {{-- Tombol Collapse/Expand Desktop --}}
        <button
            type="button"
            @click="collapsed = !collapsed"
            title="Toggle Sidebar"
            class="hidden lg:inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-neutral-800 bg-[#171717] text-neutral-400 hover:border-[#D4AF37]/50 hover:bg-[#1E1E1E] hover:text-[#D4AF37] transition"
        >
            <i x-show="!collapsed" data-lucide="panel-left-close" class="h-4 w-4"></i>
            <i x-show="collapsed" data-lucide="panel-left-open" class="h-4 w-4"></i>
        </button>

        {{-- Tombol Tutup Mobile --}}
        <button
            type="button"
            @click="mobileOpen = false"
            class="lg:hidden inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-neutral-800 bg-[#1E1E1E] text-neutral-300 hover:border-[#D4AF37]/50 hover:text-[#D4AF37] transition"
            aria-label="Tutup Menu"
        >
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>

    {{-- Menu Navigasi --}}
    <nav class="flex-1 space-y-5 overflow-y-auto px-2.5 py-4 text-sm">
        @if ($isKapster)
            <div>
                <p x-show="!collapsed" class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-neutral-500">
                    MENU UTAMA
                </p>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('dashboard') }}" :title="collapsed ? 'Dashboard' : ''">
                            <i data-lucide="layout-dashboard" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('transactions.create') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('transactions.create') }}" :title="collapsed ? 'Tambah Transaksi' : ''">
                            <i data-lucide="plus-circle" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Tambah Transaksi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('transactions.my') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('transactions.my') }}" :title="collapsed ? 'Riwayat Transaksi Saya' : ''">
                            <i data-lucide="history" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Riwayat Transaksi Saya</span>
                        </a>
                    </li>
                </ul>
            </div>
        @else
            <div>
                <p x-show="!collapsed" class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-neutral-500">
                    MENU UTAMA
                </p>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('dashboard') }}" :title="collapsed ? 'Dashboard' : ''">
                            <i data-lucide="layout-dashboard" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('transactions.create') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('transactions.create') }}" :title="collapsed ? 'Pencatatan Transaksi' : ''">
                            <i data-lucide="receipt" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Pencatatan Transaksi</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <p x-show="!collapsed" class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-neutral-500">
                    DATA MASTER
                </p>
                <ul class="space-y-1">
                    @if ($isOwner)
                        <li>
                            <a href="{{ route('barbers.index') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('barbers.*') }}" :title="collapsed ? 'Data Kapster' : ''">
                                <i data-lucide="user-check" class="h-4 w-4 shrink-0"></i>
                                <span x-show="!collapsed" class="truncate">Data Kapster</span>
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('services.index') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('services.*') }}" :title="collapsed ? 'Data Layanan' : ''">
                            <i data-lucide="scissors" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Data Layanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('customers.index') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('customers.*') }}" :title="collapsed ? 'Data Pelanggan' : ''">
                            <i data-lucide="users" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Data Pelanggan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <p x-show="!collapsed" class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-neutral-500">
                    MANAJEMEN
                </p>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('transactions.index') }}" :title="collapsed ? 'Riwayat Transaksi' : ''">
                            <i data-lucide="file-spreadsheet" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Riwayat Transaksi</span>
                        </a>
                    </li>
                    @if ($isOwner)
                        <li>
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('reports.*') }}" :title="collapsed ? 'Laporan Keuangan' : ''">
                                <i data-lucide="bar-chart-3" class="h-4 w-4 shrink-0"></i>
                                <span x-show="!collapsed" class="truncate">Laporan Keuangan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('expenses.index') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('expenses.*') }}" :title="collapsed ? 'Pengeluaran' : ''">
                                <i data-lucide="wallet" class="h-4 w-4 shrink-0"></i>
                                <span x-show="!collapsed" class="truncate">Pengeluaran</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            @if ($isOwner)
                <div>
                    <p x-show="!collapsed" class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-neutral-500">
                        PENGATURAN
                    </p>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('users.index') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('users.*') }}" :title="collapsed ? 'Manajemen Pengguna' : ''">
                                <i data-lucide="shield-check" class="h-4 w-4 shrink-0"></i>
                                <span x-show="!collapsed" class="truncate">Manajemen Pengguna</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('settings.edit') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('settings.*') }}" :title="collapsed ? 'Pengaturan Barbershop' : ''">
                                <i data-lucide="settings" class="h-4 w-4 shrink-0"></i>
                                <span x-show="!collapsed" class="truncate">Pengaturan Barbershop</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endif
        @endif

        {{-- Bagian AKUN --}}
        <div class="pt-2 border-t border-neutral-800/80">
            <p x-show="!collapsed" class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-neutral-500">
                AKUN
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-r-xl px-3 py-2.5 transition {{ $navClass('profile.*') }}" :title="collapsed ? 'Profil' : ''">
                        <i data-lucide="user" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!collapsed" class="truncate">Profil</span>
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full items-center gap-3 rounded-r-xl px-3 py-2.5 text-left text-neutral-300 hover:bg-red-500/10 hover:text-red-400 border-l-4 border-transparent transition"
                            :title="collapsed ? 'Logout' : ''"
                        >
                            <i data-lucide="log-out" class="h-4 w-4 shrink-0"></i>
                            <span x-show="!collapsed" class="truncate">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
</aside>