@extends('layouts.app')

@section('title', 'Receipt')
@section('page-title', 'Transaction Receipt')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pos.history') }}">Transactions</a></li>
    <li class="breadcrumb-item active">Receipt</li>
@endsection

@section('page-actions')
    <button class="btn btn-primary btn-sm" onclick="window.print()">
        <i class="bi bi-printer me-1"></i>Print Receipt
    </button>
    <a href="{{ route('pos.index') }}" class="btn btn-accent btn-sm">
        <i class="bi bi-plus-lg me-1"></i>New Sale
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="receipt-paper">
            <!-- Store Header -->
            <div class="receipt-header">
                <h5 class="fw-bold mb-1">{{ $storeName }}</h5>
                @if($storeAddress)
                    <small class="d-block text-muted">{{ $storeAddress }}</small>
                @endif
                @if($storePhone)
                    <small class="d-block text-muted">{{ $storePhone }}</small>
                @endif
            </div>

            <hr class="receipt-divider">

            <!-- Receipt Info -->
            <div class="d-flex justify-content-between small mb-1">
                <span>Receipt #:</span>
                <strong>{{ $transaction->receipt_number }}</strong>
            </div>
            <div class="d-flex justify-content-between small mb-1">
                <span>Date:</span>
                <span>{{ $transaction->created_at->format('M d, Y') }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-1">
                <span>Time:</span>
                <span>{{ $transaction->created_at->format('h:i A') }}</span>
            </div>
            <div class="d-flex justify-content-between small">
                <span>Cashier:</span>
                <span>{{ $transaction->Employee ? $transaction->Employee->FName . ' ' . $transaction->Employee->LName : 'Cashier' }}</span>
            </div>

            <hr class="receipt-divider">

            <!-- Items -->
            <table class="w-100 small">
                <thead>
                    <tr>
                        <th class="text-start">Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">₱{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end">₱{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <hr class="receipt-divider">

            <!-- Totals -->
            <div class="d-flex justify-content-between small">
                <span>Subtotal:</span>
                <span>₱{{ number_format($transaction->subtotal, 2) }}</span>
            </div>
            @if($transaction->tax_amount > 0)
            <div class="d-flex justify-content-between small">
                <span>Tax ({{ $transaction->tax_rate }}%):</span>
                <span>₱{{ number_format($transaction->tax_amount, 2) }}</span>
            </div>
            @endif
            <div class="d-flex justify-content-between fw-bold mt-1" style="font-size:1.1rem">
                <span>TOTAL:</span>
                <span>₱{{ number_format($transaction->total, 2) }}</span>
            </div>

            <hr class="receipt-divider">

            <div class="d-flex justify-content-between small">
                <span>Amount Paid:</span>
                <span>₱{{ number_format($transaction->amount_paid, 2) }}</span>
            </div>
            <div class="d-flex justify-content-between small fw-bold">
                <span>Change:</span>
                <span>₱{{ number_format($transaction->change, 2) }}</span>
            </div>

            <hr class="receipt-divider">

            <!-- Footer -->
            <div class="text-center small text-muted mt-2">
                <p class="mb-0">{{ \App\Models\Setting::getValue('receipt_footer', 'Thank you for your purchase!') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
