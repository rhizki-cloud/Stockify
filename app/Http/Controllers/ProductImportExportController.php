<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Services\ActivityLogService;

class ProductImportExportController extends Controller
{
    public function showImportForm()
    {
        return view('products.import');
    }

    public function export(): StreamedResponse
    {
        $filename = 'products_' . now()->format('Ymd_His') . '.csv';

        ActivityLogService::log(
            'Export Produk',
            'Mengunduh data produk ke file CSV'
        );

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'category_name',
                'supplier_name',
                'name',
                'sku',
                'description',
                'purchase_price',
                'selling_price',
                'minimum_stock',
            ]);

            Product::with(['category', 'supplier'])
                ->orderBy('id')
                ->chunk(200, function ($products) use ($handle) {
                    foreach ($products as $product) {
                        fputcsv($handle, [
                            $product->category->name ?? '',
                            $product->supplier->name ?? '',
                            $product->name,
                            $product->sku,
                            $product->description,
                            $product->purchase_price,
                            $product->selling_price,
                            $product->minimum_stock,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function template(): StreamedResponse
    {
        $filename = 'product_import_template.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'category_name',
                'supplier_name',
                'name',
                'sku',
                'description',
                'purchase_price',
                'selling_price',
                'minimum_stock',
            ]);

            fputcsv($handle, [
                'Elektronik',
                'PT Sumber Jaya',
                'Laptop Kantor',
                'LPT-001',
                'Laptop untuk operasional kantor',
                '5000000',
                '6500000',
                '5',
            ]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');

        if (!$handle) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $expectedHeader = [
            'category_name',
            'supplier_name',
            'name',
            'sku',
            'description',
            'purchase_price',
            'selling_price',
            'minimum_stock',
        ];

        $header = fgetcsv($handle);

        if (!$header) {
            fclose($handle);
            return back()->with('error', 'File CSV kosong.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map(fn ($item) => trim((string) $item), $header);

        if ($header !== $expectedHeader) {
            fclose($handle);
            return back()->with('error', 'Format header CSV tidak sesuai template.');
        }

        $inserted = 0;
        $updated = 0;
        $errors = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if ($this->isRowEmpty($row)) {
                continue;
            }

            $row = array_pad($row, count($expectedHeader), null);
            $data = array_combine($expectedHeader, $row);

            $categoryName = trim((string) $data['category_name']);
            $supplierName = trim((string) $data['supplier_name']);
            $name = trim((string) $data['name']);
            $sku = trim((string) $data['sku']);
            $description = trim((string) $data['description']);
            $purchasePrice = trim((string) $data['purchase_price']);
            $sellingPrice = trim((string) $data['selling_price']);
            $minimumStock = trim((string) $data['minimum_stock']);

            if ($categoryName === '' || $supplierName === '' || $name === '' || $sku === '') {
                $errors[] = 'Baris ' . $rowNumber . ': category_name, supplier_name, name, dan sku wajib diisi.';
                continue;
            }

            if (!is_numeric($purchasePrice) || !is_numeric($sellingPrice) || !is_numeric($minimumStock)) {
                $errors[] = 'Baris ' . $rowNumber . ': purchase_price, selling_price, dan minimum_stock harus berupa angka.';
                continue;
            }

            $category = Category::where('name', $categoryName)->first();
            $supplier = Supplier::where('name', $supplierName)->first();

            if (!$category) {
                $errors[] = 'Baris ' . $rowNumber . ': kategori "' . $categoryName . '" tidak ditemukan.';
                continue;
            }

            if (!$supplier) {
                $errors[] = 'Baris ' . $rowNumber . ': supplier "' . $supplierName . '" tidak ditemukan.';
                continue;
            }

            $payload = [
                'category_id' => $category->id,
                'supplier_id' => $supplier->id,
                'name' => $name,
                'sku' => $sku,
                'description' => $description,
                'purchase_price' => (float) $purchasePrice,
                'selling_price' => (float) $sellingPrice,
                'minimum_stock' => (int) $minimumStock,
            ];

            $existing = Product::where('sku', $sku)->first();

            if ($existing) {
                $existing->update($payload);
                $updated++;
            } else {
                $payload['image'] = null;
                Product::create($payload);
                $inserted++;
            }
        }

        fclose($handle);

        ActivityLogService::log(
            'Import Produk',
            'Import produk selesai. Ditambahkan: ' . $inserted . ', diupdate: ' . $updated . ', error: ' . count($errors)
        );

        return redirect()->route('products.index')
            ->with('success', 'Import selesai. Ditambahkan: ' . $inserted . ', diupdate: ' . $updated . '.')
            ->with('import_errors', $errors);
    }

    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }
}