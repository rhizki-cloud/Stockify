@extends('layouts.dashboard')

@section('title', 'Laporan Barang Keluar')

@section('content')
<div class="p-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-3 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-white">Laporan Barang Keluar</h1>
            <p class="text-gray-300 text-sm">Laporan transaksi barang keluar berdasarkan filter yang dipilih.</p>
        </div>

        <button onclick="window.print()"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            Cetak Laporan
        </button>
    </div>

    <div class="bg-gray-800 rounded-lg p-4 mb-6 print:hidden">
        <form method="GET" action="{{ route('reports.stock-out') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            <div>
                <label class="block text-white mb-2">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded p-2 text-black">
            </div>

            <div>
                <label class="block text-white mb-2">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded p-2 text-black">
            </div>

            <div>
                <label class="block text-white mb-2">Produk</label>
                <select name="product_id" class="w-full rounded p-2 text-black">
                    <option value="">-- Semua Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-white mb-2">Status</label>
                <select name="status" class="w-full rounded p-2 text-black">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>pending</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>cancelled</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Filter
                </button>
                <a href="{{ route('reports.stock-out') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="hidden print:block mb-6">
        <h1 class="text-2xl font-bold">Laporan Barang Keluar</h1>
        <p class="text-sm">Tanggal cetak: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Transaksi Keluar</p>
            <h2 class="text-2xl font-bold text-white mt-2">{{ $summary['total_transactions'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Quantity Keluar</p>
            <h2 class="text-2xl font-bold text-red-400 mt-2">{{ $summary['total_quantity'] }}</h2>
        </div>
    </div>

    <div class="bg-gray-800 rounded-lg p-4 overflow-x-auto">
        <table class="w-full text-sm text-left text-white border-collapse">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">No</th>
                    <th class="py-2">Tanggal</th>
                    <th class="py-2">Produk</th>
                    <th class="py-2">SKU</th>
                    <th class="py-2">Petugas</th>
                    <th class="py-2">Jumlah</th>
                    <th class="py-2">Status</th>
                    <th class="py-2">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $index => $transaction)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $index + 1 }}</td>
                    <td class="py-2">{{ $transaction->date ? $transaction->date->format('d-m-Y') : '-' }}</td>
                    <td class="py-2">{{ $transaction->product->name ?? '-' }}</td>
                    <td class="py-2">{{ $transaction->product->sku ?? '-' }}</td>
                    <td class="py-2">{{ $transaction->user->name ?? '-' }}</td>
                    <td class="py-2">{{ $transaction->quantity }}</td>
                    <td class="py-2">{{ $transaction->status }}</td>
                    <td class="py-2">{{ $transaction->notes }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-4 text-center text-gray-400">
                        Tidak ada data barang keluar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection