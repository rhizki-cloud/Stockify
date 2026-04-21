<?php

namespace App\Http\Controllers;

use App\Models\Product;

class StockMonitorController extends Controller
{
    public function index()
    {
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
            ->orderBy('name')
            ->get()
            ->map(function ($product) {
                $totalIn = (int) ($product->total_in ?? 0);
                $totalOut = (int) ($product->total_out ?? 0);
                $minimumStock = (int) ($product->minimum_stock ?? 0);
                $currentStock = $totalIn - $totalOut;

                if ($currentStock <= 0) {
                    $status = 'Habis';
                    $statusColor = 'bg-red-600';
                } elseif ($currentStock <= $minimumStock) {
                    $status = 'Menipis';
                    $statusColor = 'bg-yellow-500';
                } else {
                    $status = 'Aman';
                    $statusColor = 'bg-green-600';
                }

                $product->total_in = $totalIn;
                $product->total_out = $totalOut;
                $product->current_stock = $currentStock;
                $product->stock_status = $status;
                $product->status_color = $statusColor;

                return $product;
            });

        $summary = [
            'total_products' => $products->count(),
            'total_stock_in' => $products->sum('total_in'),
            'total_stock_out' => $products->sum('total_out'),
            'total_current_stock' => $products->sum('current_stock'),
            'low_stock_count' => $products->whereIn('stock_status', ['Menipis', 'Habis'])->count(),
        ];

        return view('stock_monitor.index', compact('products', 'summary'));
    }
}