@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Dashboard Stockify</h1>
        <p class="text-gray-300 text-sm">Ringkasan data stok barang, transaksi, dan alert produk.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4 mb-6">
        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Produk</p>
            <h2 class="text-2xl font-bold text-white mt-2">{{ $summary['total_products'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Supplier</p>
            <h2 class="text-2xl font-bold text-white mt-2">{{ $summary['total_suppliers'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Barang Masuk</p>
            <h2 class="text-2xl font-bold text-green-400 mt-2">{{ $summary['total_stock_in'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Barang Keluar</p>
            <h2 class="text-2xl font-bold text-red-400 mt-2">{{ $summary['total_stock_out'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Stok Tersedia</p>
            <h2 class="text-2xl font-bold text-blue-400 mt-2">{{ $summary['current_stock'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Stok Menipis / Habis</p>
            <h2 class="text-2xl font-bold text-yellow-400 mt-2">{{ $summary['low_stock_count'] }}</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 bg-gray-800 rounded-lg p-4">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-white">Transaksi Terbaru</h2>
                <div class="text-sm text-gray-400">8 transaksi terakhir</div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-white">
                    <thead>
                        <tr class="border-b border-gray-600">
                            <th class="py-2">Tanggal</th>
                            <th class="py-2">Produk</th>
                            <th class="py-2">User</th>
                            <th class="py-2">Tipe</th>
                            <th class="py-2">Jumlah</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr class="border-b border-gray-700">
                            <td class="py-2">
                                {{ $transaction->date ? $transaction->date->format('d-m-Y') : '-' }}
                            </td>
                            <td class="py-2">{{ $transaction->product->name ?? '-' }}</td>
                            <td class="py-2">{{ $transaction->user->name ?? '-' }}</td>
                            <td class="py-2">
                                @if($transaction->type == 'in')
                                    <span class="bg-green-600 text-white text-xs px-2 py-1 rounded-full">Masuk</span>
                                @else
                                    <span class="bg-red-600 text-white text-xs px-2 py-1 rounded-full">Keluar</span>
                                @endif
                            </td>
                            <td class="py-2">{{ $transaction->quantity }}</td>
                            <td class="py-2">{{ $transaction->status }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-gray-400">
                                Belum ada transaksi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-white">Alert Stok</h2>
                <a href="{{ route('stock-monitor.index') }}" class="text-sm text-blue-400 hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="space-y-3">
                @forelse($lowStockProducts as $product)
                    <div class="bg-gray-700 rounded-lg p-3">
                        <div class="flex justify-between items-start gap-3">
                            <div>
                                <h3 class="text-white font-semibold">{{ $product->name }}</h3>
                                <p class="text-gray-300 text-sm">{{ $product->sku }}</p>
                                <p class="text-gray-400 text-xs mt-1">
                                    {{ $product->category->name ?? '-' }} • {{ $product->supplier->name ?? '-' }}
                                </p>
                            </div>
                            <span class="{{ $product->status_color }} text-white text-xs px-3 py-1 rounded-full">
                                {{ $product->stock_status }}
                            </span>
                        </div>

                        <div class="mt-3 text-sm text-gray-200">
                            <div>Stok tersedia: <span class="font-semibold">{{ $product->current_stock }}</span></div>
                            <div>Minimum stok: <span class="font-semibold">{{ $product->minimum_stock }}</span></div>
                        </div>
                    </div>
                @empty
                    <div class="text-gray-400 text-sm">
                        Tidak ada produk dengan stok menipis atau habis.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
        <a href="{{ route('categories.index') }}" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 block">
            <h3 class="text-white font-semibold">Kelola Kategori</h3>
            <p class="text-gray-400 text-sm mt-1">Tambah, edit, dan hapus kategori produk.</p>
        </a>

        <a href="{{ route('suppliers.index') }}" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 block">
            <h3 class="text-white font-semibold">Kelola Supplier</h3>
            <p class="text-gray-400 text-sm mt-1">Data supplier barang dan kontak pemasok.</p>
        </a>

        <a href="{{ route('products.index') }}" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 block">
            <h3 class="text-white font-semibold">Kelola Produk</h3>
            <p class="text-gray-400 text-sm mt-1">Lihat dan ubah data master produk.</p>
        </a>

        <a href="{{ route('stock-monitor.index') }}" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 block">
            <h3 class="text-white font-semibold">Monitoring Stok</h3>
            <p class="text-gray-400 text-sm mt-1">Pantau stok tersedia, stok menipis, dan stok habis.</p>
        </a>
    </div>
</div>
@endsection