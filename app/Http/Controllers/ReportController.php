<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function stockIn(Request $request)
    {
        $products = Product::orderBy('name')->get();

        $query = StockTransaction::with(['product', 'user'])
            ->where('type', 'in');

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $summary = [
            'total_transactions' => $transactions->count(),
            'total_quantity' => $transactions->sum('quantity'),
        ];

        return view('reports.stock_in', compact('transactions', 'products', 'summary'));
    }

    public function stockOut(Request $request)
    {
        $products = Product::orderBy('name')->get();

        $query = StockTransaction::with(['product', 'user'])
            ->where('type', 'out');

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $summary = [
            'total_transactions' => $transactions->count(),
            'total_quantity' => $transactions->sum('quantity'),
        ];

        return view('reports.stock_out', compact('transactions', 'products', 'summary'));
    }
    public function stockReport(Request $request)
{
    $categories = \App\Models\Category::orderBy('name')->get();
    $suppliers = \App\Models\Supplier::orderBy('name')->get();

    $asOfDate = $request->filled('as_of_date') ? $request->as_of_date : null;

    $products = \App\Models\Product::with(['category', 'supplier'])
        ->when($request->filled('category_id'), function ($query) use ($request) {
            $query->where('category_id', $request->category_id);
        })
        ->when($request->filled('supplier_id'), function ($query) use ($request) {
            $query->where('supplier_id', $request->supplier_id);
        })
        ->when($request->filled('keyword'), function ($query) use ($request) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                  ->orWhere('sku', 'like', '%' . $keyword . '%');
            });
        })
        ->withSum([
            'stockTransactions as total_in' => function ($query) use ($asOfDate) {
                $query->where('type', 'in');
                if ($asOfDate) {
                    $query->whereDate('date', '<=', $asOfDate);
                }
            }
        ], 'quantity')
        ->withSum([
            'stockTransactions as total_out' => function ($query) use ($asOfDate) {
                $query->where('type', 'out');
                if ($asOfDate) {
                    $query->whereDate('date', '<=', $asOfDate);
                }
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

    if ($request->filled('stock_status')) {
        $products = $products->filter(function ($product) use ($request) {
            return $product->stock_status === $request->stock_status;
        })->values();
    }

    $summary = [
        'total_products' => $products->count(),
        'total_stock_in' => $products->sum('total_in'),
        'total_stock_out' => $products->sum('total_out'),
        'total_current_stock' => $products->sum('current_stock'),
        'low_stock_count' => $products->whereIn('stock_status', ['Menipis', 'Habis'])->count(),
        'out_of_stock_count' => $products->where('stock_status', 'Habis')->count(),
    ];

    return view('reports.stock', compact('products', 'categories', 'suppliers', 'summary', 'asOfDate'));
}
}