<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * POSController - Point of Sale system.
 * Handles the POS interface, cart, checkout, and receipt.
 */
class POSController extends Controller
{
    /**
     * Show the POS interface.
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $categoryId = $request->input('category');

        $query = Product::active()->where('stock', '>', 0)->with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();
        $taxRate = (float) Setting::getValue('tax_rate', 0);

        return view('pos.index', compact('products', 'categories', 'taxRate', 'search'));
    }

    /**
     * Process checkout - Save the transaction and deduct stock.
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'cart'        => 'required|array|min:1',
            'cart.*.id'   => 'required|exists:products,id',
            'cart.*.qty'  => 'required|integer|min:1',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        $cart = $validated['cart'];
        $amountPaid = $validated['amount_paid'];
        $taxRate = (float) Setting::getValue('tax_rate', 0);

        // Calculate totals
        $subtotal = 0;
        $cartItems = [];

        foreach ($cart as $item) {
            $product = Product::findOrFail($item['id']);

            // Check stock availability
            if ($product->stock < $item['qty']) {
                return back()->with('error', "Insufficient stock for {$product->name}. Only {$product->stock} available.");
            }

            $itemSubtotal = $product->price * $item['qty'];
            $subtotal += $itemSubtotal;

            $cartItems[] = [
                'product'  => $product,
                'quantity' => $item['qty'],
                'subtotal' => $itemSubtotal,
            ];
        }

        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $total = $subtotal + $taxAmount;

        // Check if amount paid is sufficient  
        if ($amountPaid < $total) {
            return back()->with('error', 'Insufficient payment amount.');
        }

        $change = $amountPaid - $total;

        // Save transaction within a DB transaction
        $transaction = DB::transaction(function () use ($cartItems, $subtotal, $taxRate, $taxAmount, $total, $amountPaid, $change) {
            // Create the transaction record
            $transaction = Transaction::create([
                'receipt_number' => Transaction::generateReceiptNumber(),
                'employee_id'        => Auth::id(),
                'subtotal'       => $subtotal,
                'tax_rate'       => $taxRate,
                'tax_amount'     => $taxAmount,
                'total'          => $total,
                'amount_paid'    => $amountPaid,
                'change'         => $change,
                'payment_method' => 'cash',
            ]);

            // Create line items and deduct stock
            foreach ($cartItems as $ci) {
                $product = $ci['product'];

                // Save transaction item
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'product_name'   => $product->name,
                    'quantity'       => $ci['quantity'],
                    'unit_price'     => $product->price,
                    'subtotal'       => $ci['subtotal'],
                ]);

                // Create stock out log
                $stockBefore = $product->stock;
                $product->decrement('stock', $ci['quantity']);

                Stock::create([
                    'product_id'   => $product->id,
                    'employee_id'      => Auth::id(),
                    'type'         => 'out',
                    'quantity'     => $ci['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockBefore - $ci['quantity'],
                    'reference'    => $transaction->receipt_number,
                    'notes'        => 'POS Sale',
                    'date'         => now()->toDateString(),
                ]);
            }

            return $transaction;
        });

        // Redirect to receipt page
        return redirect()->route('pos.receipt', $transaction->id)
            ->with('success', 'Transaction completed successfully!');
    }

    /**
     * Show the receipt for a completed transaction.
     */
    public function receipt($id)
    {
        $transaction = Transaction::with(['items.product', 'employee'])->findOrFail($id);
        $storeName = Setting::getValue('store_name', 'SGL School Supplies');
        $storeAddress = Setting::getValue('store_address', '');
        $storePhone = Setting::getValue('store_phone', '');

        return view('pos.receipt', compact('transaction', 'storeName', 'storeAddress', 'storePhone'));
    }

    /**
     * Show transaction history.
     */
    public function history(Request $request)
    {
        $query = Transaction::with('employee');

        // Filter by date
        if ($date = $request->input('date')) {
            $query->whereDate('created_at', $date);
        }

        // Search by receipt number
        if ($search = $request->input('search')) {
            $query->where('receipt_number', 'like', "%{$search}%");
        }

        $transactions = $query->latest()->paginate(20)->withQueryString();

        return view('pos.history', compact('transactions'));
    }

    /**
     * Show details for a specific transaction.
     */
    public function show($id)
    {
        $transaction = Transaction::with(['items.product', 'employee'])->findOrFail($id);
        return view('pos.show', compact('transaction'));
    }
}
