@extends('layouts.app')
@section('title', 'Low Stock Products')
@section('page-title', 'Low Stock Products')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
<li class="breadcrumb-item active">Low Stock Products</li>
@endsection

@section('content')

{{-- Summary Card --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Low Stock Items</p>
                <h4 class="text-warning mb-0">{{ $products->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-x-circle text-danger me-1"></i>Out of Stock</p>
                <h4 class="text-danger mb-0">{{ $products->where('stock', '<=', 0)->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-arrow-down-circle text-info me-1"></i>Lowest Stock</p>
                <h4 class="text-info mb-0">{{ $products->min('stock') ?? 'N/A' }}</h4>
            </div>
        </div>
    </div>
</div>

{{-- Data Table --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Products with Stock ≤ 10</span>
        <span class="badge bg-warning text-dark">{{ $products->count() }} items</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th class="text-center">Current Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $i => $product)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-500">{{ $product->product_name }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $product->category_name }}</span></td>
                        <td class="text-center fw-semibold">{{ $product->stock }}</td>
                        <td>
                            @if($product->stock <= 0)
                                <span class="badge badge-stock-out">Out of Stock</span>
                            @elseif($product->stock <= 5)
                                <span class="badge badge-stock-low">Critical</span>
                            @else
                                <span class="badge bg-warning text-dark">Low</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-check-circle text-success fs-1 d-block mb-2"></i>
                            <p class="text-muted mb-0">All products are well stocked! No items below the threshold.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
