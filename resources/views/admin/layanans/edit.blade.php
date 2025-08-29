<x-layouts.admin title="Edit Layanan">

    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Layanan</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('layanans.update', $layanan->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium">Nama Layanan</label>
                <input type="text" name="nama" value="{{ old('nama', $layanan->nama) }}"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium">Harga</label>
                <input type="number" name="harga" value="{{ old('harga', $layanan->harga) }}"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium">Gambar</label>
                <input type="file" name="gambar"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                @if ($layanan->gambar)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $layanan->gambar) }}" class="h-16 w-16 object-cover rounded-lg">
                    </div>
                @endif
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('layanans.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Batal</a>
                <button type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Update</button>
            </div>
        </form>
    </div>

</x-layouts.admin>
