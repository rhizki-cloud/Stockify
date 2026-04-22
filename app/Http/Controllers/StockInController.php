<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;

class StockInController extends Controller
{
    public function index()
    {
        $transactions = StockTransaction::with(['product', 'user'])
            ->where('type', 'in')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return view('stock_in.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('stock_in.create', compact('products', 'users'));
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

        $transaction = StockTransaction::create([
            'product_id' => $request->product_id,
            'user_id' => $request->user_id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        ActivityLogService::log(
            'Barang Masuk',
            'Menambahkan transaksi barang masuk untuk produk ID ' . $transaction->product_id . ' sebanyak ' . $transaction->quantity
        );

        return redirect()->route('stock-in.index')
            ->with('success', 'Transaksi barang masuk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaction = StockTransaction::where('type', 'in')->findOrFail($id);
        $products = Product::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('stock_in.edit', compact('transaction', 'products', 'users'));
    }

    public function update(Request $request, $id)
    {
        $transaction = StockTransaction::where('type', 'in')->findOrFail($id);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'status' => 'required|max:50',
            'notes' => 'nullable',
        ]);

        $oldProductId = $transaction->product_id;
        $oldQuantity = $transaction->quantity;

        $transaction->update([
            'product_id' => $request->product_id,
            'user_id' => $request->user_id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        ActivityLogService::log(
            'Update Barang Masuk',
            'Mengubah transaksi barang masuk dari produk ID ' . $oldProductId . ' qty ' . $oldQuantity . ' menjadi produk ID ' . $transaction->product_id . ' qty ' . $transaction->quantity
        );

        return redirect()->route('stock-in.index')
            ->with('success', 'Transaksi barang masuk berhasil diupdate.');
    }

    public function destroy($id)
    {
        $transaction = StockTransaction::where('type', 'in')->findOrFail($id);

        $productId = $transaction->product_id;
        $quantity = $transaction->quantity;

        $transaction->delete();

        ActivityLogService::log(
            'Hapus Barang Masuk',
            'Menghapus transaksi barang masuk untuk produk ID ' . $productId . ' sebanyak ' . $quantity
        );

        return redirect()->route('stock-in.index')
            ->with('success', 'Transaksi barang masuk berhasil dihapus.');
    }
}