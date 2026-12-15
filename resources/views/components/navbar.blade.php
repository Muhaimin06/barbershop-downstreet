
@props(['title' => 'Dashboard', 'breadcrumbs' => []])

@php
    $user = auth()->user();
    $roleLabel = strtoupper($user?->role?->name ?? 'OWNER');
    $userName = $user?->name ?? 'Pengguna';
    $initial = strtoupper(substr($userName, 0, 1));
    $profilePhoto = $user?->profile_photo_path;
    $profilePhotoUrl = $profilePhoto
        ? asset('storage/' . $profilePhoto)
        : null;
@endphp

<header class="sticky top-0 z-30 flex h-16 w-full items-center justify-between border-b border-[#303030] bg-[#151515]/95 px-4 backdrop-blur-md sm:px-6 no-print">

    {{-- BAGIAN KIRI --}}
    <div class="flex min-w-0 items-center gap-3">

        {{-- Hamburger Mobile --}}
        <button
            type="button"
            @click="mobileOpen = true"
            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[#383838] bg-[#202020] text-[#D9B96E] transition-all duration-200 hover:border-[#C5A45B] hover:bg-[#292929] active:scale-95 lg:hidden"
            aria-label="Buka Menu"
        >
            <i data-lucide="menu" class="h-4 w-4"></i>
        </button>

        {{-- Judul dan Breadcrumb --}}
        <div class="min-w-0">
            <h1 class="truncate text-sm font-bold tracking-wide text-white sm:text-base">
                {{ $title }}
            </h1>

            <nav
                aria-label="Breadcrumb"
                class="hidden items-center gap-1.5 text-[11px] text-[#858585] sm:flex"
            >
                <a
                    href="{{ route('dashboard') }}"
                    class="transition-colors duration-200 hover:text-[#D9B96E]"
                >
                    Home
                </a>

                @foreach ($breadcrumbs as $crumb)
                    <i data-lucide="chevron-right" class="h-3 w-3 text-[#555555]"></i>

                    @if (!empty($crumb['url']))
                        <a
                            href="{{ $crumb['url'] }}"
                            class="transition-colors duration-200 hover:text-[#D9B96E]"
                        >
                            {{ $crumb['label'] }}
                        </a>
                    @else
                        <span class="font-medium text-[#D9B96E]">
                            {{ $crumb['label'] }}
                        </span>
                    @endif
                @endforeach
            </nav>
        </div>
    </div>

    {{-- BAGIAN KANAN --}}
    <div
        class="flex shrink-0 items-center gap-3"
        x-data="{ openProfile: false }"
    >
        <div class="relative">

            {{-- TOMBOL PROFIL --}}
            <button
                type="button"
                @click="openProfile = !openProfile"
                @keydown.escape.window="openProfile = false"
                :aria-expanded="openProfile"
                aria-label="Menu profil pengguna"
                class="group flex items-center gap-2 rounded-lg border border-[#383838] bg-[#202020] px-2 py-1.5 text-left transition-all duration-200 hover:border-[#C5A45B] hover:bg-[#292929] sm:gap-2.5 sm:px-3"
            >

                {{-- AVATAR --}}
                @if ($profilePhotoUrl)
                    <img
                        src="{{ $profilePhotoUrl }}"
                        alt="Foto profil {{ $userName }}"
                        class="h-8 w-8 shrink-0 rounded-full border border-[#C5A45B] object-cover transition-transform duration-200 group-hover:scale-105"
                    >
                @else
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#C5A45B]/50 bg-[#292929] text-xs font-bold text-[#D9B96E] transition-colors group-hover:bg-[#35302A]">
                        {{ $initial }}
                    </div>
                @endif

                {{-- INFORMASI PENGGUNA --}}
                <div class="hidden leading-tight md:block">
                    <span class="block max-w-[140px] truncate text-xs font-semibold text-white">
                        {{ $userName }}
                    </span>

                    <span class="mt-0.5 block text-[10px] font-bold tracking-wider text-[#D9B96E]">
                        {{ $roleLabel }}
                    </span>
                </div>

                {{-- ICON DROPDOWN --}}
                <i
                    data-lucide="chevron-down"
                    class="h-4 w-4 text-[#858585] transition-transform duration-200"
                    :class="openProfile ? 'rotate-180 text-[#D9B96E]' : ''"
                ></i>
            </button>

            {{-- DROPDOWN PROFIL --}}
            <div
                x-show="openProfile"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-2"
                @click.outside="openProfile = false"
                class="absolute right-0 z-40 mt-2 w-64 overflow-hidden rounded-xl border border-[#383838] bg-[#191919] py-1.5 shadow-2xl shadow-black/30"
            >

                {{-- IDENTITAS PENGGUNA --}}
                <div class="flex items-center gap-3 border-b border-[#303030] px-4 py-4">

                    @if ($profilePhotoUrl)
                        <img
                            src="{{ $profilePhotoUrl }}"
                            alt="Foto profil {{ $userName }}"
                            class="h-12 w-12 shrink-0 rounded-full border border-[#C5A45B] object-cover"
                        >
                    @else
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-[#C5A45B]/50 bg-[#292929] text-lg font-bold text-[#D9B96E]">
                            {{ $initial }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold text-white">
                            {{ $userName }}
                        </p>

                        <p class="mt-1 text-[10px] font-bold tracking-wider text-[#D9B96E]">
                            {{ $roleLabel }}
                        </p>
                    </div>
                </div>

                {{-- MENU PROFIL --}}
                <a
                    href="{{ route('profile.edit') }}"
                    @click="openProfile = false"
                    class="flex items-center gap-3 px-4 py-3 text-xs text-[#D0D0D0] transition-colors duration-200 hover:bg-[#292929] hover:text-[#D9B96E]"
                >
                    <i data-lucide="user-round" class="h-4 w-4 text-[#A88B4D]"></i>
                    <span>Profil Saya</span>
                </a>

                <div class="mx-3 border-t border-[#303030]"></div>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="flex w-full items-center gap-3 px-4 py-3 text-left text-xs text-[#E07878] transition-colors duration-200 hover:bg-[#382020] hover:text-red-400"
                    >
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        <span>Keluar dari Akun</span>
                    </button>
                </form>

            </div>
        </div>
    </div>
</header>
