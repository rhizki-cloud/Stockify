@extends('layouts.dashboard')

@section('title', 'Import Produk')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Import Produk</h1>

    @if(session('error'))
        <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-gray-800 rounded-lg p-4 mb-6">
        <h2 class="text-lg font-semibold text-white mb-3">Petunjuk</h2>
        <ul class="list-disc pl-5 text-gray-300 space-y-1">
            <li>Gunakan file CSV.</li>
            <li>Header harus sesuai template.</li>
            <li>Kategori dan supplier harus sudah ada di database.</li>
            <li>Jika SKU sudah ada, data produk akan diupdate.</li>
            <li>Jika SKU belum ada, data produk akan ditambahkan.</li>
            <li>Kolom gambar tidak diimport dari CSV.</li>
        </ul>
    </div>

    <div class="flex gap-3 mb-6">
        <a href="{{ route('products.export-template') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Download Template CSV
        </a>

        <a href="{{ route('products.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg">
            Export Produk Saat Ini
        </a>
    </div>

    <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data" class="bg-gray-800 rounded-lg p-4">
        @csrf

        <div class="mb-4">
            <label class="block text-white mb-2">File CSV</label>
            <input type="file" name="file" accept=".csv,.txt" class="w-full rounded p-2 bg-white text-black" required>
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded-lg">
            Import Sekarang
        </button>

        <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">
            Kembali
        </a>
    </form>
</div>
@endsection