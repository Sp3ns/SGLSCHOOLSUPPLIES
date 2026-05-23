@extends('layouts.app')
@section('title', 'Best Selling Products')
@section('page-title', 'Best Selling Products')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
<li class="breadcrumb-item active">Best Selling Products</li>
@endsection

@section('content')

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-trophy text-warning me-1"></i>Top Product</p>
                <h4 class="text-warning mb-0">{{ $products->first()->product_name ?? 'N/A' }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-boxes text-dark me-1"></i>Total Units Sold</p>
                <h4 class="text-dark mb-0">{{ number_format($products->sum('total_qty_sold')) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-cash-stack text-success me-1"></i>Total Revenue</p>
                <h4 class="text-success mb-0">₱{{ number_format($products->sum('total_revenue'), 2) }}</h4>
            </div>
        </div>
    </div>
</div>

{{-- Data Table --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-trophy me-2 text-warning"></i>Top 10 Best Selling Products</span>
        <span class="badge bg-warning text-dark">Top {{ $products->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Product Name</th>
                        <th class="text-center">Total Qty Sold</th>
                        <th class="text-end">Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $i => $product)
                    <tr>
                        <td>
                            @if($i === 0)
                                <span class="badge bg-warning text-dark"><i class="bi bi-trophy-fill me-1"></i>1</span>
                            @elseif($i === 1)
                                <span class="badge bg-secondary">2</span>
                            @elseif($i === 2)
                                <span class="badge bg-danger">3</span>
                            @else
                                <span class="badge bg-primary">{{ $i + 1 }}</span>
                            @endif
                        </td>
                        <td class="fw-500">{{ $product->product_name }}</td>
                        <td class="text-center fw-semibold">{{ number_format($product->total_qty_sold) }}</td>
                        <td class="text-end fw-semibold text-primary">₱{{ number_format($product->total_revenue, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="bi bi-bag-x text-muted fs-1 d-block mb-2"></i>
                            <p class="text-muted mb-0">No sales data yet. Products will appear here once transactions are processed.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($products->count() > 0)
                <tfoot>
                    <tr class="table-light fw-semibold">
                        <td colspan="2" class="text-end">Totals:</td>
                        <td class="text-center">{{ number_format($products->sum('total_qty_sold')) }}</td>
                        <td class="text-end text-primary">₱{{ number_format($products->sum('total_revenue'), 2) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

@endsection
