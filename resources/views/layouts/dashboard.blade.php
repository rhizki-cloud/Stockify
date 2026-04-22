@php
    $appSetting = \App\Models\AppSetting::first();
    $whiteBg = isset($params['white_bg']) && $params['white_bg'];
@endphp

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Stockify Dashboard">
    <meta name="author" content="Stockify">
    <meta name="generator" content="Laravel">

    <title>@yield('title', $appSetting->app_name ?? 'Stockify')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="canonical" href="{{ request()->fullUrl() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body class="{{ $whiteBg ? 'bg-white dark:bg-gray-900' : 'bg-gray-50 dark:bg-gray-800' }}">
    <x-navbar-dashboard />

    <div class="flex pt-16 overflow-hidden bg-gray-50 dark:bg-gray-900">
        <aside id="sidebar"
            class="fixed top-16 bottom-0 left-0 z-20 hidden lg:block w-64"
            aria-label="Sidebar">

            <div class="relative h-full bg-gray-800 border-r border-gray-700">
            <div class="h-full overflow-y-auto px-3 py-4 pb-32 sidebar-scroll-hidden">
                    <div class="mb-6 px-2 flex items-center gap-3">
                        @if(!empty($appSetting?->logo))
                            <img src="{{ asset('storage/' . $appSetting->logo) }}"
                                 alt="Logo"
                                 class="h-10 w-10 object-contain rounded bg-white p-1">
                        @endif

                        <div>
                            <h2 class="text-xl font-bold text-white">{{ $appSetting->app_name ?? 'Stockify' }}</h2>
                            <p class="text-sm text-gray-400">Manajemen Stok Barang</p>
                        </div>
                    </div>

                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                <span>Dashboard</span>
                            </a>
                        </li>

                        @if(auth()->user()->role === 'admin')
                            <li>
                                <a href="{{ route('categories.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('categories.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Kategori</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('suppliers.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('suppliers.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Supplier</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('users.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('users.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>User</span>
                                </a>
                            </li>

                        @endif

                        @if(in_array(auth()->user()->role, ['admin', 'manager']))
                        <li>
                                <a href="{{ route('user-activities.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('user-activities.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Activity Log</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('products.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Produk</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('product-attributes.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('product-attributes.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Atribut Produk</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('reports.stock-in') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('reports.stock-in') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Laporan Barang Masuk</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('reports.stock-out') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('reports.stock-out') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Laporan Barang Keluar</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('reports.stock') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('reports.stock') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Laporan Stok</span>
                                </a>
                            </li>
                        @endif

                        @if(in_array(auth()->user()->role, ['admin', 'manager', 'staff']))
                            <li>
                                <a href="{{ route('stock-in.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('stock-in.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Barang Masuk</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('stock-out.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('stock-out.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Barang Keluar</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('stock-monitor.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('stock-monitor.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Monitoring Stok</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('stock-opnames.index') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('stock-opnames.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Stock Opname</span>
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->role === 'admin')
                            <li>
                                <a href="{{ route('settings.edit') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('settings.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Pengaturan Aplikasi</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('products.import.form') }}"
                                   class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('products.import.*') || request()->routeIs('products.import.form') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                                    <span>Import Produk</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="absolute bottom-0 left-0 w-full border-t border-gray-700 bg-gray-800 p-3">
                    <div class="mb-3 px-2">
                        <p class="text-sm font-semibold text-white">{{ auth()->user()->name ?? 'User' }}</p>
                        <p class="text-xs text-gray-400">{{ auth()->user()->role ?? '-' }}</p>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-lg bg-red-600 px-4 py-3 text-white hover:bg-red-700 transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div id="main-content" class="relative w-full min-h-screen overflow-y-auto bg-gray-50 lg:ml-64 dark:bg-gray-900">
            <main>
                @yield('content')
            </main>

            <x-footer-dashboard />
        </div>
    </div>

    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.2/datepicker.min.js"></script>
</body>
</html>