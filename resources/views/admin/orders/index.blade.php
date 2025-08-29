<x-layouts.admin title="Daftar Orders">
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Daftar Orders</h1>

        <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">User</th>
                    <th class="p-3 text-left">Layanan</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $order->user->name ?? '-' }}</td>
                        <td class="p-3">{{ $order->layanan->nama ?? '-' }}</td>
                        <td class="p-3">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        <td class="p-3">
                            <span
                                class="px-2 py-1 rounded text-white text-xs
                                @if ($order->status == 'pending') bg-yellow-500
                                @elseif ($order->status == 'paid') bg-indigo-500
                                @elseif ($order->status == 'progress') bg-blue-500
                                @elseif ($order->status == 'done') bg-green-500
                                @elseif ($order->status == 'cancelled') bg-red-500 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="p-3">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="p-3 flex space-x-2">
                            <a href="{{ route('orders.edit', $order->id) }}"
                                class="bg-blue-500 text-white px-3 py-1 rounded text-sm">Edit</a>
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus order ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 text-white px-3 py-1 rounded text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.admin>
