@extends('layouts.app')

@section('title', 'Transaction History')
@section('page-title', 'Transaction History')
@section('breadcrumb')
    <li class="breadcrumb-item active">Transactions</li>
@endsection

@section('page-actions')
    <a href="{{ route('pos.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>New Sale
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-clock-history me-2"></i>All Transactions</span>
        <!-- Filters -->
        <form class="d-flex gap-2" method="GET">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search receipt #..." value="{{ request('search') }}" style="width:180px">
            <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}" style="width:160px">
            <button class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
            @if(request()->hasAny(['search', 'date']))
                <a href="{{ route('pos.history') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Receipt #</th>
                        <th>Cashier</th>
                        <th>Items</th>
                        <th>Subtotal</th>
                        <th>Tax</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Change</th>
                        <th>Date/Time</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                    <tr>
                        <td><span class="fw-semibold text-primary">{{ $t->receipt_number }}</span></td>
                        <td>{{ $t->Employee ? $t->Employee->FName . ' ' . $t->Employee->LName : 'Cashier' }}</td>
                        <td><span class="badge bg-secondary">{{ $t->items()->count() }}</span></td>
                        <td>₱{{ number_format($t->subtotal, 2) }}</td>
                        <td>₱{{ number_format($t->tax_amount, 2) }}</td>
                        <td class="fw-semibold">₱{{ number_format($t->total, 2) }}</td>
                        <td>₱{{ number_format($t->amount_paid, 2) }}</td>
                        <td>₱{{ number_format($t->change, 2) }}</td>
                        <td class="text-muted small">{{ $t->created_at->format('M d, Y h:i A') }}</td>
                        <td>
                            <a href="{{ route('pos.receipt', $t->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="View Receipt">
                                <i class="bi bi-receipt"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            <i class="bi bi-inbox d-block mb-1 fs-4"></i>No transactions found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
