@extends('layouts.app')

@section('title', 'Transaction Details')
@section('page-title', 'Transaction Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pos.history') }}">Transactions</a></li>
    <li class="breadcrumb-item active">{{ $transaction->receipt_number }}</li>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-list-ul me-2"></i>Items</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($transaction->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>₱{{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="fw-semibold">₱{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Summary</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Receipt #</span><strong>{{ $transaction->receipt_number }}</strong></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Cashier</span><span>{{ $transaction->user->name ?? 'N/A' }}</span></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Date</span><span>{{ $transaction->created_at->format('M d, Y h:i A') }}</span></div>
                <hr>
                <div class="d-flex justify-content-between mb-1"><span>Subtotal</span><span>₱{{ number_format($transaction->subtotal, 2) }}</span></div>
                <div class="d-flex justify-content-between mb-1"><span>Tax</span><span>₱{{ number_format($transaction->tax_amount, 2) }}</span></div>
                <div class="d-flex justify-content-between fw-bold fs-5 text-primary"><span>Total</span><span>₱{{ number_format($transaction->total, 2) }}</span></div>
                <hr>
                <div class="d-flex justify-content-between mb-1"><span>Paid</span><span>₱{{ number_format($transaction->amount_paid, 2) }}</span></div>
                <div class="d-flex justify-content-between"><span>Change</span><span>₱{{ number_format($transaction->change, 2) }}</span></div>
            </div>
            <div class="card-footer">
                <a href="{{ route('pos.receipt', $transaction->id) }}" class="btn btn-primary btn-sm w-100"><i class="bi bi-printer me-1"></i>Print Receipt</a>
            </div>
        </div>
    </div>
</div>
@endsection
