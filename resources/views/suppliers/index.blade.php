@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-white">Data Supplier</h1>
        <a href="{{ route('suppliers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Tambah Supplier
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

    <div class="bg-gray-800 rounded-lg p-4">
        <table class="w-full text-sm text-left text-white">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">ID</th>
                    <th class="py-2">Nama</th>
                    <th class="py-2">Alamat</th>
                    <th class="py-2">Telepon</th>
                    <th class="py-2">Email</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $supplier)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $supplier->id }}</td>
                    <td class="py-2">{{ $supplier->name }}</td>
                    <td class="py-2">{{ $supplier->address }}</td>
                    <td class="py-2">{{ $supplier->phone }}</td>
                    <td class="py-2">{{ $supplier->email }}</td>
                    <td class="py-2">
                        <div class="flex gap-2">
                            <a href="{{ route('suppliers.edit', $supplier->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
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
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection