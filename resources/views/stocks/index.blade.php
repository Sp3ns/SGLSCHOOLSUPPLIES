@extends('layouts.app')
@section('title', 'Inventory Logs')
@section('page-title', 'Stock Movement History')
@section('breadcrumb')<li class="breadcrumb-item active">Stock Logs</li>@endsection
@section('page-actions')
    <a href="{{ route('stocks.in') }}" class="btn btn-accent btn-sm me-1"><i class="bi bi-plus-circle me-1"></i>Stock In</a>
    <a href="{{ route('stocks.out') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-dash-circle me-1"></i>Stock Out</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form class="d-flex gap-2 flex-wrap" method="GET">
            <select name="type" class="form-select form-select-sm" style="width:120px">
                <option value="">All Types</option>
                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Stock In</option>
                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Stock Out</option>
            </select>
            <select name="product_id" class="form-select form-select-sm" style="width:180px">
                <option value="">All Products</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
            <input type="text" name="reference" class="form-control form-control-sm" value="{{ request('reference') }}" style="width:170px" placeholder="Reference #">
            <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}" style="width:140px" placeholder="From">
            <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}" style="width:140px" placeholder="To">
            <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i></button>
            @if(request()->hasAny(['type','product_id','from','to','reference']))
                <a href="{{ route('stocks.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Reference</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>Before</th>
                        <th>After</th>
                        <th>Supplier</th>
                        <th>By</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $s)
                    <tr>
                        <td class="small">{{ $s->date->format('M d, Y') }}</td>
                        <td class="small">
                            @if($s->stockGroup)
                                <a href="{{ route('stocks.group.show', $s->stockGroup) }}" class="text-decoration-none fw-500">
                                    {{ $s->stockGroup->reference }}
                                </a>
                            @else
                                <span class="text-muted">{{ $s->reference ?? '—' }}</span>
                            @endif
                        </td>
                        <td class="fw-500">{{ $s->product->name ?? 'N/A' }}</td>
                        <td>
                            @if($s->type === 'in')
                                <span class="badge badge-stock-ok"><i class="bi bi-arrow-down-circle me-1"></i>IN</span>
                            @else
                                <span class="badge badge-stock-out"><i class="bi bi-arrow-up-circle me-1"></i>OUT</span>
                            @endif
                        </td>
                        <td class="fw-semibold {{ $s->type === 'in' ? 'text-success' : 'text-danger' }}">
                            {{ $s->type === 'in' ? '+' : '-' }}{{ $s->quantity }}
                        </td>
                        <td class="text-muted">{{ $s->stock_before }}</td>
                        <td class="fw-500">{{ $s->stock_after }}</td>
                        <td class="small">{{ $s->supplier->name ?? '—' }}</td>
                        <td class="small">{{ $s->employee->name ?? 'N/A' }}</td>
                        <td class="small text-muted">{{ Str::limit($s->notes, 30) ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4"><i class="bi bi-archive d-block mb-1 fs-4"></i>No stock movements yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stocks->hasPages())<div class="card-footer">{{ $stocks->links() }}</div>@endif
</div>
@endsection
