<x-layouts.app>
    {{-- Hero --}}
    <x-hero />

    {{-- Layanan --}}
    <section id="services" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-gray-800">Layanan Kami</h2>

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach ($layanans as $layanan)
                    <div
                        class="p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">

                        {{-- Gambar --}}
                        @if ($layanan->gambar)
                            <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama }}"
                                class="w-full h-48 object-cover rounded-t-xl">
                        @else
                            <div
                                class="w-full h-48 bg-gray-200 rounded-t-xl flex items-center justify-center text-gray-400">
                                Tidak ada gambar
                            </div>
                        @endif

                        {{-- Nama --}}
                        <h3 class="font-semibold text-xl text-indigo-600 mt-4">{{ $layanan->nama }}</h3>

                        {{-- Deskripsi --}}
                        <p class="mt-2 text-gray-600">{{ $layanan->deskripsi }}</p>

                        {{-- Harga --}}
                        <p class="mt-2 font-bold">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</p>

                        {{-- Rating --}}
                        @php
                            $ratingAvg = $layanan->reviews_avg_rating ?? 0;
                            $ratingCount = $layanan->reviews_count;
                        @endphp
                        <div class="flex items-center justify-center mt-2 space-x-2">
                            <div class="flex">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="{{ $i <= round($ratingAvg) ? 'fas' : 'far' }} fa-star {{ $i <= round($ratingAvg) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                            <span class="text-gray-600 text-sm">({{ $ratingCount }} ulasan)</span>
                        </div>

                        {{-- Tombol Order --}}
                        <div class="mt-4">
                            @guest
                                <a href="{{ route('login') }}"
                                    class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-500 transition">
                                    Order Sekarang
                                </a>
                            @else
                                <a href="#"
                                    class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-500 transition">
                                    Order Sekarang
                                </a>
                            @endguest
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <x-features />

    {{-- CTA --}}
    <x-cta />
</x-layouts.app>
