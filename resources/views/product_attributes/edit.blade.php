@extends('layouts.dashboard')

@section('title', 'Edit Atribut Produk')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Edit Atribut Produk</h1>

    @if($errors->any())
        <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product-attributes.update', $attribute->id) }}" method="POST" class="bg-gray-800 p-4 rounded-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-white mb-2">Produk</label>
            <select name="product_id" class="w-full rounded p-2 text-black" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id', $attribute->product_id) == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} ({{ $product->sku }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Nama Atribut</label>
            <input type="text" name="name" value="{{ old('name', $attribute->name) }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Nilai Atribut</label>
            <input type="text" name="value" value="{{ old('value', $attribute->value) }}" class="w-full rounded p-2 text-black" required>
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded-lg">Update</button>
        <a href="{{ route('product-attributes.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Kembali</a>
    </form>
</div>
@endsection