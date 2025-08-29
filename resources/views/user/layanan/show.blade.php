<x-layouts.app>
    <div class="max-w-4xl mx-auto py-20 px-6">
        <div class="bg-white rounded-xl shadow p-6">
            <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama }}"
                class="w-full h-64 object-cover rounded-xl">
            <h2 class="text-3xl font-bold mt-4">{{ $layanan->nama }}</h2>
            <p class="mt-2 text-gray-600">{{ $layanan->deskripsi }}</p>
            <p class="mt-2 font-bold text-indigo-600 text-xl">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</p>

            <div class="flex items-center mt-4">
                @for ($i = 1; $i <= 5; $i++)
                    <i
                        class="{{ $i <= round($ratingAvg) ? 'fas' : 'far' }} fa-star {{ $i <= round($ratingAvg) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                @endfor
                <span class="ml-2 text-gray-600">({{ $ratingCount }} ulasan)</span>
            </div>

            <a href="#"
                class="inline-block mt-6 px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-500">
                Order Sekarang
            </a>

            <h3 class="text-2xl font-bold mt-10 mb-4">Ulasan</h3>
            <div class="space-y-4">
                @foreach ($layanan->reviews as $review)
                    <div class="border p-4 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <span class="font-semibold">{{ $review->user->name }}</span>
                            <div class="flex">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star text-yellow-400"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="mt-2 text-gray-600">{{ $review->comment }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>
