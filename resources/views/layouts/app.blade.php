@props(['title' => 'Dashboard', 'breadcrumbs' => []])

@php
    $logoPath = public_path('images/logo.png');
    $hasLogo = file_exists($logoPath) && is_readable($logoPath);
    $logoVersion = $hasLogo ? filemtime($logoPath) : time();
    $logoUrl = asset('images/logo.png') . '?v=' . $logoVersion;
    $faviconUrl = $hasLogo
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : $logoUrl;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Downstreet Barbershop</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $logoUrl }}">
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
        @media print {
            .no-print,
            aside,
            header,
            nav {
                display: none !important;
            }
            body {
                background: #ffffff !important;
            }
            main {
                padding: 0 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body
    x-data="{ collapsed: false, mobileOpen: false, brandLogo: @js($logoUrl) }"
    class="bg-[#F5F5F5] text-[#222222] antialiased overflow-x-hidden"
>
    <div class="min-h-screen flex">
        <x-sidebar :logo-url="$logoUrl" />

        <div
            :class="collapsed ? 'lg:pl-20' : 'lg:pl-64'"
            class="flex-1 min-w-0 flex flex-col transition-all duration-200 ease-in-out"
        >
            <x-navbar :title="$title" :breadcrumbs="$breadcrumbs" :logo-url="$logoUrl" />

            <main class="flex-1 p-4 sm:p-6">
                <x-alert />
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>