<x-layouts.admin title="Layanan">

    <div class="p-6">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Layanan</h1>
            <a href="{{ route('layanans.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
                + Tambah Layanan
            </a>
        </div>

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse">
                    <thead class="bg-gray-100 text-gray-700 text-sm">
                        <tr>
                            <th class="px-4 py-2 text-left w-12">#</th>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-left">Harga</th>
                            <th class="px-4 py-2 text-left">Gambar</th>
                            <th class="px-4 py-2 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($layanans as $index => $layanan)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $layanans->firstItem() + $index }}</td>
                                <td class="px-4 py-2 font-medium text-gray-800">{{ $layanan->nama }}</td>
                                <td class="px-4 py-2 text-gray-700">
                                    Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-2">
                                    @if ($layanan->gambar)
                                        <img src="{{ asset('storage/' . $layanan->gambar) }}"
                                            class="h-8 w-8 object-cover rounded-lg border mx-auto">
                                    @else
                                        <span class="text-gray-500 italic">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-center space-x-2">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('layanans.edit', $layanan->id) }}"
                                        class="inline-block px-3 py-1 bg-indigo-600 text-white rounded shadow hover:bg-yellow-600 transition">
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('layanans.destroy', $layanan->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-500 italic">
                                    Belum ada layanan yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $layanans->links() }}
        </div>
    </div>

</x-layouts.admin>
