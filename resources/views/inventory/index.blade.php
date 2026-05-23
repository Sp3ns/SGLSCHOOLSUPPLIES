@extends('layouts.app')

@section('title', 'Products')
@section('page-title', 'Product Inventory')
@section('breadcrumb')
    <li class="breadcrumb-item active">Products</li>
@endsection

@section('page-actions')
    <a href="{{ route('inventory.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Product</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form class="d-flex gap-2 flex-wrap" method="GET">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search products..." value="{{ request('search') }}" style="width:200px">
            <select name="category" class="form-select form-select-sm" style="width:160px">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="stock_status" class="form-select form-select-sm" style="width:140px">
                <option value="">All Stock</option>
                <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock</option>
                <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
            <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
            @if(request()->hasAny(['search','category','stock_status']))
                <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Cost</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <div class="fw-500">{{ $product->name }}</div>
                            @if($product->barcode)
                                <small class="text-muted">{{ $product->barcode }}</small>
                            @endif
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $product->category->name ?? 'N/A' }}</span></td>
                        <td class="fw-semibold">₱{{ number_format($product->price, 2) }}</td>
                        <td class="text-muted">₱{{ number_format($product->cost_price, 2) }}</td>
                        <td>
                            <span class="fw-semibold {{ $product->stock <= 0 ? 'text-danger' : ($product->isLowStock() ? 'text-warning' : 'text-success') }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            @if($product->stock <= 0)
                                <span class="badge badge-stock-out">Out of Stock</span>
                            @elseif($product->isLowStock())
                                <span class="badge badge-stock-low">Low Stock</span>
                            @else
                                <span class="badge badge-stock-ok">In Stock</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('inventory.edit', $product) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('inventory.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger py-0 px-2" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4"><i class="bi bi-inbox d-block mb-1 fs-4"></i>No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
    <div class="card-footer">{{ $products->links() }}</div>
    @endif
</div>
@endsection
