<footer class="relative py-12 bg-indigo-700 text-white overflow-hidden">
    <!-- Shapes floating footer -->
    <x-shape class="shape absolute rounded-full opacity-20" color="pink-400" size="64" position="top-10 left-10" />
    <x-shape class="shape absolute rounded-full opacity-25" color="yellow-400" size="48"
        position="bottom-10 right-10" />

    <div
        class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6 relative z-10 text-center md:text-left">
        <!-- Brand dengan icon coding -->
        <h1 class="text-xl font-bold flex items-center justify-center md:justify-start space-x-2">
            <i class="fas fa-code text-indigo-400"></i>
            <span>JokiinAja</span>
        </h1>

        <!-- Social Links dengan ikon -->
        <div class="flex justify-center md:justify-start space-x-6 text-lg">
            <a href="#" class="hover:text-gray-200 transition">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="hover:text-gray-200 transition">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="hover:text-gray-200 transition">
                <i class="fab fa-instagram"></i>
            </a>
        </div>

        <!-- Copyright -->
        <p class="text-gray-200 text-sm text-center md:text-left">&copy; {{ date('Y') }} JokiSkripsi. All rights
            reserved.</p>
    </div>
</footer>
