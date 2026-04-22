<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        ActivityLogService::log(
            'Tambah Kategori',
            'Menambahkan kategori: ' . $category->name
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable'
        ]);

        $category = Category::findOrFail($id);

        $oldName = $category->name;

        $category->update([
            'name' => $request->name,
            'description' => $request->description
        ]);

        ActivityLogService::log(
            'Update Kategori',
            'Mengubah kategori dari "' . $oldName . '" menjadi "' . $category->name . '"'
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh produk.');
        }

        $categoryName = $category->name;

        $category->delete();

        ActivityLogService::log(
            'Hapus Kategori',
            'Menghapus kategori: ' . $categoryName
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}