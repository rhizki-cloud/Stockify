<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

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

        StockTransaction::create([
            'product_id' => $request->product_id,
            'user_id' => $request->user_id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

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

        $transaction->update([
            'product_id' => $request->product_id,
            'user_id' => $request->user_id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->route('stock-in.index')
            ->with('success', 'Transaksi barang masuk berhasil diupdate.');
    }

    public function destroy($id)
    {
        $transaction = StockTransaction::where('type', 'in')->findOrFail($id);
        $transaction->delete();

        return redirect()->route('stock-in.index')
            ->with('success', 'Transaksi barang masuk berhasil dihapus.');
    }
}