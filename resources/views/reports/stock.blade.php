@extends('layouts.dashboard')

@section('title', 'Laporan Stok Barang')

@section('content')
<div class="p-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-3 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-white">Laporan Stok Barang</h1>
            <p class="text-gray-300 text-sm">Laporan kondisi stok barang per produk.</p>
        </div>

        <button onclick="window.print()"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            Cetak Laporan
        </button>
    </div>

    <div class="bg-gray-800 rounded-lg p-4 mb-6 print:hidden">
        <form method="GET" action="{{ route('reports.stock') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4">
            <div>
                <label class="block text-white mb-2">Kategori</label>
                <select name="category_id" class="w-full rounded p-2 text-black">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-white mb-2">Supplier</label>
                <select name="supplier_id" class="w-full rounded p-2 text-black">
                    <option value="">-- Semua Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-white mb-2">Status Stok</label>
                <select name="stock_status" class="w-full rounded p-2 text-black">
                    <option value="">-- Semua Status --</option>
                    <option value="Aman" {{ request('stock_status') == 'Aman' ? 'selected' : '' }}>Aman</option>
                    <option value="Menipis" {{ request('stock_status') == 'Menipis' ? 'selected' : '' }}>Menipis</option>
                    <option value="Habis" {{ request('stock_status') == 'Habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>

            <div>
                <label class="block text-white mb-2">Per Tanggal</label>
                <input type="date" name="as_of_date" value="{{ request('as_of_date') }}" class="w-full rounded p-2 text-black">
            </div>

            <div>
                <label class="block text-white mb-2">Cari Produk / SKU</label>
                <input type="text" name="keyword" value="{{ request('keyword') }}" class="w-full rounded p-2 text-black" placeholder="Nama produk / SKU">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Filter
                </button>
                <a href="{{ route('reports.stock') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="hidden print:block mb-6">
        <h1 class="text-2xl font-bold">Laporan Stok Barang</h1>
        <p class="text-sm">Tanggal cetak: {{ now()->format('d-m-Y H:i') }}</p>
        @if($asOfDate)
            <p class="text-sm">Data stok sampai tanggal: {{ \Carbon\Carbon::parse($asOfDate)->format('d-m-Y') }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4 mb-6">
        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Produk</p>
            <h2 class="text-2xl font-bold text-white mt-2">{{ $summary['total_products'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Masuk</p>
            <h2 class="text-2xl font-bold text-green-400 mt-2">{{ $summary['total_stock_in'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Keluar</p>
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

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Stok Habis</p>
            <h2 class="text-2xl font-bold text-red-400 mt-2">{{ $summary['out_of_stock_count'] }}</h2>
        </div>
    </div>

    <div class="bg-gray-800 rounded-lg p-4 overflow-x-auto">
        <table class="w-full text-sm text-left text-white border-collapse">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">No</th>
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
                @forelse($products as $index => $product)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $index + 1 }}</td>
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
                        Tidak ada data stok barang.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection