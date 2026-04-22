<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogService;

class StockOutController extends Controller
{
    public function index()
    {
        $transactions = StockTransaction::with(['product', 'user'])
            ->where('type', 'out')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return view('stock_out.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        $stockMap = $this->getStockMap();

        return view('stock_out.create', compact('products', 'users', 'stockMap'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'status' => 'required|max:50',
            'notes' => 'nullable',
        ]);

        $availableStock = $this->getCurrentStock($request->product_id);

        if ($request->quantity > $availableStock) {
            return back()
                ->withErrors([
                    'quantity' => 'Stok tidak mencukupi. Stok tersedia saat ini: ' . $availableStock
                ])
                ->withInput();
        }

        $transaction = StockTransaction::create([
            'product_id' => $request->product_id,
            'user_id' => $request->user_id,
            'type' => 'out',
            'quantity' => $request->quantity,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        ActivityLogService::log(
            'Barang Keluar',
            'Menambahkan transaksi barang keluar untuk produk ID ' . $transaction->product_id . ' sebanyak ' . $transaction->quantity
        );

        return redirect()->route('stock-out.index')
            ->with('success', 'Transaksi barang keluar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaction = StockTransaction::where('type', 'out')->findOrFail($id);
        $products = Product::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        $stockMap = $this->getStockMap($transaction->id);

        return view('stock_out.edit', compact('transaction', 'products', 'users', 'stockMap'));
    }

    public function update(Request $request, $id)
    {
        $transaction = StockTransaction::where('type', 'out')->findOrFail($id);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'status' => 'required|max:50',
            'notes' => 'nullable',
        ]);

        $availableStock = $this->getCurrentStock($request->product_id, $transaction->id);

        if ($request->quantity > $availableStock) {
            return back()
                ->withErrors([
                    'quantity' => 'Stok tidak mencukupi. Stok tersedia saat ini: ' . $availableStock
                ])
                ->withInput();
        }

        $oldProductId = $transaction->product_id;
        $oldQuantity = $transaction->quantity;

        $transaction->update([
            'product_id' => $request->product_id,
            'user_id' => $request->user_id,
            'type' => 'out',
            'quantity' => $request->quantity,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        ActivityLogService::log(
            'Update Barang Keluar',
            'Mengubah transaksi barang keluar dari produk ID ' . $oldProductId . ' qty ' . $oldQuantity . ' menjadi produk ID ' . $transaction->product_id . ' qty ' . $transaction->quantity
        );

        return redirect()->route('stock-out.index')
            ->with('success', 'Transaksi barang keluar berhasil diupdate.');
    }

    public function destroy($id)
    {
        $transaction = StockTransaction::where('type', 'out')->findOrFail($id);

        $productId = $transaction->product_id;
        $quantity = $transaction->quantity;

        $transaction->delete();

        ActivityLogService::log(
            'Hapus Barang Keluar',
            'Menghapus transaksi barang keluar untuk produk ID ' . $productId . ' sebanyak ' . $quantity
        );

        return redirect()->route('stock-out.index')
            ->with('success', 'Transaksi barang keluar berhasil dihapus.');
    }

    private function getCurrentStock($productId, $excludeTransactionId = null)
    {
        $query = StockTransaction::where('product_id', $productId);

        if ($excludeTransactionId) {
            $query->where('id', '!=', $excludeTransactionId);
        }

        $stock = $query->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN type = 'in' THEN quantity
                        WHEN type = 'out' THEN -quantity
                        ELSE 0
                    END
                ), 0) as stock
            ")
            ->value('stock');

        return (int) $stock;
    }

    private function getStockMap($excludeTransactionId = null)
    {
        $query = StockTransaction::query();

        if ($excludeTransactionId) {
            $query->where('id', '!=', $excludeTransactionId);
        }

        return $query->select(
                'product_id',
                DB::raw("
                    COALESCE(SUM(
                        CASE
                            WHEN type = 'in' THEN quantity
                            WHEN type = 'out' THEN -quantity
                            ELSE 0
                        END
                    ), 0) as current_stock
                ")
            )
            ->groupBy('product_id')
            ->pluck('current_stock', 'product_id');
    }
}