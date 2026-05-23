@extends('layouts.app')
@section('title', 'Daily Sales')
@section('page-title', 'Daily Sales')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
<li class="breadcrumb-item active">Daily Sales</li>
@endsection

@section('content')

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-calendar-check text-primary me-1"></i>Total Days</p>
                <h4 class="text-primary mb-0">{{ $sales->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-receipt text-dark me-1"></i>Total Transactions</p>
                <h4 class="text-dark mb-0">{{ number_format($sales->sum('total_transactions')) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <p class="stat-label"><i class="bi bi-cash-stack text-success me-1"></i>Grand Total Sales</p>
                <h4 class="text-success mb-0">₱{{ number_format($sales->sum('total_sales'), 2) }}</h4>
            </div>
        </div>
    </div>
</div>

{{-- Data Table --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-calendar-check me-2 text-primary"></i>Sales by Day</span>
        <span class="badge bg-primary">{{ $sales->count() }} days</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th class="text-center">Total Transactions</th>
                        <th class="text-end">Total Sales</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $i => $day)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-500">
                            <i class="bi bi-calendar3 text-muted me-1"></i>
                            {{ \Carbon\Carbon::parse($day->sale_date)->format('M d, Y (l)') }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary">{{ $day->total_transactions }}</span>
                        </td>
                        <td class="text-end fw-semibold text-primary">₱{{ number_format($day->total_sales, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="bi bi-calendar-x text-muted fs-1 d-block mb-2"></i>
                            <p class="text-muted mb-0">No sales data recorded yet. Start processing transactions in the POS!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($sales->count() > 0)
                <tfoot>
                    <tr class="table-light fw-semibold">
                        <td colspan="2" class="text-end">Totals:</td>
                        <td class="text-center">{{ number_format($sales->sum('total_transactions')) }}</td>
                        <td class="text-end text-primary">₱{{ number_format($sales->sum('total_sales'), 2) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

@endsection
