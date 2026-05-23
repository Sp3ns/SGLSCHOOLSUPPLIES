@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Overview</li>
@endsection

@section('content')
{{-- ── Stat Cards ─────────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    {{-- Today's Sales --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100 fade-in-up">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(45,137,239,.12);color:var(--primary)">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div>
                    <div class="stat-label">Today's Sales</div>
                    <div class="stat-value text-primary">₱{{ number_format($todaySales, 2) }}</div>
                </div>
            </div>
            <div class="stat-bg-shape" style="background:var(--primary)"></div>
        </div>
    </div>

    {{-- Monthly Sales --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100 fade-in-up" style="animation-delay:.05s">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(0,196,154,.12);color:var(--accent)">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <div class="stat-label">Monthly Sales</div>
                    <div class="stat-value" style="color:var(--accent)">₱{{ number_format($monthlySales, 2) }}</div>
                </div>
            </div>
            <div class="stat-bg-shape" style="background:var(--accent)"></div>
        </div>
    </div>

    {{-- Transactions Today --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100 fade-in-up" style="animation-delay:.1s">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(108,117,125,.12);color:#6c757d">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
                <div>
                    <div class="stat-label">Transactions Today</div>
                    <div class="stat-value">{{ $todayTransactions }}</div>
                </div>
            </div>
            <div class="stat-bg-shape" style="background:#6c757d"></div>
        </div>
    </div>

    {{-- Products / Low Stock --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100 fade-in-up" style="animation-delay:.15s">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(243,156,18,.12);color:var(--warning)">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="stat-label">Total Products</div>
                    <div class="stat-value">{{ $totalProducts }}</div>
                    @if($lowStockCount > 0)
                        <span class="stat-change text-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i> {{ $lowStockCount }} low stock
                        </span>
                    @endif
                </div>
            </div>
            <div class="stat-bg-shape" style="background:var(--warning)"></div>
        </div>
    </div>
</div>

{{-- ── Charts & Top Products ─────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    {{-- Sales Chart --}}
    <div class="col-lg-8">
        <div class="card h-100 fade-in-up" style="animation-delay:.2s">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-bar-chart-line me-2"></i>Sales Overview (Last 7 Days)</span>
                <span class="badge bg-primary-subtle text-primary">Weekly</span>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="280"></canvas>
            </div>
        </div>
    </div>

    {{-- Top Selling Products --}}
    <div class="col-lg-4">
        <div class="card h-100 fade-in-up" style="animation-delay:.25s">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-trophy me-2"></i>Top Selling</span>
                <span class="badge bg-accent-subtle text-accent" style="background:rgba(0,196,154,.12);color:var(--accent)">This Month</span>
            </div>
            <div class="card-body">
                @forelse($topProducts as $idx => $product)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-500 small">
                                <span class="text-muted me-1">{{ $idx + 1 }}.</span>{{ $product['name'] }}
                            </span>
                            <span class="badge bg-primary-subtle text-primary">{{ $product['sales'] }} sold</span>
                        </div>
                        <div class="progress" style="height:6px;border-radius:3px;">
                            <div class="progress-bar" role="progressbar"
                                 style="width:{{ $product['pct'] }}%;background:linear-gradient(90deg,var(--primary),var(--accent));border-radius:3px;"
                                 aria-valuenow="{{ $product['pct'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state py-4">
                        <i class="bi bi-trophy d-block mb-1 fs-4"></i>
                        <p class="mb-0 small text-muted">No sales data this month</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ── Recent Transactions & Low Stock Alerts ────────────────────────── --}}
<div class="row g-3">
    {{-- Recent Transactions --}}
    <div class="col-lg-8">
        <div class="card fade-in-up" style="animation-delay:.3s">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-clock-history me-2"></i>Recent Transactions</span>
                <a href="{{ route('pos.history') }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                    View All <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Receipt #</th>
                                <th>Cashier</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $txn)
                            <tr>
                                <td>
                                    <a href="{{ route('pos.show', $txn['real_id']) }}" class="fw-600 text-primary">
                                        {{ $txn['id'] }}
                                    </a>
                                </td>
                                <td>{{ $txn['cashier'] }}</td>
                                <td><span class="badge bg-light text-dark">{{ $txn['items'] }} items</span></td>
                                <td class="fw-semibold">₱{{ number_format($txn['total'], 2) }}</td>
                                <td>
                                    <span class="badge {{ $txn['method'] === 'Cash' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }}">
                                        {{ $txn['method'] }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $txn['time'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox d-block mb-1 fs-4"></i>No transactions yet today.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Low Stock Alerts --}}
    <div class="col-lg-4">
        <div class="card fade-in-up" style="animation-delay:.35s">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Low Stock Alerts</span>
                @if($lowStockCount > 0)
                    <span class="badge bg-danger">{{ $lowStockCount }}</span>
                @endif
            </div>
            <div class="card-body p-0">
                @forelse($lowStockItems as $item)
                    <div class="d-flex align-items-center justify-content-between px-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div>
                            <div class="fw-500 small">{{ $item['name'] }}</div>
                            <small class="text-muted">{{ $item['category'] }}</small>
                        </div>
                        <span class="badge {{ $item['stock'] <= 0 ? 'badge-stock-out' : 'badge-stock-low' }}">
                            {{ $item['stock'] <= 0 ? 'Out of Stock' : $item['stock'] . ' left' }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state py-4">
                        <i class="bi bi-check-circle d-block mb-1 fs-4 text-success"></i>
                        <p class="mb-0 small text-muted">All products are well stocked!</p>
                    </div>
                @endforelse
            </div>
            @if($lowStockCount > 0)
                <div class="card-footer text-center bg-transparent border-top">
                    <a href="{{ route('inventory.index') }}?stock_status=low" class="small text-primary">
                        View all low stock items <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Sales Chart
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        const gradient = ctx.getContext('2d');
        const bg = gradient.createLinearGradient(0, 0, 0, 280);
        bg.addColorStop(0, 'rgba(45, 137, 239, 0.15)');
        bg.addColorStop(1, 'rgba(45, 137, 239, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($salesChartLabels),
                datasets: [{
                    label: 'Sales (₱)',
                    data: @json($salesChartData),
                    borderColor: '#2D89EF',
                    backgroundColor: bg,
                    borderWidth: 2.5,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2D89EF',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#2D89EF',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1d29',
                        titleFont: { family: 'Poppins', size: 12, weight: '600' },
                        bodyFont: { family: 'Poppins', size: 12 },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => '₱' + Number(ctx.parsed.y).toLocaleString('en-PH', { minimumFractionDigits: 2 })
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Poppins', size: 11 }, color: '#999' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,.04)' },
                        ticks: {
                            font: { family: 'Poppins', size: 11 },
                            color: '#999',
                            callback: v => '₱' + Number(v).toLocaleString()
                        }
                    }
                }
            }
        });
    }
</script>
@endpush
