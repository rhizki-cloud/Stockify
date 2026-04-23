@php
    $appSetting = \App\Models\AppSetting::first();
    $user = auth()->user();
    $currentRoute = request()->route() ? request()->route()->getName() : '';

    $pageTitle = 'Dashboard';

    if (request()->routeIs('categories.*')) $pageTitle = 'Kategori';
    elseif (request()->routeIs('suppliers.*')) $pageTitle = 'Supplier';
    elseif (request()->routeIs('products.*')) $pageTitle = 'Produk';
    elseif (request()->routeIs('product-attributes.*')) $pageTitle = 'Atribut Produk';
    elseif (request()->routeIs('stock-in.*')) $pageTitle = 'Barang Masuk';
    elseif (request()->routeIs('stock-out.*')) $pageTitle = 'Barang Keluar';
    elseif (request()->routeIs('stock-monitor.*')) $pageTitle = 'Monitoring Stok';
    elseif (request()->routeIs('stock-opnames.*')) $pageTitle = 'Stock Opname';
    elseif (request()->routeIs('reports.stock')) $pageTitle = 'Laporan Stok';
    elseif (request()->routeIs('reports.stock-in')) $pageTitle = 'Laporan Barang Masuk';
    elseif (request()->routeIs('reports.stock-out')) $pageTitle = 'Laporan Barang Keluar';
    elseif (request()->routeIs('users.*')) $pageTitle = 'Manajemen User';
    elseif (request()->routeIs('user-activities.*')) $pageTitle = 'Activity Log';
    elseif (request()->routeIs('settings.*')) $pageTitle = 'Pengaturan Aplikasi';

    $roleColor = match($user->role ?? '') {
        'admin' => 'bg-red-600/20 text-red-300 border-red-500/30',
        'manager' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500/30',
        default => 'bg-blue-600/20 text-blue-300 border-blue-500/30',
    };

    $initial = strtoupper(substr($user->name ?? 'U', 0, 1));
@endphp

<nav class="fixed top-0 z-50 w-full border-b border-gray-700 bg-gray-800/95 backdrop-blur">
    <div class="px-4 py-3 lg:px-6">
        <div class="flex items-center justify-between gap-4">
            {{-- kiri --}}
            <div class="flex min-w-0 items-center gap-3">
                <button id="toggleSidebarMobile"
                    aria-expanded="true"
                    aria-controls="sidebar"
                    type="button"
                    class="inline-flex items-center rounded-lg p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-600 lg:hidden">
                    <span class="sr-only">Toggle sidebar</span>

                    <svg id="toggleSidebarMobileHamburger" class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" />
                    </svg>

                    <svg id="toggleSidebarMobileClose" class="hidden h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" />
                    </svg>
                </button>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
                    @if(!empty($appSetting?->logo))
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($appSetting->logo) }}"
                            alt="Logo {{ $appSetting->app_name ?? 'Stockify' }}"
                            class="h-10 w-10 rounded bg-white p-1 object-contain"
                        >
                    @else
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600 text-lg font-bold text-white">
                            S
                        </div>
                    @endif

                    <div class="min-w-0">
                        <p class="truncate text-lg font-bold text-white">
                            {{ $appSetting->app_name ?? 'Stockify' }}
                        </p>
                        <p class="hidden text-xs text-gray-400 sm:block">
                            Sistem Manajemen Stok Barang
                        </p>
                    </div>
                </a>
            </div>

            {{-- tengah --}}
            <div class="hidden min-w-0 flex-1 items-center justify-center xl:flex">
                <div class="w-full max-w-xl rounded-xl border border-gray-700 bg-gray-900/50 px-4 py-2">
                    <div class="flex items-center gap-3">
                        <svg class="h-5 w-5 flex-shrink-0 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" />
                        </svg>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-white">{{ $pageTitle }}</p>
                            <p class="truncate text-xs text-gray-400">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- kanan --}}
            <div class="flex items-center gap-2 sm:gap-3">
                <span class="hidden rounded-full border px-3 py-1 text-xs font-medium sm:inline-flex {{ $roleColor }}">
                    {{ ucfirst($user->role ?? '-') }}
                </span>

                @if($user->role === 'admin')
                    <a href="{{ route('products.import.form') }}"
                        class="hidden rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700 lg:inline-flex">
                        Import
                    </a>
                @endif

                <button id="theme-toggle" type="button"
                    class="rounded-lg p-2.5 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-600">
                    <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                    <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zM15.657 4.343a1 1 0 010 1.414l-.707.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" />
                    </svg>
                </button>

                <button type="button"
                    data-dropdown-toggle="user-dropdown"
                    class="flex items-center gap-3 rounded-xl border border-gray-700 bg-gray-900/40 px-2 py-1.5 hover:bg-gray-700">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 font-semibold text-white">
                        {{ $initial }}
                    </div>

                    <div class="hidden text-left md:block">
                        <p class="text-sm font-semibold text-white">{{ $user->name ?? 'User' }}</p>
                        <p class="text-xs text-gray-400">{{ $user->email ?? '-' }}</p>
                    </div>
                </button>

                <div id="user-dropdown"
                    class="z-50 hidden w-72 divide-y divide-gray-700 rounded-xl border border-gray-700 bg-gray-800 shadow-lg">
                    <div class="px-4 py-3">
                        <p class="text-sm font-semibold text-white">{{ $user->name ?? 'User' }}</p>
                        <p class="truncate text-sm text-gray-400">{{ $user->email ?? '-' }}</p>
                    </div>

                    <div class="px-4 py-3 space-y-2">
                        <div class="flex items-center justify-between rounded-lg bg-gray-900/40 px-3 py-2">
                            <span class="text-sm text-gray-400">Role</span>
                            <span class="text-sm font-medium text-white">{{ ucfirst($user->role ?? '-') }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-lg bg-gray-900/40 px-3 py-2">
                            <span class="text-sm text-gray-400">Halaman</span>
                            <span class="text-sm font-medium text-white">{{ $pageTitle }}</span>
                        </div>
                    </div>

                    <ul class="py-2 text-sm text-gray-300">
                        <li>
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-700 hover:text-white">
                                Dashboard
                            </a>
                        </li>

                        @if($user->role === 'admin')
                            <li>
                                <a href="{{ route('settings.edit') }}" class="block px-4 py-2 hover:bg-gray-700 hover:text-white">
                                    Pengaturan Aplikasi
                                </a>
                            </li>
                        @endif

                        @if(in_array($user->role, ['admin', 'manager']))
                            <li>
                                <a href="{{ route('reports.stock') }}" class="block px-4 py-2 hover:bg-gray-700 hover:text-white">
                                    Laporan Stok
                                </a>
                            </li>
                        @endif
                    </ul>

                    <div class="p-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-lg bg-red-600 px-4 py-2 text-left text-sm font-medium text-white hover:bg-red-700">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>