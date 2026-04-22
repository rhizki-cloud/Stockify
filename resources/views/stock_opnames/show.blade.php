@extends('layouts.dashboard')

@section('title', 'Detail Stock Opname')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-6">Detail Stock Opname</h1>

    <div class="bg-gray-800 rounded-lg p-6 space-y-4 text-white">
        <div>
            <span class="text-gray-400">Tanggal Opname:</span>
            <div>{{ $opname->opname_date ? $opname->opname_date->format('d-m-Y') : '-' }}</div>
        </div>

        <div>
            <span class="text-gray-400">Produk:</span>
            <div>{{ $opname->product->name ?? '-' }}</div>
        </div>

        <div>
            <span class="text-gray-400">SKU:</span>
            <div>{{ $opname->product->sku ?? '-' }}</div>
        </div>

        <div>
            <span class="text-gray-400">Petugas:</span>
            <div>{{ $opname->user->name ?? '-' }}</div>
        </div>

        <div>
            <span class="text-gray-400">Stok Sistem:</span>
            <div>{{ $opname->system_stock }}</div>
        </div>

        <div>
            <span class="text-gray-400">Stok Fisik:</span>
            <div>{{ $opname->physical_stock }}</div>
        </div>

        <div>
            <span class="text-gray-400">Selisih:</span>
            <div>
                @if($opname->difference > 0)
                    <span class="text-green-400 font-semibold">+{{ $opname->difference }}</span>
                @elseif($opname->difference < 0)
                    <span class="text-red-400 font-semibold">{{ $opname->difference }}</span>
                @else
                    <span class="text-gray-300">0</span>
                @endif
            </div>
        </div>

        <div>
            <span class="text-gray-400">Catatan:</span>
            <div>{{ $opname->note ?: '-' }}</div>
        </div>

        <div class="pt-4">
            <a href="{{ route('stock-opnames.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection