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
 * StockController - Manages Stock In and Stock Out operations.
 * Supports multi-product transactions grouped under a single reference.
 */
class StockController extends Controller
{
    /**
     * Show inventory logs (stock movement history).
     */
    public function index(Request $request)
    {
        $query = Stock::with(['product', 'employee', 'supplier', 'stockGroup']);

        // Filter by type
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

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

        $stocks = $query->latest()->paginate(20)->withQueryString();
        $products = Product::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('stocks.index', compact('stocks', 'products', 'suppliers'));
    }

    /**
     * Show Stock In form (multi-product).
     */
    public function createIn()
    {
        $products = Product::active()->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        return view('stocks.stock_in', compact('products', 'suppliers'));
    }

    /**
     * Process Stock In - Add inventory for multiple products in one transaction.
     */
    public function storeIn(Request $request)
    {
        $validated = $request->validate([
            'supplier_id'      => 'nullable|exists:suppliers,id',
            'date'             => 'required|date',
            'notes'            => 'nullable|string|max:500',
            'items'            => 'required|array|min:1',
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

        return redirect()->route('stocks.index')
            ->with('success', 'Stock added successfully!');
    }

    /**
     * Show Stock Out form (multi-product, manual stock out — not via POS).
     */
    public function createOut()
    {
        $products = Product::active()->where('stock', '>', 0)->orderBy('name')->get();
        return view('stocks.stock_out', compact('products'));
    }

    /**
     * Process Stock Out - Remove inventory for multiple products in one transaction.
     */
    public function storeOut(Request $request)
    {
        $validated = $request->validate([
            'date'               => 'required|date',
            'notes'              => 'nullable|string|max:500',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        // Pre-validate stock levels for all items before committing
        foreach ($validated['items'] as $index => $item) {
            $product = Product::findOrFail($item['product_id']);
            if ($product->stock < $item['quantity']) {
                return back()
                    ->with('error', "Insufficient stock for {$product->name}. Only {$product->stock} available.")
                    ->withInput();
            }
        }

        DB::transaction(function () use ($validated) {
            // Create the stock group
            $group = StockGroup::create([
                'employee_id' => Auth::id(),
                'supplier_id' => null,
                'type'        => 'out',
                'reference'   => StockGroup::generateReference('out'),
                'notes'       => $validated['notes'] ?? null,
                'date'        => $validated['date'],
            ]);

            // Process each line item
            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $stockBefore = $product->stock;

                // Decrease product stock
                $product->decrement('stock', $item['quantity']);

                // Create stock log entry linked to the group
                Stock::create([
                    'stock_group_id' => $group->id,
                    'product_id'     => $product->id,
                    'employee_id'    => Auth::id(),
                    'type'           => 'out',
                    'quantity'       => $item['quantity'],
                    'stock_before'   => $stockBefore,
                    'stock_after'    => $stockBefore - $item['quantity'],
                    'reference'      => $group->reference,
                    'notes'          => $validated['notes'] ?? null,
                    'date'           => $validated['date'],
                ]);
            }
        });

        return redirect()->route('stocks.index')
            ->with('success', 'Stock removed successfully!');
    }

    /**
     * Show a specific stock group and its line items.
     */
    public function showGroup(StockGroup $stockGroup)
    {
        $stockGroup->load(['stocks.product', 'employee', 'supplier']);
        return view('stocks.show_group', compact('stockGroup'));
    }
}
