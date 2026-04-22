<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        $totalUsers = User::count();

        $totalStockIn = StockTransaction::where('type', 'in')->sum('quantity');
        $totalStockOut = StockTransaction::where('type', 'out')->sum('quantity');

        $todayStockIn = StockTransaction::where('type', 'in')
            ->whereDate('date', today())
            ->sum('quantity');

        $todayStockOut = StockTransaction::where('type', 'out')
            ->whereDate('date', today())
            ->sum('quantity');

        $currentStock = $totalStockIn - $totalStockOut;

        $products = Product::with(['category', 'supplier'])
            ->withSum([
                'stockTransactions as total_in' => function ($query) {
                    $query->where('type', 'in');
                }
            ], 'quantity')
            ->withSum([
                'stockTransactions as total_out' => function ($query) {
                    $query->where('type', 'out');
                }
            ], 'quantity')
            ->get()
            ->map(function ($product) {
                $totalIn = (int) ($product->total_in ?? 0);
                $totalOut = (int) ($product->total_out ?? 0);
                $minimumStock = (int) ($product->minimum_stock ?? 0);
                $currentStock = $totalIn - $totalOut;

                if ($currentStock <= 0) {
                    $product->stock_status = 'Habis';
                    $product->status_color = 'bg-red-600';
                } elseif ($currentStock <= $minimumStock) {
                    $product->stock_status = 'Menipis';
                    $product->status_color = 'bg-yellow-500';
                } else {
                    $product->stock_status = 'Aman';
                    $product->status_color = 'bg-green-600';
                }

                $product->current_stock = $currentStock;
                $product->total_in = $totalIn;
                $product->total_out = $totalOut;

                return $product;
            });

        $lowStockProducts = $products
            ->filter(function ($product) {
                return in_array($product->stock_status, ['Menipis', 'Habis']);
            })
            ->sortBy('current_stock')
            ->take(5)
            ->values();

        $recentTransactions = StockTransaction::with(['product', 'user'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $myRecentTransactions = StockTransaction::with(['product'])
            ->where('user_id', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'totalProducts',
            'totalSuppliers',
            'totalUsers',
            'totalStockIn',
            'totalStockOut',
            'todayStockIn',
            'todayStockOut',
            'currentStock',
            'lowStockProducts',
            'recentTransactions',
            'myRecentTransactions'
        ));
    }
}