@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Tambah Produk</h1>

    @if($errors->any())
        <div class="bg-red-500 text-white p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="bg-gray-800 p-4 rounded-lg">
        @csrf

        <div class="mb-4">
            <label class="block text-white mb-2">Kategori</label>
            <select name="category_id" class="w-full rounded p-2 text-black" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Supplier</label>
            <select name="supplier_id" class="w-full rounded p-2 text-black" required>
                <option value="">-- Pilih Supplier --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">SKU</label>
            <input type="text" name="sku" value="{{ old('sku') }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Deskripsi</label>
            <textarea name="description" class="w-full rounded p-2 text-black">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Harga Beli</label>
            <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price') }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Harga Jual</label>
            <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price') }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Minimum Stok</label>
            <input type="number" name="minimum_stock" value="{{ old('minimum_stock', 0) }}" class="w-full rounded p-2 text-black">
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Gambar Produk</label>
            <input type="file" name="image" class="w-full rounded p-2 bg-white text-black">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </form>
</div>
@endsection