<nav class="fixed w-full bg-transparent backdrop-blur-md z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
        <!-- Logo / Brand -->
        <h1 class="text-2xl font-bold text-white flex items-center space-x-2">
            <i class="fas fa-code text-indigo-400"></i>
            <span>JokiinAja</span>
        </h1>

        <!-- Menu Desktop -->
        <ul class="hidden md:flex space-x-8 font-medium">
            <li><a href="/" class="text-white hover:text-yellow-300 transition">Home</a></li>
            @auth
                <li><a href="{{ route('layanan.index') }}" class="text-white hover:text-yellow-300 transition">Layanan</a>
                </li>
            @else
                <li><a href="#services" class="text-white hover:text-yellow-300 transition">Layanan</a></li>
            @endauth

            <li><a href="#contact" class="text-white hover:text-yellow-300 transition">Kontak</a></li>
        </ul>

        <!-- Auth Desktop -->
        <div class="hidden md:flex items-center space-x-4">
            @if (Route::has('login'))
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-red-500 text-white rounded-lg shadow hover:bg-red-400 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 border border-white text-white rounded-lg hover:bg-white hover:text-yellow-300 transition">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 border border-white text-white rounded-lg hover:bg-white hover:text-yellow-300 transition">
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        <!-- Hamburger Mobile -->
        <button id="menu-btn" class="md:hidden flex flex-col justify-between w-6 h-6 focus:outline-none">
            <span
                class="block w-full h-0.5 bg-white transition-transform duration-300 ease-in-out origin-top-left"></span>
            <span class="block w-full h-0.5 bg-white transition-opacity duration-300 ease-in-out"></span>
            <span
                class="block w-full h-0.5 bg-white transition-transform duration-300 ease-in-out origin-bottom-left"></span>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden px-6 pb-4">
        <ul class="flex flex-col space-y-4 font-medium">
            <li><a href="#home" class="text-white  hover:text-yellow-300 transition">Home</a></li>
            @auth
                <li><a href="{{ route('layanan.index') }}" class="text-white hover:text-yellow-300 transition">Layanan</a>
                </li>
            @else
                <li><a href="#services" class="text-white hover:text-yellow-300 transition">Layanan</a></li>
            @endauth

            <li><a href="#contact" class="text-white hover:text-yellow-300 transition">Kontak</a></li>

            <!-- Auth Mobile -->
            @if (Route::has('login'))
                @auth
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-400 transition">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <ul class="flex flex-col gap-4 font-medium items-start">
                        <li class="mb-4">
                            <a href="{{ route('login') }}"
                                class="px-5 py-2 border border-white text-white rounded-lg hover:bg-white hover:text-yellow-300 transition">
                                Log in
                            </a>
                        </li>
                        @if (Route::has('register'))
                            <li class="">
                                <a href="{{ route('register') }}"
                                    class="px-3 py-2 border   border-white text-white rounded-lg hover:bg-white hover:text-yellow-300 transition">
                                    Register
                                </a>
                            </li>
                    </ul>
                @endif
            @endauth
            @endif
        </ul>
    </div>
</nav>

<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    const lines = btn.querySelectorAll('span');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');

        if (btn.classList.contains('open')) {
            // kembali ke hamburger
            lines[0].style.transform = 'rotate(0deg) translate(0,0)';
            lines[1].style.opacity = '1';
            lines[2].style.transform = 'rotate(0deg) translate(0,0)';
            btn.classList.remove('open');
        } else {
            // transform ke X
            lines[0].style.transform = 'rotate(45deg) translateY(4.5px)';
            lines[1].style.opacity = '0';
            lines[2].style.transform = 'rotate(-45deg) translateY(-4.5px)';
            btn.classList.add('open');
        }
    });

    // Tutup menu pas klik link
    menu.querySelectorAll('a, button').forEach(link => {
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            btn.classList.remove('open');
            lines[0].style.transform = 'rotate(0deg) translate(0,0)';
            lines[1].style.opacity = '1';
            lines[2].style.transform = 'rotate(0deg) translate(0,0)';
        });
    });
</script>
