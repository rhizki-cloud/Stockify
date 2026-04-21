@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-white">Transaksi Barang Keluar</h1>
        <a href="{{ route('stock-out.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Tambah Barang Keluar
        </a>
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

    <div class="bg-gray-800 rounded-lg p-4 overflow-x-auto">
        <table class="w-full text-sm text-left text-white">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">ID</th>
                    <th class="py-2">Tanggal</th>
                    <th class="py-2">Produk</th>
                    <th class="py-2">User</th>
                    <th class="py-2">Jumlah</th>
                    <th class="py-2">Status</th>
                    <th class="py-2">Catatan</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $transaction->id }}</td>
                    <td class="py-2">{{ $transaction->date ? $transaction->date->format('d-m-Y') : '-' }}</td>
                    <td class="py-2">{{ $transaction->product->name ?? '-' }}</td>
                    <td class="py-2">{{ $transaction->user->name ?? '-' }}</td>
                    <td class="py-2">{{ $transaction->quantity }}</td>
                    <td class="py-2">{{ $transaction->status }}</td>
                    <td class="py-2">{{ $transaction->notes }}</td>
                    <td class="py-2">
                        <div class="flex gap-2">
                            <a href="{{ route('stock-out.edit', $transaction->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('stock-out.destroy', $transaction->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus transaksi barang keluar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-4 text-center text-gray-400">
                        Belum ada transaksi barang keluar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection