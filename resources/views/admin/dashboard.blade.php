<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-gray-500 text-sm">Total Produk</div>
        <div class="text-3xl font-bold text-blue-600">{{ $totalProducts }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-gray-500 text-sm">Total Pengguna</div>
        <div class="text-3xl font-bold text-green-600">{{ $totalUsers }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-gray-500 text-sm">Total Pembelian</div>
        <div class="text-3xl font-bold text-yellow-600">{{ $totalPurchases }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-gray-500 text-sm">Total Pendapatan</div>
        <div class="text-3xl font-bold text-purple-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Pendapatan Bulan Ini</h2>
        <div class="text-4xl font-bold text-green-600">Rp {{ number_format($purchasesThisMonth, 0, ',', '.') }}</div>
    </div>
</div>