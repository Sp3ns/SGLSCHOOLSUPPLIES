@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')
@section('breadcrumb')<li class="breadcrumb-item active">Reports</li>@endsection

@section('content')

<!-- Report Type Filter -->
<div class="report-filter-card mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Report Type</label>
            <select name="type" class="form-select" onchange="toggleDateFields(this.value)">
                <option value="daily" {{ $reportType == 'daily' ? 'selected' : '' }}>Daily Sales</option>
                <option value="monthly" {{ $reportType == 'monthly' ? 'selected' : '' }}>Monthly Sales</option>
                <option value="best_sellers" {{ $reportType == 'best_sellers' ? 'selected' : '' }}>Best Sellers</option>
                <option value="inventory" {{ $reportType == 'inventory' ? 'selected' : '' }}>Inventory Status</option>
            </select>
        </div>
        <div class="col-md-3" id="dateField">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ $date }}">
        </div>
        <div class="col-md-3" id="monthField" style="display:none;">
            <label class="form-label">Month</label>
            <input type="month" name="month" class="form-control" value="{{ $month }}">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Generate Report</button>
        </div>
    </form>
</div>

<!-- ── Daily Sales Report ──────────────────────────────────────────── -->
@if($reportType === 'daily')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><p class="stat-label">Total Sales</p><h4 class="text-primary mb-0">₱{{ number_format($totalSales ?? 0, 2) }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><p class="stat-label">Transactions</p><h4 class="text-dark mb-0">{{ $transactionCount ?? 0 }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><p class="stat-label">Items Sold</p><h4 class="text-dark mb-0">{{ $itemsSold ?? 0 }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><p class="stat-label">Total Tax</p><h4 class="text-dark mb-0">₱{{ number_format($totalTax ?? 0, 2) }}</h4></div></div></div>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-list-ul me-2"></i>Transactions for {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Receipt #</th><th>Cashier</th><th>Items</th><th>Subtotal</th><th>Tax</th><th>Total</th><th>Time</th></tr></thead>
                <tbody>
                    @forelse($transactions ?? [] as $t)
                    <tr>
                        <td><a href="{{ route('pos.receipt', $t->id) }}" class="fw-semibold text-primary">{{ $t->receipt_number }}</a></td>
                        <td>{{ $t->user->name ?? 'N/A' }}</td>
                        <td>{{ $t->items->count() }}</td>
                        <td>₱{{ number_format($t->subtotal, 2) }}</td>
                        <td>₱{{ number_format($t->tax_amount, 2) }}</td>
                        <td class="fw-semibold">₱{{ number_format($t->total, 2) }}</td>
                        <td class="small text-muted">{{ $t->created_at->format('h:i A') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No transactions for this date.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- ── Monthly Sales Report ────────────────────────────────────────── -->
@if($reportType === 'monthly')
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body text-center"><p class="stat-label">Monthly Total</p><h4 class="text-primary mb-0">₱{{ number_format($totalSales ?? 0, 2) }}</h4></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body text-center"><p class="stat-label">Transactions</p><h4 class="text-dark mb-0">{{ $transactionCount ?? 0 }}</h4></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body text-center"><p class="stat-label">Total Tax</p><h4 class="text-dark mb-0">₱{{ number_format($totalTax ?? 0, 2) }}</h4></div></div></div>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-calendar3 me-2"></i>Daily Breakdown - {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Date</th><th>Transactions</th><th>Total Sales</th></tr></thead>
                <tbody>
                    @forelse($dailyBreakdown ?? [] as $day)
                    <tr>
                        <td>{{ $day['date'] }}</td>
                        <td>{{ $day['transactions'] }}</td>
                        <td class="fw-semibold">₱{{ number_format($day['total'], 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">No sales this month.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- ── Best Sellers Report ─────────────────────────────────────────── -->
@if($reportType === 'best_sellers')
<div class="card">
    <div class="card-header"><i class="bi bi-trophy me-2 text-warning"></i>Best Selling Products - {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Rank</th><th>Product</th><th>Units Sold</th><th>Revenue</th></tr></thead>
                <tbody>
                    @forelse($bestSellers ?? [] as $i => $item)
                    <tr>
                        <td><span class="badge bg-primary">{{ $i + 1 }}</span></td>
                        <td class="fw-500">{{ $item->product_name }}</td>
                        <td>{{ $item->total_qty }}</td>
                        <td class="fw-semibold text-primary">₱{{ number_format($item->total_revenue, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No sales data yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- ── Inventory Report ────────────────────────────────────────────── -->
@if($reportType === 'inventory')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><p class="stat-label">Total Retail Value</p><h4 class="text-primary mb-0">₱{{ number_format($totalValue ?? 0, 2) }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><p class="stat-label">Total Cost Value</p><h4 class="text-dark mb-0">₱{{ number_format($totalCostValue ?? 0, 2) }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><p class="stat-label">Out of Stock</p><h4 class="text-danger mb-0">{{ $outOfStock ?? 0 }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><p class="stat-label">Low Stock</p><h4 class="text-warning mb-0">{{ $lowStock ?? 0 }}</h4></div></div></div>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-box-seam me-2"></i>Product Inventory Status</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Cost</th><th>Stock</th><th>Value</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($inventoryProducts ?? [] as $p)
                    <tr>
                        <td class="fw-500">{{ $p->name }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $p->category->name ?? 'N/A' }}</span></td>
                        <td>₱{{ number_format($p->price, 2) }}</td>
                        <td class="text-muted">₱{{ number_format($p->cost_price, 2) }}</td>
                        <td class="fw-semibold">{{ $p->stock }}</td>
                        <td>₱{{ number_format($p->stock * $p->price, 2) }}</td>
                        <td>
                            @if($p->stock <= 0)<span class="badge badge-stock-out">Out</span>
                            @elseif($p->isLowStock())<span class="badge badge-stock-low">Low</span>
                            @else<span class="badge badge-stock-ok">OK</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No products in inventory.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
function toggleDateFields(type) {
    const dateField = document.getElementById('dateField');
    const monthField = document.getElementById('monthField');
    if (type === 'daily') {
        dateField.style.display = '';
        monthField.style.display = 'none';
    } else if (type === 'monthly' || type === 'best_sellers') {
        dateField.style.display = 'none';
        monthField.style.display = '';
    } else {
        dateField.style.display = 'none';
        monthField.style.display = 'none';
    }
}
// Init
toggleDateFields('{{ $reportType }}');
</script>
@endpush
