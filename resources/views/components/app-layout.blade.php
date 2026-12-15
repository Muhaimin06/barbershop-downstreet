@props(['title' => 'Dashboard', 'breadcrumbs' => []])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — Downstreet Barbershop</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        html,
        body {
            min-height: 100%;
            background: #111111;
        }

        body {
            overflow-x: hidden;
            color: #ffffff;
        }

        @media (min-width: 1024px) {
            .dashboard-content {
                margin-left: 256px;
                transition: margin-left 300ms ease;
                min-width: 0;
            }

            body.sidebar-collapsed .dashboard-content {
                margin-left: 80px;
            }
        }

        @media print {
            .no-print,
            aside,
            header,
            nav,
            #ds-cursor-dot,
            #ds-cursor-ring {
                display: none !important;
            }

            html,
            body,
            .dashboard-content,
            main {
                background: white !important;
                color: black !important;
                margin-left: 0 !important;
                padding: 0 !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body
    x-data="{ collapsed: false, mobileOpen: false }"
    :class="collapsed ? 'sidebar-collapsed' : ''"
    class="ds-app-theme overflow-x-hidden bg-[#111111] text-white antialiased"
>
    <div class="min-h-screen w-full bg-[#111111]">

        {{-- SIDEBAR --}}
        <x-sidebar />

        {{-- KONTEN UTAMA --}}
        <div class="dashboard-content min-h-screen bg-[#111111]">

            {{-- NAVBAR --}}
            <x-navbar
                :title="$title"
                :breadcrumbs="$breadcrumbs"
            />

            {{-- HALAMAN --}}
            <main class="min-h-[calc(100vh-64px)] w-full bg-[#111111] p-4 sm:p-6">

                <div class="mx-auto w-full max-w-[1600px]">
                    <x-alert />

                    {{ $slot }}
                </div>

            </main>
        </div>
    </div>

    {{-- SCRIPT TAMBAHAN --}}
    @stack('scripts')

    {{-- CUSTOM CURSOR --}}
    <div id="ds-cursor-dot"></div>
    <div id="ds-cursor-ring"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dot = document.getElementById('ds-cursor-dot');
            const ring = document.getElementById('ds-cursor-ring');

            if (!dot || !ring) return;

            if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
                return;
            }

            let mouseX = 0;
            let mouseY = 0;
            let ringX = 0;
            let ringY = 0;
            let visible = false;

            document.body.classList.add('ds-cursor-active');

            function animateCursor() {
                ringX += (mouseX - ringX) * 0.18;
                ringY += (mouseY - ringY) * 0.18;

                dot.style.left = mouseX + 'px';
                dot.style.top = mouseY + 'px';

                ring.style.left = ringX + 'px';
                ring.style.top = ringY + 'px';

                requestAnimationFrame(animateCursor);
            }

            document.addEventListener('mousemove', function (event) {
                mouseX = event.clientX;
                mouseY = event.clientY;

                if (!visible) {
                    visible = true;
                    ringX = mouseX;
                    ringY = mouseY;

                    dot.style.opacity = '1';
                    ring.style.opacity = '1';
                }
            });

            document.addEventListener('mouseleave', function () {
                dot.style.opacity = '0';
                ring.style.opacity = '0';
            });

            document.addEventListener('mouseenter', function () {
                if (visible) {
                    dot.style.opacity = '1';
                    ring.style.opacity = '1';
                }
            });

            document.addEventListener('mouseover', function (event) {
                if (event.target.closest('a, button, [role="button"], input, select, textarea')) {
                    ring.classList.add('ds-hover');
                }
            });

            document.addEventListener('mouseout', function (event) {
                if (event.target.closest('a, button, [role="button"], input, select, textarea')) {
                    ring.classList.remove('ds-hover');
                }
            });

            document.addEventListener('mousedown', function () {
                ring.classList.add('ds-click');
            });

            document.addEventListener('mouseup', function () {
                ring.classList.remove('ds-click');
            });

            animateCursor();
        });
    </script>

</body>
</html>
