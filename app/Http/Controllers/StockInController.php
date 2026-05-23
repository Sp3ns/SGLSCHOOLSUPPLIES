<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockGroup;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * StockInController - Independent module for Stock-In operations.
 * Handles adding inventory for one or multiple products per transaction.
 */
class StockInController extends Controller
{
    /**
     * Show the Stock-In page: form at top, history table below.
     */
    public function index(Request $request)
    {
        $query = Stock::with(['product', 'employee', 'supplier', 'stockGroup'])
            ->where('type', 'in');

        // Filter by product
        if ($productId = $request->input('product_id')) {
            $query->where('product_id', $productId);
        }

        // Filter by reference
        if ($reference = $request->input('reference')) {
            $query->whereHas('stockGroup', function ($q) use ($reference) {
                $q->where('reference', 'like', "%{$reference}%");
            });
        }

        // Filter by date range
        if ($from = $request->input('from')) {
            $query->whereDate('date', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('date', '<=', $to);
        }

        $stocks = $query->latest()->paginate(15)->withQueryString();
        $products = Product::active()->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('stock-in.index', compact('stocks', 'products', 'suppliers'));
    }

    /**
     * Process Stock In - Add inventory for multiple products in one transaction.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id'        => 'nullable|exists:suppliers,id',
            'date'               => 'required|date',
            'notes'              => 'nullable|string|max:500',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            // Create the stock group
            $group = StockGroup::create([
                'employee_id' => Auth::id(),
                'supplier_id' => $validated['supplier_id'] ?? null,
                'type'        => 'in',
                'reference'   => StockGroup::generateReference('in'),
                'notes'       => $validated['notes'] ?? null,
                'date'        => $validated['date'],
            ]);

            // Process each line item
            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $stockBefore = $product->stock;

                // Update product stock
                $product->increment('stock', $item['quantity']);

                // Create stock log entry linked to the group
                Stock::create([
                    'stock_group_id' => $group->id,
                    'product_id'     => $product->id,
                    'employee_id'    => Auth::id(),
                    'supplier_id'    => $validated['supplier_id'] ?? null,
                    'type'           => 'in',
                    'quantity'       => $item['quantity'],
                    'stock_before'   => $stockBefore,
                    'stock_after'    => $stockBefore + $item['quantity'],
                    'reference'      => $group->reference,
                    'notes'          => $validated['notes'] ?? null,
                    'date'           => $validated['date'],
                ]);
            }
        });

        return redirect()->route('stock-in.index')
            ->with('success', 'Stock In recorded successfully! Products have been updated.');
    }

    /**
     * Show a specific stock group and its line items.
     */
    public function showGroup(StockGroup $stockGroup)
    {
        $stockGroup->load(['stocks.product', 'employee', 'supplier']);
        return view('stock-in.show_group', compact('stockGroup'));
    }
}
