<x-layouts.app>
    <div class="max-w-7xl mx-auto py-20 px-6">
        <h2 class="text-3xl font-bold mb-10">Semua Layanan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            @foreach ($layanans as $layanan)
                <a href="{{ route('layanan.show', $layanan->id) }}">
                    <div
                        class="p-6 bg-white rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-1">
                        <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama }}"
                            class="w-full h-48 object-cover rounded-t-xl">
                        <h3 class="font-semibold text-xl text-indigo-600 mt-4">{{ $layanan->nama }}</h3>
                        <p class="mt-2 font-bold">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</p>
                        <div class="flex mt-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <i
                                    class="{{ $i <= round($layanan->reviews_avg_rating ?? 0) ? 'fas' : 'far' }} fa-star text-yellow-400"></i>
                            @endfor
                            <span class="ml-2 text-gray-600 text-sm">({{ $layanan->reviews_count }})</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.app>
