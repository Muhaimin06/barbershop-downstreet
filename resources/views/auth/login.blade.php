@php
    $logoPath = public_path('images/logo.png');
    $hasLogo = file_exists($logoPath) && is_readable($logoPath);
    $logoVersion = $hasLogo ? filemtime($logoPath) : time();
    $loginLogoUrl = asset('images/logo.png') . '?v=' . $logoVersion;
    $faviconUrl = $hasLogo
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : $loginLogoUrl;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Downstreet Barbershop</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $loginLogoUrl }}">
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $loginLogoUrl }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#111111] text-white antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl border border-neutral-800 bg-[#171717] p-6 sm:p-8 shadow-2xl">
        {{-- Brand Logo & Judul --}}
        <div class="flex items-center gap-3.5 mb-6">
            <img
                src="{{ $loginLogoUrl }}"
                alt="Downstreet Barbershop"
                class="h-12 w-12 shrink-0 rounded-xl border border-[#D4AF37]/40 bg-[#111111] p-1.5 object-contain shadow-md shadow-[#D4AF37]/15"
            >
            <div class="min-w-0">
                <h1 class="text-base sm:text-lg font-extrabold tracking-wider text-[#D4AF37] truncate">
                    DOWNSTREET BARBERSHOP
                </h1>
                <p class="text-xs text-neutral-400">
                    Sistem Pencatatan Transaksi & Manajemen
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-xs text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4 text-xs">
            @csrf

            <div>
                <label for="login" class="block font-semibold text-neutral-200 mb-1.5">
                    Email atau Username
                </label>
                <input
                    id="login"
                    type="text"
                    name="login"
                    value="{{ old('login') }}"
                    required
                    autofocus
                    placeholder="owner@downstreet.local"
                    class="w-full rounded-xl border border-neutral-700 bg-[#F5F5F5] px-3.5 py-2.5 text-sm text-[#111111] placeholder-neutral-400 focus:border-[#D4AF37] focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block font-semibold text-neutral-200 mb-1.5">
                    Password
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••••"
                    class="w-full rounded-xl border border-neutral-700 bg-[#F5F5F5] px-3.5 py-2.5 text-sm text-[#111111] placeholder-neutral-400 focus:border-[#D4AF37] focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="mt-2 w-full rounded-xl bg-[#D4AF37] px-4 py-3 text-sm font-extrabold text-[#111111] shadow-lg shadow-[#D4AF37]/20 hover:bg-[#C09B27] transition cursor-pointer"
            >
                Masuk ke Sistem
            </button>
        </form>
    </div>
</body>
</html>