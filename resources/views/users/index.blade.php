@extends('layouts.dashboard')

@section('title', 'Manajemen User')

@section('content')
<div class="p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-white">Manajemen User</h1>
        <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Tambah User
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
                    <th class="py-2">ID</th>
                    <th class="py-2">Nama</th>
                    <th class="py-2">Email</th>
                    <th class="py-2">Role</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $user->id }}</td>
                    <td class="py-2">{{ $user->name }}</td>
                    <td class="py-2">{{ $user->email }}</td>
                    <td class="py-2">
                        <span class="px-3 py-1 rounded-full text-xs
                            @if($user->role === 'admin') bg-red-600
                            @elseif($user->role === 'manager') bg-yellow-500
                            @else bg-blue-600
                            @endif
                            text-white">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="py-2">
                        <div class="flex gap-2">
                            <a href="{{ route('users.edit', $user->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            @if(auth()->id() != $user->id)
                                <form action="{{ route('users.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-600 text-white px-3 py-1 rounded">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <button class="bg-gray-500 text-white px-3 py-1 rounded cursor-not-allowed" disabled>
                                    Hapus
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-4 text-center text-gray-400">
                        Belum ada data user.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection