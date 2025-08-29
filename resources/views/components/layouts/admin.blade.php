<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Admin Panel') }}</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

</head>

<body class="flex bg-gray-100 min-h-screen">

    {{-- Sidebar --}}
    <x-admin.sidebar />
    {{-- Overlay mobile --}}

    <div id="overlay" class="fixed inset-0 bg-black/50 hidden md:hidden z-40"></div>

    {{-- Main wrapper --}}
    <div class="flex-1 flex flex-col md:ml-64 transition-all duration-300">

        {{-- Navbar --}}
        <x-admin.navbar :title="$title ?? 'Dashboard Admin'" />

        {{-- Page content --}}
        <main class="p-6 flex-1">
            {{ $slot }}
        </main>

    </div>

    {{-- Toggle script sidebar --}}
    <script>
        const toggleBtn = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        if (toggleBtn && sidebar && overlay) {
            // Toggle sidebar saat klik hamburger
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });

            // Tutup sidebar saat klik overlay (area di luar sidebar)
            overlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        }
    </script>

</body>

</html>
