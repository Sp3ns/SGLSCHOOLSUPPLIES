@extends('layouts.app')
@section('title', 'Stock Group Details')
@section('page-title', 'Stock Transaction Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stocks.index') }}">Stock Logs</a></li>
    <li class="breadcrumb-item active">{{ $stockGroup->reference }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        {{-- Group summary card --}}
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    @if($stockGroup->type === 'in')
                        <span class="badge badge-stock-ok fs-6"><i class="bi bi-arrow-down-circle me-1"></i>STOCK IN</span>
                    @else
                        <span class="badge badge-stock-out fs-6"><i class="bi bi-arrow-up-circle me-1"></i>STOCK OUT</span>
                    @endif
                    <span class="ms-2 fw-semibold">{{ $stockGroup->reference }}</span>
                </div>
                <a href="{{ route('stocks.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Back to Logs
                </a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="text-muted small">Date</div>
                        <div class="fw-semibold">{{ $stockGroup->date->format('M d, Y') }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small">Performed By</div>
                        <div class="fw-semibold">{{ $stockGroup->employee->name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small">Supplier</div>
                        <div class="fw-semibold">{{ $stockGroup->supplier->name ?? '—' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small">Products</div>
                        <div class="fw-semibold">{{ $stockGroup->stocks->count() }} item(s)</div>
                    </div>
                    @if($stockGroup->notes)
                    <div class="col-12">
                        <div class="text-muted small">Notes</div>
                        <div>{{ $stockGroup->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Line items --}}
        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-list-ul me-2"></i>Line Items</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Stock Before</th>
                                <th>Stock After</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stockGroup->stocks as $i => $stock)
                            <tr>
                                <td class="text-muted">{{ $i + 1 }}</td>
                                <td class="fw-500">{{ $stock->product->name ?? 'N/A' }}</td>
                                <td class="fw-semibold {{ $stockGroup->type === 'in' ? 'text-success' : 'text-danger' }}">
                                    {{ $stockGroup->type === 'in' ? '+' : '-' }}{{ $stock->quantity }}
                                </td>
                                <td class="text-muted">{{ $stock->stock_before }}</td>
                                <td class="fw-500">{{ $stock->stock_after }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td></td>
                                <td class="fw-bold">Total</td>
                                <td class="fw-bold {{ $stockGroup->type === 'in' ? 'text-success' : 'text-danger' }}">
                                    {{ $stockGroup->type === 'in' ? '+' : '-' }}{{ $stockGroup->stocks->sum('quantity') }}
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
