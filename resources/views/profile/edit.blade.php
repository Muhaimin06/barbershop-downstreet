@php
    $roleName = strtoupper($user->role?->name ?? 'USER');
    $initial = strtoupper(mb_substr($user->name ?? 'U', 0, 1));
@endphp

<x-app-layout
    title="Profil"
    :breadcrumbs="[
        ['label' => 'Profil', 'url' => null],
    ]"
>
    <div class="space-y-6">
        {{-- Kartu Ringkasan Profil --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-neutral-100">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#D4AF37]/40 bg-[#171717] text-xl font-extrabold text-[#D4AF37] shadow-xs">
                        {{ $initial }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#171717] px-3 py-1 text-[11px] font-bold tracking-wider text-[#D4AF37]">
                                DOWNSTREET BARBERSHOP
                            </span>
                            <span class="inline-flex items-center rounded-full border border-[#D4AF37]/40 bg-[#D4AF37]/15 px-2.5 py-0.5 text-[11px] font-bold text-[#8A6D0B]">
                                {{ $roleName }}
                            </span>
                        </div>
                        <h1 class="mt-2 text-lg sm:text-xl font-extrabold text-[#171717] truncate">
                            {{ $user->name }}
                        </h1>
                        <p class="text-xs text-neutral-500">
                            Ende, NTT • Operasional 09.00–21.00 WITA
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-3.5">
                    <span class="block text-[11px] font-semibold text-neutral-500">Username</span>
                    <span class="mt-1 block text-sm font-bold text-[#171717] truncate">{{ $user->username ?? '-' }}</span>
                </div>
                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-3.5">
                    <span class="block text-[11px] font-semibold text-neutral-500">Email</span>
                    <span class="mt-1 block text-sm font-bold text-[#171717] truncate">{{ $user->email }}</span>
                </div>
                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-3.5">
                    <span class="block text-[11px] font-semibold text-neutral-500">Status Akun</span>
                    <span class="mt-1 inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        {{ isset($user->is_active) ? ($user->is_active ? 'Aktif' : 'Nonaktif') : 'Aktif' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Grid Form Edit Profil & Ganti Password --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Form Informasi Akun --}}
            <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
                <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-neutral-100">
                    <i data-lucide="user-cog" class="h-4 w-4 text-[#B8901E]"></i>
                    <h2 class="text-sm sm:text-base font-bold text-[#171717]">Informasi Profil</h2>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-semibold text-neutral-700 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('name')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="block font-semibold text-neutral-700 mb-1.5">
                            Username
                        </label>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username', $user->username) }}"
                            required
                            class="w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('username')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block font-semibold text-neutral-700 mb-1.5">
                            Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('email')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#D4AF37] px-5 py-2.5 text-xs sm:text-sm font-extrabold text-[#111111] shadow-xs hover:bg-[#C09B27] transition cursor-pointer"
                        >
                            <i data-lucide="save" class="h-4 w-4"></i>
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>

            {{-- Form Ganti Password --}}
            <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
                <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-neutral-100">
                    <i data-lucide="key-round" class="h-4 w-4 text-[#B8901E]"></i>
                    <h2 class="text-sm sm:text-base font-bold text-[#171717]">Ganti Password</h2>
                </div>

                <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block font-semibold text-neutral-700 mb-1.5">
                            Password Saat Ini
                        </label>
                        <input
                            id="current_password"
                            type="password"
                            name="current_password"
                            required
                            placeholder="••••••••••"
                            class="w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('current_password')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block font-semibold text-neutral-700 mb-1.5">
                            Password Baru
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="Minimal 6 karakter"
                            class="w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('password')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block font-semibold text-neutral-700 mb-1.5">
                            Konfirmasi Password Baru
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            placeholder="Ulangi password baru"
                            class="w-full rounded-xl border border-neutral-300 bg-white px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#171717] px-5 py-2.5 text-xs sm:text-sm font-bold text-[#D4AF37] border border-[#D4AF37]/40 hover:bg-[#222222] transition cursor-pointer"
                        >
                            <i data-lucide="lock" class="h-4 w-4"></i>
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>