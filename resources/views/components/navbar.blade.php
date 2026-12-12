@props(['title' => 'Dashboard', 'breadcrumbs' => []])

@php
    $user = auth()->user();
    $roleLabel = strtoupper($user?->role?->name ?? 'OWNER');
@endphp

<header class="sticky top-0 z-30 flex h-16 w-full items-center justify-between border-b border-neutral-200/90 bg-white/95 backdrop-blur-sm px-4 sm:px-6 no-print">
    <div class="flex items-center gap-3 min-w-0">
        {{-- Tombol Hamburger khusus Mobile --}}
        <button
            type="button"
            @click="mobileOpen = true"
            class="lg:hidden inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-neutral-200 bg-[#F5F5F5] text-[#111111] hover:border-[#D4AF37] hover:text-[#D4AF37] transition"
            aria-label="Buka Menu"
        >
            <i data-lucide="menu" class="h-4 w-4"></i>
        </button>

        <div class="min-w-0">
            <h1 class="truncate text-sm sm:text-base font-bold tracking-tight text-[#111111]">{{ $title }}</h1>
            <nav aria-label="Breadcrumb" class="hidden sm:flex items-center gap-1.5 text-[11px] text-[#777777]">
                <a href="{{ route('dashboard') }}" class="hover:text-[#D4AF37] transition">Home</a>
                @foreach ($breadcrumbs as $crumb)
                    <span>/</span>
                    @if (!empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-[#D4AF37] transition">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-[#222222] font-medium">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        </div>
    </div>

    <div class="flex items-center gap-3 shrink-0" x-data="{ openProfile: false }">
        <div class="relative">
            <button
                type="button"
                @click="openProfile = !openProfile"
                class="flex items-center gap-2.5 rounded-xl border border-neutral-200 bg-[#FAFAFA] px-2.5 py-1.5 text-left hover:border-[#D4AF37] transition"
            >
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#171717] text-xs font-bold text-[#D4AF37] ring-1 ring-[#D4AF37]/40">
                    {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                </div>
                <div class="hidden md:block leading-tight">
                    <span class="block text-xs font-semibold text-[#222222]">{{ $user?->name ?? 'Pengguna' }}</span>
                    <span class="block text-[10px] font-bold tracking-wider text-[#D4AF37]">{{ $roleLabel }}</span>
                </div>
                <i data-lucide="chevron-down" class="h-4 w-4 text-[#777777]"></i>
            </button>

            <div
                x-show="openProfile"
                x-cloak
                x-transition
                @click.outside="openProfile = false"
                class="absolute right-0 mt-2 w-48 rounded-xl border border-neutral-200 bg-white py-1.5 shadow-xl z-40"
            >
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-[#222222] hover:bg-[#F5F5F5]">
                    <i data-lucide="user" class="h-4 w-4 text-[#777777]"></i>
                    <span>Profil Saya</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-xs text-red-600 hover:bg-red-50">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>