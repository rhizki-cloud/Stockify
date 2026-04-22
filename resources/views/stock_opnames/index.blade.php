@extends('layouts.dashboard')

@section('title', 'Stock Opname')

@section('content')
<div class="p-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Stock Opname</h1>
            <p class="text-gray-300 text-sm">Daftar hasil stock opname dan penyesuaian stok.</p>
        </div>

        <a href="{{ route('stock-opnames.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            Tambah Stock Opname
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-gray-800 rounded-lg p-4 overflow-x-auto">
        <table class="w-full text-sm text-left text-white">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">No</th>
                    <th class="py-2">Tanggal</th>
                    <th class="py-2">Produk</th>
                    <th class="py-2">Petugas</th>
                    <th class="py-2">Stok Sistem</th>
                    <th class="py-2">Stok Fisik</th>
                    <th class="py-2">Selisih</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($opnames as $index => $opname)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $index + 1 }}</td>
                    <td class="py-2">{{ $opname->opname_date ? $opname->opname_date->format('d-m-Y') : '-' }}</td>
                    <td class="py-2">{{ $opname->product->name ?? '-' }}</td>
                    <td class="py-2">{{ $opname->user->name ?? '-' }}</td>
                    <td class="py-2">{{ $opname->system_stock }}</td>
                    <td class="py-2">{{ $opname->physical_stock }}</td>
                    <td class="py-2">
                        @if($opname->difference > 0)
                            <span class="text-green-400 font-semibold">+{{ $opname->difference }}</span>
                        @elseif($opname->difference < 0)
                            <span class="text-red-400 font-semibold">{{ $opname->difference }}</span>
                        @else
                            <span class="text-gray-300">0</span>
                        @endif
                    </td>
                    <td class="py-2">
                        <a href="{{ route('stock-opnames.show', $opname->id) }}"
                           class="bg-blue-600 text-white px-3 py-1 rounded">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-4 text-center text-gray-400">
                        Belum ada data stock opname.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection