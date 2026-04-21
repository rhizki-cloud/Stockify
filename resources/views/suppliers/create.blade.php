@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Tambah Supplier</h1>

    <form action="{{ route('suppliers.store') }}" method="POST" class="bg-gray-800 p-4 rounded-lg">
        @csrf

        <div class="mb-4">
            <label class="block text-white mb-2">Nama Supplier</label>
            <input type="text" name="name" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Alamat</label>
            <textarea name="address" class="w-full rounded p-2 text-black"></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Telepon</label>
            <input type="text" name="phone" class="w-full rounded p-2 text-black">
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Email</label>
            <input type="email" name="email" class="w-full rounded p-2 text-black">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('suppliers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </form>
</div>
@endsection