<x-layouts.admin title="Edit Order">
    <div class="p-6 max-w-lg mx-auto">
        <h1 class="text-2xl font-bold mb-4">Edit Order</h1>

        <form action="{{ route('orders.update', $order->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">User</label>
                <input type="text" value="{{ $order->user->name ?? '-' }}" disabled
                    class="w-full border-gray-300 rounded px-3 py-2 bg-gray-100">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Layanan</label>
                <input type="text" value="{{ $order->layanan->nama ?? '-' }}" disabled
                    class="w-full border-gray-300 rounded px-3 py-2 bg-gray-100">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Total Harga</label>
                <input type="text" value="Rp {{ number_format($order->total_harga, 0, ',', '.') }}" disabled
                    class="w-full border-gray-300 rounded px-3 py-2 bg-gray-100">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border-gray-300 rounded px-3 py-2">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="progress" {{ $order->status == 'progress' ? 'selected' : '' }}>Progress</option>
                    <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Done</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('orders.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
