@extends('layouts.dashboard')

@section('title', 'Pengaturan Aplikasi')

@section('content')
<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-4">Pengaturan Aplikasi</h1>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-gray-800 rounded-lg p-4">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-white mb-2">Nama Aplikasi</label>
            <input type="text" name="app_name" value="{{ old('app_name', $setting->app_name) }}" class="w-full rounded p-2 text-black" required>
        </div>

        <div class="mb-4">
            <label class="block text-white mb-2">Logo Aplikasi</label>

            @if($setting->logo)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Aplikasi" class="h-20 rounded bg-white p-2">
                </div>
            @endif

            <input type="file" name="logo" class="w-full rounded p-2 bg-white text-black">
            <small class="text-gray-400">Format: jpg, jpeg, png, webp, svg. Maksimal 2MB.</small>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Simpan Pengaturan
        </button>
    </form>
</div>
@endsection