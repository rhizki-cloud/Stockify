<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Stockify</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-gray-800 rounded-xl shadow-lg p-8">
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-white">Stockify</h1>
            <p class="text-gray-400 mt-2">Login ke sistem manajemen stok</p>
        </div>

        @if($errors->any())
            <div class="bg-red-500 text-white p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-white mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full rounded-lg p-3 text-black" required>
            </div>

            <div class="mb-6">
                <label class="block text-white mb-2">Password</label>
                <input type="password" name="password"
                    class="w-full rounded-lg p-3 text-black" required>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                Login
            </button>
        </form>
    </div>

</body>
</html>