@extends('layouts.dashboard')

@section('title', 'Edit User')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Edit User</h1>

    @if($errors->any())
        <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="bg-gray-800 p-4 rounded-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-white mb-2">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Password Baru</label>
            <input type="password" name="password" class="w-full rounded p-2 text-black">
            <small class="text-gray-400">Kosongkan jika tidak ingin mengganti password.</small>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="w-full rounded p-2 text-black">
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Role</label>
            <select name="role" class="w-full rounded p-2 text-black" required>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
            </select>
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded-lg">Update</button>
        <a href="{{ route('users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Kembali</a>
    </form>
</div>
@endsection