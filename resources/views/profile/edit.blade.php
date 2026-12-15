
@php
    $roleName = strtoupper($user->role?->name ?? 'USER');
    $initial = strtoupper(mb_substr($user->name ?? 'U', 0, 1));
    $hasPhoto = !empty($user->profile_photo_path);
    $photoUrl = $hasPhoto
        ? asset('storage/' . $user->profile_photo_path)
        : null;
@endphp

<x-app-layout title="Profil" subtitle="Kelola informasi dan keamanan akun Anda">

    <div class="mx-auto max-w-6xl space-y-7">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-white">Profil Saya</h1>
            <p class="mt-1 text-sm text-neutral-400">
                Kelola informasi pribadi dan keamanan akun Anda.
            </p>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-500/30 bg-green-500/10 px-4 py-3 text-sm text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                <p class="mb-1 font-semibold">Ada data yang perlu diperiksa:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- KARTU PROFIL --}}
        <section class="rounded-2xl border border-[#D4AF37]/20 bg-[#171717]/80 p-6 shadow-xl">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                {{-- FOTO PROFIL --}}
                <div class="relative h-28 w-28 shrink-0">
                    @if ($hasPhoto)
                        <img
                            src="{{ $photoUrl }}"
                            alt="Foto profil {{ $user->name }}"
                            class="h-28 w-28 rounded-2xl border-2 border-[#D4AF37] object-cover shadow-lg"
                        >
                    @else
                        <div class="flex h-28 w-28 items-center justify-center rounded-2xl border-2 border-[#D4AF37]/50 bg-[#222222] text-4xl font-extrabold text-[#D4AF37]">
                            {{ $initial }}
                        </div>
                    @endif
                </div>

                {{-- IDENTITAS --}}
                <div class="min-w-0 flex-1">
                    <span class="inline-flex rounded-full border border-[#D4AF37]/30 bg-[#D4AF37]/10 px-3 py-1 text-xs font-bold text-[#D4AF37]">
                        {{ $roleName }}
                    </span>

                    <h2 class="mt-2 text-xl font-bold text-white">
                        {{ $user->name }}
                    </h2>

                    <p class="mt-1 text-sm text-neutral-400">
                        {{ $user->email }}
                    </p>

                    @if ($user->barber)
                        <p class="mt-1 text-xs text-neutral-500">
                            {{ $user->barber->name }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- KELOLA FOTO --}}
            <div class="mt-6 border-t border-white/10 pt-5">

                <h3 class="mb-2 text-sm font-bold text-white">
                    <i class="fa-solid fa-camera mr-2 text-[#D4AF37]"></i>
                    Kelola Foto Profil
                </h3>

                <p class="mb-4 text-xs text-neutral-400">
                    Unggah foto pribadi untuk akun Anda. Foto hanya digunakan pada akun yang sedang login.
                </p>

                {{-- UPLOAD / GANTI FOTO --}}
                <form
                    method="POST"
                    action="{{ route('profile.photo.update') }}"
                    enctype="multipart/form-data"
                    class="space-y-4"
                >
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="profile_photo" class="mb-2 block text-xs font-semibold text-neutral-300">
                            {{ $hasPhoto ? 'Pilih foto pengganti' : 'Pilih foto profil' }}
                        </label>

                        <input
                            type="file"
                            name="profile_photo"
                            id="profile_photo"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                            class="block w-full rounded-xl border border-white/10 bg-[#101010] px-3 py-3 text-sm text-neutral-300 file:mr-4 file:rounded-lg file:border-0 file:bg-[#D4AF37]/15 file:px-4 file:py-2 file:font-semibold file:text-[#D4AF37] hover:file:bg-[#D4AF37]/25"
                        >

                        <p class="mt-2 text-xs text-neutral-500">
                            Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <button type="submit" class="ds-gold-action text-xs">
                            <i class="fa-solid fa-camera"></i>
                            {{ $hasPhoto ? 'Ganti Foto Profil' : 'Upload Foto Profil' }}
                        </button>

                    </div>
                </form>

                {{-- HAPUS FOTO --}}
                @if ($hasPhoto)
                    <form
                        method="POST"
                        action="{{ route('profile.photo.delete') }}"
                        class="mt-3"
                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus foto profil ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-2.5 text-xs font-semibold text-red-400 transition hover:border-red-500 hover:bg-red-500/20 active:scale-95"
                        >
                            <i class="fa-solid fa-trash-can"></i>
                            Hapus Foto Profil
                        </button>
                    </form>
                @endif

            </div>

            {{-- INFORMASI AKUN --}}
            <div class="mt-6 grid grid-cols-1 gap-4 border-t border-white/10 pt-5 sm:grid-cols-3">

                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-xs text-neutral-500">Username</p>
                    <p class="mt-2 break-all font-semibold text-white">
                        {{ $user->username }}
                    </p>
                </div>

                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-xs text-neutral-500">Email</p>
                    <p class="mt-2 break-all font-semibold text-white">
                        {{ $user->email }}
                    </p>
                </div>

                <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-xs text-neutral-500">Status Akun</p>
                    <p class="mt-2 font-semibold text-green-400">
                        <i class="fa-solid fa-circle-check mr-1"></i>
                        Aktif
                    </p>
                </div>

            </div>
        </section>

        {{-- GRID FORM --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            {{-- EDIT INFORMASI --}}
            <section class="rounded-2xl border border-[#D4AF37]/20 bg-[#171717]/80 p-6 shadow-xl">

                <div class="mb-6">
                    <h2 class="text-lg font-bold text-white">
                        <i class="fa-solid fa-user-pen mr-2 text-[#D4AF37]"></i>
                        Edit Informasi Profil
                    </h2>

                    <p class="mt-1 text-xs text-neutral-500">
                        Perbarui informasi akun Anda.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-neutral-300">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="w-full rounded-xl border border-white/10 bg-[#101010] px-4 py-3 text-sm text-white outline-none transition focus:border-[#D4AF37]"
                        >

                        @error('name')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="mb-2 block text-sm font-semibold text-neutral-300">
                            Username
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username', $user->username) }}"
                            required
                            class="w-full rounded-xl border border-white/10 bg-[#101010] px-4 py-3 text-sm text-white outline-none transition focus:border-[#D4AF37]"
                        >

                        @error('username')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-neutral-300">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="w-full rounded-xl border border-white/10 bg-[#101010] px-4 py-3 text-sm text-white outline-none transition focus:border-[#D4AF37]"
                        >

                        @error('email')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="ds-gold-action w-full text-sm">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan
                    </button>
                </form>
            </section>

            {{-- KEAMANAN AKUN --}}
            <section class="rounded-2xl border border-[#D4AF37]/20 bg-[#171717]/80 p-6 shadow-xl">

                <div class="mb-6">
                    <h2 class="text-lg font-bold text-white">
                        <i class="fa-solid fa-lock mr-2 text-[#D4AF37]"></i>
                        Keamanan Akun
                    </h2>

                    <p class="mt-1 text-xs text-neutral-500">
                        Ganti password untuk menjaga keamanan akun.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="mb-2 block text-sm font-semibold text-neutral-300">
                            Password Saat Ini
                        </label>

                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-xl border border-white/10 bg-[#101010] px-4 py-3 text-sm text-white outline-none transition focus:border-[#D4AF37]"
                        >

                        @error('current_password')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-neutral-300">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-white/10 bg-[#101010] px-4 py-3 text-sm text-white outline-none transition focus:border-[#D4AF37]"
                        >

                        @error('password')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-neutral-300">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-white/10 bg-[#101010] px-4 py-3 text-sm text-white outline-none transition focus:border-[#D4AF37]"
                        >
                    </div>

                    <button type="submit" class="ds-gold-action w-full text-sm">
                        <i class="fa-solid fa-shield-halved"></i>
                        Perbarui Password
                    </button>
                </form>
            </section>

        </div>
    </div>

</x-app-layout>
