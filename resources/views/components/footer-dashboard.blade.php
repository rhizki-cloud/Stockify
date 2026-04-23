@php
    $appSetting = \App\Models\AppSetting::first();
    $user = auth()->user();
@endphp

<footer class="mt-8 border-t border-gray-700 bg-gray-800">
    <div class="px-6 py-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    @if(!empty($appSetting?->logo))
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($appSetting->logo) }}"
                            alt="Logo {{ $appSetting->app_name ?? 'Stockify' }}"
                            class="h-10 w-10 rounded bg-white p-1 object-contain"
                        >
                    @endif

                    <div>
                        <h2 class="text-lg font-bold text-white">
                            {{ $appSetting->app_name ?? 'Stockify' }}
                        </h2>
                        <p class="text-sm text-gray-400">
                            Sistem Manajemen Stok Barang
                        </p>
                    </div>
                </div>

                <p class="text-sm leading-6 text-gray-400">
                    Aplikasi berbasis web untuk membantu pengelolaan produk, transaksi stok,
                    monitoring, stock opname, laporan, dan manajemen pengguna secara lebih terstruktur.
                </p>
            </div>

            <div>
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-white">
                    Navigasi Utama
                </h3>

                <ul class="space-y-2 text-sm text-gray-400">
                    <li>
                        <a href="{{ route('dashboard') }}" class="hover:text-white transition">
                            Dashboard
                        </a>
                    </li>

                    @if(in_array($user->role, ['admin', 'manager']))
                        <li>
                            <a href="{{ route('products.index') }}" class="hover:text-white transition">
                                Produk
                            </a>
                        </li>
                    @endif

                    <li>
                        <a href="{{ route('stock-in.index') }}" class="hover:text-white transition">
                            Barang Masuk
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('stock-out.index') }}" class="hover:text-white transition">
                            Barang Keluar
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('stock-monitor.index') }}" class="hover:text-white transition">
                            Monitoring Stok
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('stock-opnames.index') }}" class="hover:text-white transition">
                            Stock Opname
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-white">
                    Menu Sesuai Role
                </h3>

                <ul class="space-y-2 text-sm text-gray-400">
                    @if($user->role === 'admin')
                        <li>
                            <a href="{{ route('categories.index') }}" class="hover:text-white transition">
                                Kelola Kategori
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('suppliers.index') }}" class="hover:text-white transition">
                                Kelola Supplier
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('users.index') }}" class="hover:text-white transition">
                                Kelola User
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user-activities.index') }}" class="hover:text-white transition">
                                Activity Log
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('settings.edit') }}" class="hover:text-white transition">
                                Pengaturan Aplikasi
                            </a>
                        </li>
                    @endif

                    @if(in_array($user->role, ['admin', 'manager']))
                        <li>
                            <a href="{{ route('product-attributes.index') }}" class="hover:text-white transition">
                                Atribut Produk
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.stock') }}" class="hover:text-white transition">
                                Laporan Stok
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.stock-in') }}" class="hover:text-white transition">
                                Laporan Barang Masuk
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.stock-out') }}" class="hover:text-white transition">
                                Laporan Barang Keluar
                            </a>
                        </li>
                    @endif

                    @if($user->role === 'staff')
                        <li class="text-gray-400">
                            Fokus akses: operasional gudang dan pencatatan stok harian.
                        </li>
                    @endif
                </ul>
            </div>

            <div>
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-white">
                    Informasi Sistem
                </h3>

                <div class="space-y-3 text-sm text-gray-400">
                    <div class="rounded-lg border border-gray-700 bg-gray-900/40 p-3">
                        <p class="mb-1 text-xs uppercase tracking-wide text-gray-500">Role Aktif</p>
                        <p class="font-medium text-white">{{ ucfirst($user->role ?? '-') }}</p>
                    </div>

                    <div class="rounded-lg border border-gray-700 bg-gray-900/40 p-3">
                        <p class="mb-1 text-xs uppercase tracking-wide text-gray-500">User Login</p>
                        <p class="font-medium text-white">{{ $user->name ?? '-' }}</p>
                    </div>

                    <div class="rounded-lg border border-gray-700 bg-gray-900/40 p-3">
                        <p class="mb-1 text-xs uppercase tracking-wide text-gray-500">Tanggal Akses</p>
                        <p class="font-medium text-white">{{ now()->format('d-m-Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <p class="text-sm text-gray-400">
                    © {{ date('Y') }} {{ $appSetting->app_name ?? 'Stockify' }}. All rights reserved.
                </p>

                <p class="text-sm text-gray-500">
                    Dibangun dengan Laravel, MySQL, Tailwind CSS, dan Flowbite.
                </p>
            </div>
        </div>
    </div>
</footer>