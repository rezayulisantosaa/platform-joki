<header class="bg-white shadow flex items-center justify-between px-6 py-4">
    {{-- Left: Hamburger + Page Title --}}
    <div class="flex items-center space-x-4">
        {{-- Hamburger mobile --}}
        <button id="sidebar-toggle" class="md:hidden text-gray-700 focus:outline-none">
            <i class="fas fa-bars text-2xl"></i>
        </button>

        {{-- Page title --}}
        <h1 class="text-xl font-bold text-gray-700">{{ $title ?? 'Dashboard Admin' }}</h1>
    </div>

    {{-- Right: Profile / Logout --}}
    <div class="flex items-center space-x-4">
        <span class="hidden sm:inline-block text-gray-600 font-medium">
            {{ auth()->user()->name ?? 'Admin' }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex items-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow transition">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </button>
        </form>
    </div>
</header>
