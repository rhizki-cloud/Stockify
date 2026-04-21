@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Edit Supplier</h1>

    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST" class="bg-gray-800 p-4 rounded-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-white mb-2">Nama Supplier</label>
            <input type="text" name="name" value="{{ $supplier->name }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Alamat</label>
            <textarea name="address" class="w-full rounded p-2 text-black">{{ $supplier->address }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Telepon</label>
            <input type="text" name="phone" value="{{ $supplier->phone }}" class="w-full rounded p-2 text-black">
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Email</label>
            <input type="email" name="email" value="{{ $supplier->email }}" class="w-full rounded p-2 text-black">
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('suppliers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </form>
</div>
@endsection