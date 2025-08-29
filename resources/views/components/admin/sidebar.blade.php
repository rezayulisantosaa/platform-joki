<aside id="sidebar"
    class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-indigo-700 to-purple-700 text-white transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out shadow-lg z-50">

    {{-- Logo --}}
    <div class="flex items-center justify-center p-6 font-bold text-2xl border-b border-white/20 space-x-2">
        <i class="fas fa-layer-group text-yellow-400"></i>
        <span>AdminPanel</span>
    </div>

    {{-- Menu --}}
    <nav class="mt-6">
        <ul class="space-y-2">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-6 py-3 rounded transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.users') }}"
                    class="flex items-center px-6 py-3 rounded transition {{ request()->routeIs('admin.users') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-users mr-3"></i> Users
                </a>
            </li>

            <li>
                <a href="{{ route('layanans.index') }}"
                    class="flex items-center px-6 py-3 rounded transition {{ request()->routeIs('layanans.*') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-cogs mr-3"></i> Layanan
                </a>
            </li>


            <li>
                <a href="{{ route('orders.index') }}"
                    class="flex items-center px-6 py-3 rounded transition {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-box mr-3"></i> Orders
                </a>
            </li>

            <li>
                <a href="{{ route('reviews.index') }}"
                    class="flex items-center px-6 py-3 rounded transition {{ request()->routeIs('admin.reviews.*') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
                    <i class="fas fa-comments mr-3"></i> Reviews
                </a>
            </li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center px-6 py-3 hover:bg-indigo-600 rounded transition">
                        <i class="fas fa-sign-out-alt mr-3"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</aside>
