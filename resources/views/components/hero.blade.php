<section
    class="relative bg-gradient-to-r from-indigo-600 via-purple-700 to-pink-600 text-white min-h-screen flex items-center overflow-hidden">

    <!-- Shapes -->
    <x-shape class="shape absolute rounded-full opacity-20" color="pink-400" size="96" position="top-10 left-10" />
    <x-shape class="shape absolute rounded-full opacity-25" color="yellow-400" size="72"
        position="bottom-20 right-20" />
    <x-shape class="shape absolute rounded-full opacity-20" color="indigo-300" size="64"
        position="top-40 right-40" />

    <div
        class="max-w-7xl mx-auto px-6 md:px-12 pt-24 md:pt-0 grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10 items-center relative z-10">
        <!-- Text -->
        <div>
            <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold leading-tight tracking-wide">
                Platform Joki Skripsi 🚀
            </h1>
            <p class="mt-4 text-lg sm:text-xl md:text-xl text-gray-200 leading-relaxed">
                Butuh bantuan pengerjaan skripsi atau project kuliah? Kami siap bantu dari awal hingga selesai —
                mulai dari <span class="font-semibold">Web Development, Mobile Development, IoT</span>, sampai
                <span class="font-semibold">Penulisan Bab 1–5</span>.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row gap-4">
                <a href="#services" class="w-full sm:w-auto px-6 py-2  bg-white text-indigo-600 rounded-lg shadow-lg">
                    Lihat Layanan
                </a>
                <a href="#contact" class="w-full sm:w-auto px-6 py-2 border border-white rounded-lg">
                    Konsultasi Gratis
                </a>
            </div>

        </div>

        <!-- Image -->
        <div class="flex justify-center md:justify-end mt-10 md:mt-0">
            <img src="{{ asset('images/laptop.png') }}" alt="Ilustrasi Skripsi"
                class="rounded-xl shadow-2xl max-w-full md:max-w-md lg:max-w-lg h-auto relative z-10">
        </div>
    </div>

</section>
