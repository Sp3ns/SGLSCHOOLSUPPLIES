<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * StockOutController - Independent module for manual Stock-Out operations.
 * Handles removing inventory for damaged, lost, expired items, etc.
 * POS stock-out remains automatic — this is for manual adjustments only.
 */
class StockOutController extends Controller
{
    /**
     * Valid reasons for manual stock-out.
     */
    public const REASONS = ['Damaged', 'Lost', 'Expired', 'Returned', 'Other'];

    /**
     * Show the Stock-Out page: form at top, history table below.
     */
    public function index(Request $request)
    {
        $query = Stock::with(['product', 'employee', 'stockGroup'])
            ->where('type', 'out');

        // Filter by product
        if ($productId = $request->input('product_id')) {
            $query->where('product_id', $productId);
        }

        // Filter by reason
        if ($reason = $request->input('reason')) {
            $query->where('reason', $reason);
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
        $reasons = self::REASONS;

        return view('stock-out.index', compact('stocks', 'products', 'reasons'));
    }

    /**
     * Process Stock Out - Remove inventory for multiple products in one transaction.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reason'             => 'required|string|in:' . implode(',', self::REASONS),
            'date'               => 'required|date',
            'notes'              => 'nullable|string|max:500',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        // Pre-validate stock levels for all items before committing
        foreach ($validated['items'] as $item) {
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
                    'reason'         => $validated['reason'],
                    'notes'          => $validated['notes'] ?? null,
                    'date'           => $validated['date'],
                ]);
            }
        });

        return redirect()->route('stock-out.index')
            ->with('success', 'Stock Out recorded successfully! Products have been updated.');
    }

    /**
     * Show a specific stock group and its line items.
     */
    public function showGroup(StockGroup $stockGroup)
    {
        $stockGroup->load(['stocks.product', 'employee']);
        return view('stock-out.show_group', compact('stockGroup'));
    }
}
