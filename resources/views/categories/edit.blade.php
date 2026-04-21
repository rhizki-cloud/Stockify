@extends('layouts.dashboard')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Edit Kategori</h1>

    <form action="{{ route('categories.update', $category->id) }}" method="POST" class="bg-gray-800 p-4 rounded-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-white mb-2">Nama Kategori</label>
            <input type="text" name="name" value="{{ $category->name }}" class="w-full rounded p-2 text-black" required>
        </div>  

        <div class="mb-4">
            <label class="block text-white mb-2">Deskripsi</label>
            <textarea name="description" class="w-full rounded p-2 text-black">{{ $category->description }}</textarea>
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('categories.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </form>
</div>
@endsection