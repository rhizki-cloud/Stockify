@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Monitoring Stok Produk</h1>
        <p class="text-gray-300 text-sm">Pantau stok masuk, stok keluar, dan ketersediaan barang secara real-time.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Produk</p>
            <h2 class="text-2xl font-bold text-white mt-2">{{ $summary['total_products'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Barang Masuk</p>
            <h2 class="text-2xl font-bold text-green-400 mt-2">{{ $summary['total_stock_in'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Barang Keluar</p>
            <h2 class="text-2xl font-bold text-red-400 mt-2">{{ $summary['total_stock_out'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Stok Tersedia</p>
            <h2 class="text-2xl font-bold text-blue-400 mt-2">{{ $summary['total_current_stock'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Stok Menipis / Habis</p>
            <h2 class="text-2xl font-bold text-yellow-400 mt-2">{{ $summary['low_stock_count'] }}</h2>
        </div>
    </div>

    <div class="bg-gray-800 rounded-lg p-4 overflow-x-auto">
        <table class="w-full text-sm text-left text-white">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">ID</th>
                    <th class="py-2">Produk</th>
                    <th class="py-2">SKU</th>
                    <th class="py-2">Kategori</th>
                    <th class="py-2">Supplier</th>
                    <th class="py-2">Barang Masuk</th>
                    <th class="py-2">Barang Keluar</th>
                    <th class="py-2">Stok Tersedia</th>
                    <th class="py-2">Minimum Stok</th>
                    <th class="py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $product->id }}</td>
                    <td class="py-2">{{ $product->name }}</td>
                    <td class="py-2">{{ $product->sku }}</td>
                    <td class="py-2">{{ $product->category->name ?? '-' }}</td>
                    <td class="py-2">{{ $product->supplier->name ?? '-' }}</td>
                    <td class="py-2">{{ $product->total_in }}</td>
                    <td class="py-2">{{ $product->total_out }}</td>
                    <td class="py-2 font-semibold">{{ $product->current_stock }}</td>
                    <td class="py-2">{{ $product->minimum_stock }}</td>
                    <td class="py-2">
                        <span class="{{ $product->status_color }} text-white text-xs px-3 py-1 rounded-full">
                            {{ $product->stock_status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="py-4 text-center text-gray-400">
                        Belum ada data produk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection