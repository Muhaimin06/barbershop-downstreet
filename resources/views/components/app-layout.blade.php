@props(['title' => 'Dashboard', 'breadcrumbs' => []])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Downstreet Barbershop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    x-data="{ collapsed: false, mobileOpen: false }"
    class="bg-[#F5F5F5] text-[#222222] antialiased overflow-x-hidden"
>
    <div class="min-h-screen w-full bg-[#F5F5F5]">
        <x-sidebar />

        <div
            :class="collapsed ? 'lg:pl-20' : 'lg:pl-64'"
            class="min-h-screen w-full flex flex-col transition-all duration-200 ease-in-out"
        >
            <x-navbar :title="$title" :breadcrumbs="$breadcrumbs" />

            <main class="flex-1 w-full max-w-[1600px] mx-auto p-4 sm:p-6">
                <x-alert />
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>