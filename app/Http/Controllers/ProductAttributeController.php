<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductAttribute;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;

class ProductAttributeController extends Controller
{
    public function index()
    {
        $attributes = ProductAttribute::with('product')
            ->orderByDesc('id')
            ->get();

        return view('product_attributes.index', compact('attributes'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('product_attributes.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|max:255',
            'value' => 'required|max:255',
        ]);

        $attribute = ProductAttribute::create([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'value' => $request->value,
        ]);

        ActivityLogService::log(
            'Tambah Atribut Produk',
            'Menambahkan atribut "' . $attribute->name . '" untuk produk ID ' . $attribute->product_id
        );

        return redirect()->route('product-attributes.index')
            ->with('success', 'Atribut produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $attribute = ProductAttribute::findOrFail($id);
        $products = Product::orderBy('name')->get();

        return view('product_attributes.edit', compact('attribute', 'products'));
    }

    public function update(Request $request, $id)
    {
        $attribute = ProductAttribute::findOrFail($id);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|max:255',
            'value' => 'required|max:255',
        ]);

        $oldName = $attribute->name;
        $oldValue = $attribute->value;

        $attribute->update([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'value' => $request->value,
        ]);

        ActivityLogService::log(
            'Update Atribut Produk',
            'Mengubah atribut dari "' . $oldName . ': ' . $oldValue . '" menjadi "' . $attribute->name . ': ' . $attribute->value . '"'
        );

        return redirect()->route('product-attributes.index')
            ->with('success', 'Atribut produk berhasil diupdate.');
    }

    public function destroy($id)
    {
        $attribute = ProductAttribute::findOrFail($id);

        $attributeName = $attribute->name;
        $attributeValue = $attribute->value;
        $productId = $attribute->product_id;

        $attribute->delete();

        ActivityLogService::log(
            'Hapus Atribut Produk',
            'Menghapus atribut "' . $attributeName . ': ' . $attributeValue . '" dari produk ID ' . $productId
        );

        return redirect()->route('product-attributes.index')
            ->with('success', 'Atribut produk berhasil dihapus.');
    }
}