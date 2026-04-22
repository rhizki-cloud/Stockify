<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'address' => 'nullable',
            'phone' => 'nullable|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $supplier = Supplier::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        ActivityLogService::log(
            'Tambah Supplier',
            'Menambahkan supplier: ' . $supplier->name
        );

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'address' => 'nullable',
            'phone' => 'nullable|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $supplier = Supplier::findOrFail($id);

        $oldName = $supplier->name;

        $supplier->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        ActivityLogService::log(
            'Update Supplier',
            'Mengubah supplier dari "' . $oldName . '" menjadi "' . $supplier->name . '"'
        );

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil diupdate.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        if ($supplier->products()->exists()) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Supplier tidak bisa dihapus karena masih dipakai oleh produk.');
        }

        $supplierName = $supplier->name;

        $supplier->delete();

        ActivityLogService::log(
            'Hapus Supplier',
            'Menghapus supplier: ' . $supplierName
        );

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}