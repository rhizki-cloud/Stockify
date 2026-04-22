@extends('layouts.dashboard')

@section('content')
<div class="p-4">
<div class="flex flex-wrap justify-between items-center gap-3 mb-4">
    <h1 class="text-2xl font-bold text-white">Data Produk</h1>

    <div class="flex flex-wrap gap-2">
        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('products.import.form') }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg">
                Import Produk
            </a>

            <a href="{{ route('products.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg">
                Export Produk
            </a>
        @endif

        <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Tambah Produk
        </a>
    </div>
</div>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500 text-white p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    @if(session('import_errors'))
    <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
        <p class="font-semibold mb-2">Beberapa baris gagal diimport:</p>
        <ul class="list-disc pl-5">
            @foreach(session('import_errors') as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <div class="bg-gray-800 rounded-lg p-4 overflow-x-auto">
        <table class="w-full text-sm text-left text-white">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">ID</th>
                    <th class="py-2">Gambar</th>
                    <th class="py-2">Nama</th>
                    <th class="py-2">SKU</th>
                    <th class="py-2">Kategori</th>
                    <th class="py-2">Supplier</th>
                    <th class="py-2">Harga Beli</th>
                    <th class="py-2">Harga Jual</th>
                    <th class="py-2">Minimum Stok</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $product->id }}</td>
                    <td class="py-2">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="produk" class="w-14 h-14 object-cover rounded">
                        @else
                            <span class="text-gray-400">No image</span>
                        @endif
                    </td>
                    <td class="py-2">{{ $product->name }}</td>
                    <td class="py-2">{{ $product->sku }}</td>
                    <td class="py-2">{{ $product->category->name ?? '-' }}</td>
                    <td class="py-2">{{ $product->supplier->name ?? '-' }}</td>
                    <td class="py-2">{{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                    <td class="py-2">{{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    <td class="py-2">{{ $product->minimum_stock }}</td>
                    <td class="py-2">
                        <div class="flex gap-2 items-center">
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            @if($product->stock_transactions_count == 0)
                            <form action="{{ route('products.destroy', $product->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <span class="text-gray-400 text-xs">Sudah ada transaksi</span>
                        @endif  
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection