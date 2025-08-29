<x-layouts.admin title="Dashboard Admin">

    {{-- Dashboard Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="p-6 bg-white rounded-lg shadow flex items-center justify-between">
            <div>
                <h2 class="text-sm font-medium text-gray-500">Total Users</h2>
                <p class="text-2xl font-bold text-gray-800">{{ $totalUsers ?? 0 }}</p>
            </div>
            <i class="fas fa-users text-4xl text-indigo-500"></i>
        </div>

        <div class="p-6 bg-white rounded-lg shadow flex items-center justify-between">
            <div>
                <h2 class="text-sm font-medium text-gray-500">Total Orders</h2>
                <p class="text-2xl font-bold text-gray-800">{{ $totalOrders ?? 0 }}</p>
            </div>
            <i class="fas fa-box text-4xl text-green-500"></i>
        </div>

        <div class="p-6 bg-white rounded-lg shadow flex items-center justify-between">
            <div>
                <h2 class="text-sm font-medium text-gray-500">Pendapatan</h2>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-money-bill-wave text-4xl text-yellow-500"></i>
        </div>
    </div>

    {{-- Optional: Chart placeholder --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-medium mb-4">Grafik Order (Coming Soon)</h3>
        <div class="h-64 bg-gray-100 flex items-center justify-center text-gray-400">
            Chart akan ditampilkan di sini
        </div>
    </div>

</x-layouts.admin>
