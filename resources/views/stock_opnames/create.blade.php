@extends('layouts.dashboard')

@section('title', 'Tambah Stock Opname')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Tambah Stock Opname</h1>

    @if($errors->any())
        <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock-opnames.store') }}" method="POST" class="bg-gray-800 p-4 rounded-lg">
        @csrf

        <div class="mb-4">
            <label class="block text-white mb-2">Produk</label>
            <select name="product_id" id="product_id" class="w-full rounded p-2 text-black" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-stock="{{ $stockMap[$product->id] ?? 0 }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} ({{ $product->sku }}) - stok sistem: {{ $stockMap[$product->id] ?? 0 }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Stok Sistem Saat Ini</label>
            <input type="text" id="system_stock_display" class="w-full rounded p-2 bg-gray-200 text-black" readonly>
            <small class="text-gray-400">Stok sistem dihitung otomatis dari transaksi masuk dan keluar.</small>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Stok Fisik</label>
            <input type="number" name="physical_stock" value="{{ old('physical_stock') }}" class="w-full rounded p-2 text-black" min="0" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Tanggal Opname</label>
            <input type="date" name="opname_date" value="{{ old('opname_date', date('Y-m-d')) }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Catatan</label>
            <textarea name="note" class="w-full rounded p-2 text-black">{{ old('note') }}</textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('stock-opnames.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Kembali</a>
    </form>
</div>

<script id="2t8qi9">
    document.addEventListener('DOMContentLoaded', function () {
        const productSelect = document.getElementById('product_id');
        const systemStockDisplay = document.getElementById('system_stock_display');

        function updateSystemStock() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const stock = selectedOption ? selectedOption.getAttribute('data-stock') : '';
            systemStockDisplay.value = stock ?? '';
        }

        productSelect.addEventListener('change', updateSystemStock);
        updateSystemStock();
    });
</script>
@endsection