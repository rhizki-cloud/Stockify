<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOpname;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogService;

class StockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::with(['product', 'user'])
            ->orderByDesc('opname_date')
            ->orderByDesc('id')
            ->get();

        return view('stock_opnames.index', compact('opnames'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $stockMap = $this->getStockMap();

        return view('stock_opnames.create', compact('products', 'stockMap'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'physical_stock' => 'required|integer|min:0',
            'opname_date' => 'required|date',
            'note' => 'nullable',
        ]);

        $opnameId = null;
        $difference = 0;

        DB::transaction(function () use ($request, &$opnameId, &$difference) {
            $systemStock = $this->getCurrentStock($request->product_id);
            $physicalStock = (int) $request->physical_stock;
            $difference = $physicalStock - $systemStock;

            $opname = StockOpname::create([
                'product_id' => $request->product_id,
                'user_id' => auth()->id(),
                'system_stock' => $systemStock,
                'physical_stock' => $physicalStock,
                'difference' => $difference,
                'note' => $request->note,
                'opname_date' => $request->opname_date,
            ]);

            $opnameId = $opname->id;

            if ($difference !== 0) {
                StockTransaction::create([
                    'product_id' => $request->product_id,
                    'user_id' => auth()->id(),
                    'type' => $difference > 0 ? 'in' : 'out',
                    'quantity' => abs($difference),
                    'date' => $request->opname_date,
                    'status' => 'completed',
                    'notes' => 'Penyesuaian stock opname #' . $opname->id . ($request->note ? ' - ' . $request->note : ''),
                ]);
            }
        });

        ActivityLogService::log(
            'Stock Opname',
            'Melakukan stock opname untuk produk ID ' . $request->product_id .
            ' | stok fisik: ' . $request->physical_stock .
            ' | selisih: ' . $difference .
            ' | opname ID: ' . $opnameId
        );

        return redirect()->route('stock-opnames.index')
            ->with('success', 'Stock opname berhasil disimpan.');
    }

    public function show($id)
    {
        $opname = StockOpname::with(['product', 'user'])->findOrFail($id);

        return view('stock_opnames.show', compact('opname'));
    }

    private function getCurrentStock($productId)
    {
        $stock = StockTransaction::where('product_id', $productId)
            ->selectRaw("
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

    private function getStockMap()
    {
        return StockTransaction::select(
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