@extends('layouts.dashboard')

@section('title', 'Dashboard Stockify')

@section('content')
<div class="p-4">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">
            Dashboard {{ ucfirst(auth()->user()->role) }}
        </h1>
        <p class="text-gray-300 text-sm">
            Selamat datang, {{ auth()->user()->name }}.
        </p>
    </div>

    {{-- ADMIN --}}
    @if(auth()->user()->role === 'admin')
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4 mb-6">
            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Total Produk</p>
                <h2 class="text-2xl font-bold text-white mt-2">{{ $totalProducts }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Total Supplier</p>
                <h2 class="text-2xl font-bold text-white mt-2">{{ $totalSuppliers }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Total User</p>
                <h2 class="text-2xl font-bold text-white mt-2">{{ $totalUsers }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Barang Masuk</p>
                <h2 class="text-2xl font-bold text-green-400 mt-2">{{ $totalStockIn }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Barang Keluar</p>
                <h2 class="text-2xl font-bold text-red-400 mt-2">{{ $totalStockOut }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Stok Tersedia</p>
                <h2 class="text-2xl font-bold text-blue-400 mt-2">{{ $currentStock }}</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-gray-800 rounded-lg p-4">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-white">Transaksi Terbaru</h2>
                    <span class="text-sm text-gray-400">8 transaksi terakhir</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-white">
                        <thead>
                            <tr class="border-b border-gray-600">
                                <th class="py-2">Tanggal</th>
                                <th class="py-2">Produk</th>
                                <th class="py-2">User</th>
                                <th class="py-2">Tipe</th>
                                <th class="py-2">Qty</th>
                                <th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $transaction)
                            <tr class="border-b border-gray-700">
                                <td class="py-2">{{ $transaction->date ? $transaction->date->format('d-m-Y') : '-' }}</td>
                                <td class="py-2">{{ $transaction->product->name ?? '-' }}</td>
                                <td class="py-2">{{ $transaction->user->name ?? '-' }}</td>
                                <td class="py-2">
                                    @if($transaction->type === 'in')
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
    @endif

    {{-- MANAGER --}}
    @if(auth()->user()->role === 'manager')
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Total Produk</p>
                <h2 class="text-2xl font-bold text-white mt-2">{{ $totalProducts }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Masuk Hari Ini</p>
                <h2 class="text-2xl font-bold text-green-400 mt-2">{{ $todayStockIn }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Keluar Hari Ini</p>
                <h2 class="text-2xl font-bold text-red-400 mt-2">{{ $todayStockOut }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Stok Tersedia</p>
                <h2 class="text-2xl font-bold text-blue-400 mt-2">{{ $currentStock }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Stok Menipis / Habis</p>
                <h2 class="text-2xl font-bold text-yellow-400 mt-2">{{ $lowStockProducts->count() }}</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <div class="bg-gray-800 rounded-lg p-4">
                <h2 class="text-lg font-semibold text-white mb-4">Transaksi Terbaru</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-white">
                        <thead>
                            <tr class="border-b border-gray-600">
                                <th class="py-2">Tanggal</th>
                                <th class="py-2">Produk</th>
                                <th class="py-2">Tipe</th>
                                <th class="py-2">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $transaction)
                            <tr class="border-b border-gray-700">
                                <td class="py-2">{{ $transaction->date ? $transaction->date->format('d-m-Y') : '-' }}</td>
                                <td class="py-2">{{ $transaction->product->name ?? '-' }}</td>
                                <td class="py-2">{{ $transaction->type }}</td>
                                <td class="py-2">{{ $transaction->quantity }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-400">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <h2 class="text-lg font-semibold text-white mb-4">Monitoring Stok Prioritas</h2>

                <div class="space-y-3">
                    @forelse($lowStockProducts as $product)
                        <div class="bg-gray-700 rounded-lg p-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-semibold text-white">{{ $product->name }}</p>
                                    <p class="text-sm text-gray-300">{{ $product->sku }}</p>
                                </div>
                                <span class="{{ $product->status_color }} text-white text-xs px-3 py-1 rounded-full">
                                    {{ $product->stock_status }}
                                </span>
                            </div>
                            <div class="mt-2 text-sm text-gray-300">
                                Stok: {{ $product->current_stock }} | Minimum: {{ $product->minimum_stock }}
                            </div>
                        </div>
                    @empty
                        <div class="text-gray-400 text-sm">
                            Tidak ada produk prioritas.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    {{-- STAFF --}}
    @if(auth()->user()->role === 'staff')
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Barang Masuk Hari Ini</p>
                <h2 class="text-2xl font-bold text-green-400 mt-2">{{ $todayStockIn }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Barang Keluar Hari Ini</p>
                <h2 class="text-2xl font-bold text-red-400 mt-2">{{ $todayStockOut }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Tugas Stok Menipis</p>
                <h2 class="text-2xl font-bold text-yellow-400 mt-2">{{ $lowStockProducts->count() }}</h2>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <p class="text-gray-400 text-sm">Transaksi Saya</p>
                <h2 class="text-2xl font-bold text-white mt-2">{{ $myRecentTransactions->count() }}</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <div class="bg-gray-800 rounded-lg p-4">
                <h2 class="text-lg font-semibold text-white mb-4">Transaksi Saya Terbaru</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-white">
                        <thead>
                            <tr class="border-b border-gray-600">
                                <th class="py-2">Tanggal</th>
                                <th class="py-2">Produk</th>
                                <th class="py-2">Tipe</th>
                                <th class="py-2">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myRecentTransactions as $transaction)
                            <tr class="border-b border-gray-700">
                                <td class="py-2">{{ $transaction->date ? $transaction->date->format('d-m-Y') : '-' }}</td>
                                <td class="py-2">{{ $transaction->product->name ?? '-' }}</td>
                                <td class="py-2">{{ $transaction->type }}</td>
                                <td class="py-2">{{ $transaction->quantity }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-400">
                                    Belum ada transaksi Anda.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-gray-800 rounded-lg p-4">
                <h2 class="text-lg font-semibold text-white mb-4">Barang Perlu Dicek</h2>

                <div class="space-y-3">
                    @forelse($lowStockProducts as $product)
                        <div class="bg-gray-700 rounded-lg p-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-semibold text-white">{{ $product->name }}</p>
                                    <p class="text-sm text-gray-300">{{ $product->sku }}</p>
                                </div>
                                <span class="{{ $product->status_color }} text-white text-xs px-3 py-1 rounded-full">
                                    {{ $product->stock_status }}
                                </span>
                            </div>
                            <div class="mt-2 text-sm text-gray-300">
                                Stok: {{ $product->current_stock }} | Minimum: {{ $product->minimum_stock }}
                            </div>
                        </div>
                    @empty
                        <div class="text-gray-400 text-sm">
                            Tidak ada barang yang perlu dicek.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
@endsection