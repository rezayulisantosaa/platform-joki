<x-layouts.admin title="Daftar Review">
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Daftar Review</h1>

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left w-12">#</th>
                            <th class="px-4 py-2 text-left">User</th>
                            <th class="px-4 py-2 text-left">Layanan</th>
                            <th class="px-4 py-2 text-left">Rating</th>
                            <th class="px-4 py-2 text-left">Komentar</th>
                            <th class="px-4 py-2 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $index => $review)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $reviews->firstItem() + $index }}</td>
                                <td class="px-4 py-2 font-medium text-gray-800">{{ $review->user->name ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $review->layanan->nama ?? '-' }}</td>
                                <td class="px-4 py-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $review->rating)
                                            <span class="text-yellow-400">&#9733;</span>
                                        @else
                                            <span class="text-gray-300">&#9733;</span>
                                        @endif
                                    @endfor
                                </td>
                                <td class="px-4 py-2">{{ $review->komentar ?? '-' }}</td>
                                <td class="px-4 py-2 text-center">
                                    <form action="{{ route('reviews.destroy', $review->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus review ini?')"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-500 italic">
                                    Belum ada review
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $reviews->links() }}
        </div>
    </div>
</x-layouts.admin>
