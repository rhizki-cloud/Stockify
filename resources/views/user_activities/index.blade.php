@extends('layouts.dashboard')

@section('title', 'Activity Log')

@section('content')
<div class="p-4">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Activity Log</h1>
        <p class="text-gray-300 text-sm">Daftar aktivitas pengguna dalam sistem Stockify.</p>
    </div>

    <div class="bg-gray-800 rounded-lg p-4 mb-6">
        <form method="GET" action="{{ route('user-activities.index') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            <div>
                <label class="block text-white mb-2">User</label>
                <select name="user_id" class="w-full rounded p-2 text-black">
                    <option value="">-- Semua User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-white mb-2">Aktivitas</label>
                <input type="text" name="activity" value="{{ request('activity') }}" class="w-full rounded p-2 text-black" placeholder="Misalnya: Login">
            </div>

            <div>
                <label class="block text-white mb-2">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded p-2 text-black">
            </div>

            <div>
                <label class="block text-white mb-2">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded p-2 text-black">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Filter
                </button>
                <a href="{{ route('user-activities.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Total Aktivitas</p>
            <h2 class="text-2xl font-bold text-white mt-2">{{ $summary['total_activities'] }}</h2>
        </div>

        <div class="bg-gray-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Aktivitas Hari Ini</p>
            <h2 class="text-2xl font-bold text-blue-400 mt-2">{{ $summary['today_activities'] }}</h2>
        </div>
    </div>

    <div class="bg-gray-800 rounded-lg p-4 overflow-x-auto">
        <table class="w-full text-sm text-left text-white">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2">No</th>
                    <th class="py-2">Waktu</th>
                    <th class="py-2">User</th>
                    <th class="py-2">Role</th>
                    <th class="py-2">Aktivitas</th>
                    <th class="py-2">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $index => $activity)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $index + 1 }}</td>
                    <td class="py-2">
                        {{ $activity->created_at ? $activity->created_at->format('d-m-Y H:i:s') : '-' }}
                    </td>
                    <td class="py-2">{{ $activity->user->name ?? 'User dihapus / sistem' }}</td>
                    <td class="py-2">{{ $activity->user->role ?? '-' }}</td>
                    <td class="py-2">{{ $activity->activity }}</td>
                    <td class="py-2">{{ $activity->description }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-4 text-center text-gray-400">
                        Belum ada data activity log.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection