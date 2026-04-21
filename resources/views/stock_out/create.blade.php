@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Tambah Barang Keluar</h1>

    @if($errors->any())
        <div class="bg-red-500 text-white p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock-out.store') }}" method="POST" class="bg-gray-800 p-4 rounded-lg">
        @csrf

        <div class="mb-4">
            <label class="block text-white mb-2">Produk</label>
            <select name="product_id" class="w-full rounded p-2 text-black" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} ({{ $product->sku }}) - stok: {{ $stockMap[$product->id] ?? 0 }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">User / Petugas</label>
            <select name="user_id" class="w-full rounded p-2 text-black" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Jumlah Keluar</label>
            <input type="number" name="quantity" value="{{ old('quantity') }}" class="w-full rounded p-2 text-black" min="1" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Tanggal</label>
            <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Status</label>
            <select name="status" class="w-full rounded p-2 text-black" required>
                <option value="">-- Pilih Status --</option>
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>pending</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>completed</option>
                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>cancelled</option>
            </select>
            <small class="text-gray-300">Kalau enum status di database kamu berbeda, sesuaikan option ini.</small>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Catatan</label>
            <textarea name="notes" class="w-full rounded p-2 text-black">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('stock-out.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </form>
</div>
@endsection