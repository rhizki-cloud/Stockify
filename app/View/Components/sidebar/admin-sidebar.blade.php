<aside id="sidebar"
    class="fixed top-16 left-0 z-20 flex w-64 h-[calc(100vh-4rem)]"
    aria-label="Sidebar">

    <div class="flex flex-col justify-between w-full h-full bg-gray-800 border-r border-gray-700">
        
        <div class="flex-1 px-3 py-4 overflow-y-auto">
            <div class="mb-6 px-2">
                <h2 class="text-xl font-bold text-white">Stockify</h2>
                <p class="text-sm text-gray-400">Manajemen Stok Barang</p>
            </div>

            <ul class="space-y-2">
                <li>
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                        <span>Dashboard</span>
                    </a>
                </li>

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
                    <a href="{{ route('products.index') }}"
                       class="flex items-center p-3 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                        <span>Produk</span>
                    </a>
                </li>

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
            </ul>
        </div>

        <div class="px-3 py-4 border-t border-gray-700 bg-gray-800">
            <div class="mb-3 px-2">
                <p class="text-sm font-semibold text-white">{{ auth()->user()->name ?? 'User' }}</p>
                <p class="text-xs text-gray-400">{{ auth()->user()->role ?? '-' }}</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full p-3 rounded-lg bg-red-600 hover:bg-red-700 text-white transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>