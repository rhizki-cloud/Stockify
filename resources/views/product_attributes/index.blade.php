@extends('layouts.dashboard')

@section('title', 'Atribut Produk')

@section('content')
<div class="p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-white">Atribut Produk</h1>
        <a href="{{ route('product-attributes.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Tambah Atribut
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-gray-800 rounded-lg p-4 overflow-x-auto">
        <table class="w-full text-sm text-left text-white">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">No</th>
                    <th class="py-2">Produk</th>
                    <th class="py-2">Atribut</th>
                    <th class="py-2">Nilai</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attributes as $index => $attribute)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $index + 1 }}</td>
                    <td class="py-2">{{ $attribute->product->name ?? '-' }}</td>
                    <td class="py-2">{{ $attribute->name }}</td>
                    <td class="py-2">{{ $attribute->value }}</td>
                    <td class="py-2">
                        <div class="flex gap-2">
                            <a href="{{ route('product-attributes.edit', $attribute->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('product-attributes.destroy', $attribute->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus atribut ini?')">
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
                    <td colspan="5" class="py-4 text-center text-gray-400">
                        Belum ada data atribut produk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection