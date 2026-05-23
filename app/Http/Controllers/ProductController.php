<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * ProductController - CRUD for products (Inventory Management).
 */
class ProductController extends Controller
{
    /**
     * Display product listing with search and filters.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search by name or barcode
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }

        // Filter by stock status
        if ($request->input('stock_status') === 'low') {
            $query->lowStock();
        } elseif ($request->input('stock_status') === 'out') {
            $query->where('stock', '<=', 0);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('inventory.index', compact('products', 'categories'));
    }

    /**
     * Show form to create a new product.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('inventory.create', compact('categories'));
    }

    /**
     * Store a new product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'category_id'         => 'required|exists:categories,id',
            'price'               => 'required|numeric|min:0',
            'cost_price'          => 'nullable|numeric|min:0',
            'stock'               => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'barcode'             => 'nullable|string|unique:products,barcode',
            'description'         => 'nullable|string',
        ]);

        $validated['cost_price'] = $validated['cost_price'] ?? 0;
        $validated['low_stock_threshold'] = $validated['low_stock_threshold'] ?? 10;

        Product::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Product added successfully!');
    }

    /**
     * Show form to edit an existing product.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('inventory.edit', compact('product', 'categories'));
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'category_id'         => 'required|exists:categories,id',
            'price'               => 'required|numeric|min:0',
            'cost_price'          => 'nullable|numeric|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'barcode'             => 'nullable|string|unique:products,barcode,' . $product->id,
            'description'         => 'nullable|string',
            'is_active'           => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $product->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('inventory.index')
            ->with('success', 'Product deleted successfully!');
    }
}
