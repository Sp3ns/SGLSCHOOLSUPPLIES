@extends('layouts.app')
@section('title', 'Stock Out')
@section('page-title', 'Stock Out — Manual Adjustments')
@section('breadcrumb')<li class="breadcrumb-item active">Stock Out</li>@endsection

@section('content')

{{-- ════════════════════════════════════════════════════════════════════
     STOCK-OUT FORM  (collapsible)
     ════════════════════════════════════════════════════════════════════ --}}
<div class="card mb-4">
    <div class="card-header bg-danger text-white d-flex align-items-center justify-content-between"
         data-bs-toggle="collapse" data-bs-target="#stockOutForm" role="button" style="cursor:pointer">
        <span><i class="bi bi-dash-circle me-2"></i>New Stock Out Transaction</span>
        <i class="bi bi-chevron-down"></i>
    </div>
    <div class="collapse show" id="stockOutForm">
        <div class="card-body">
            <div class="alert alert-warning py-2 small mb-3">
                <i class="bi bi-info-circle me-1"></i>
                <strong>Note:</strong> This form is for <strong>manual</strong> stock adjustments only (damaged, lost, expired items).
                POS sales automatically deduct stock.
            </div>

            <form method="POST" action="{{ route('stock-out.store') }}" id="formStockOut">
                @csrf

                {{-- Shared fields --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Reason <span class="text-danger">*</span></label>
                        <select name="reason" class="form-select @error('reason') is-invalid @enderror" required>
                            <option value="">— Select Reason —</option>
                            @foreach($reasons as $r)
                                <option value="{{ $r }}" {{ old('reason') == $r ? 'selected' : '' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                        @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                               value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Notes</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes') }}"
                               placeholder="Additional details about this adjustment">
                    </div>
                </div>

                {{-- Items table --}}
                <label class="form-label fw-semibold mb-2"><i class="bi bi-list-ul me-1"></i>Products to Remove</label>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:45px" class="text-center">#</th>
                                <th>Product <span class="text-danger">*</span></th>
                                <th style="width:130px" class="text-center">Available Stock</th>
                                <th style="width:130px">Quantity <span class="text-danger">*</span></th>
                                <th style="width:55px" class="text-center"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-outline-danger btn-sm mt-2" id="addRowBtn">
                    <i class="bi bi-plus-lg me-1"></i>Add Product Row
                </button>

                @if($errors->has('items'))
                    <div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first('items') }}</div>
                @endif

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-check-lg me-1"></i>Submit Stock Out
                    </button>
                    <button type="reset" class="btn btn-outline-secondary" onclick="resetForm()">Clear</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════════
     STOCK-OUT HISTORY
     ════════════════════════════════════════════════════════════════════ --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span class="fw-semibold"><i class="bi bi-clock-history me-2"></i>Stock Out History</span>
    </div>

    {{-- Filters --}}
    <div class="card-header border-top-0 pt-0">
        <form class="d-flex gap-2 flex-wrap" method="GET">
            <select name="product_id" class="form-select form-select-sm" style="width:180px">
                <option value="">All Products</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
            <select name="reason" class="form-select form-select-sm" style="width:140px">
                <option value="">All Reasons</option>
                @foreach($reasons as $r)
                    <option value="{{ $r }}" {{ request('reason') == $r ? 'selected' : '' }}>{{ $r }}</option>
                @endforeach
            </select>
            <input type="text" name="reference" class="form-control form-control-sm" value="{{ request('reference') }}"
                   style="width:170px" placeholder="Reference #">
            <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}" style="width:140px">
            <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}" style="width:140px">
            <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
            @if(request()->hasAny(['product_id','from','to','reference','reason']))
                <a href="{{ route('stock-out.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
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
                        <th>Qty</th>
                        <th>Before</th>
                        <th>After</th>
                        <th>Reason</th>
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
                                <a href="{{ route('stock-out.group.show', $s->stockGroup) }}" class="text-decoration-none fw-500">
                                    {{ $s->stockGroup->reference }}
                                </a>
                            @else
                                <span class="text-muted">{{ $s->reference ?? '—' }}</span>
                            @endif
                        </td>
                        <td class="fw-500">{{ $s->product->name ?? 'N/A' }}</td>
                        <td class="fw-semibold text-danger">-{{ $s->quantity }}</td>
                        <td class="text-muted">{{ $s->stock_before }}</td>
                        <td class="fw-500">{{ $s->stock_after }}</td>
                        <td>
                            @if($s->reason)
                                @php
                                    $reasonColors = [
                                        'Damaged' => 'bg-warning-subtle text-warning',
                                        'Lost' => 'bg-danger-subtle text-danger',
                                        'Expired' => 'bg-secondary-subtle text-secondary',
                                        'Returned' => 'bg-info-subtle text-info',
                                        'Other' => 'bg-dark-subtle text-dark',
                                    ];
                                    $cls = $reasonColors[$s->reason] ?? 'bg-secondary-subtle text-secondary';
                                @endphp
                                <span class="badge {{ $cls }}">{{ $s->reason }}</span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="small">{{ $s->employee->name ?? 'N/A' }}</td>
                        <td class="small text-muted">{{ Str::limit($s->notes, 30) ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox d-block mb-1 fs-4"></i>No stock-out records yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stocks->hasPages())<div class="card-footer">{{ $stocks->links() }}</div>@endif
</div>
@endsection

@push('scripts')
<script>
    const productsData = @json($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'stock' => $p->stock]));
    let rowIndex = 0;

    function buildProductOptions(selectedId) {
        let opts = '<option value="">— Select Product —</option>';
        productsData.forEach(p => {
            if (p.stock > 0) {
                const sel = (p.id == selectedId) ? 'selected' : '';
                opts += `<option value="${p.id}" ${sel}>${p.name}</option>`;
            }
        });
        return opts;
    }

    function addRow(productId = '', quantity = '') {
        rowIndex++;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="text-center text-muted fw-semibold row-number">${rowIndex}</td>
            <td>
                <select name="items[${rowIndex}][product_id]" class="form-select form-select-sm product-select" required>
                    ${buildProductOptions(productId)}
                </select>
            </td>
            <td class="text-center available-stock text-muted">—</td>
            <td>
                <input type="number" name="items[${rowIndex}][quantity]" class="form-control form-control-sm qty-input"
                       min="1" value="${quantity}" required placeholder="Qty">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Remove">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        document.getElementById('itemsBody').appendChild(row);

        const selectEl = row.querySelector('.product-select');
        const stockCell = row.querySelector('.available-stock');
        const qtyInput = row.querySelector('.qty-input');

        selectEl.addEventListener('change', function() {
            const p = productsData.find(x => x.id == this.value);
            stockCell.textContent = p ? p.stock : '—';
            if (p) qtyInput.max = p.stock;
        });
        if (productId) selectEl.dispatchEvent(new Event('change'));

        row.querySelector('.remove-row').addEventListener('click', () => { row.remove(); renumberRows(); });
    }

    function renumberRows() {
        document.querySelectorAll('#itemsBody tr').forEach((tr, i) => {
            tr.querySelector('.row-number').textContent = i + 1;
        });
    }

    function resetForm() {
        document.getElementById('itemsBody').innerHTML = '';
        rowIndex = 0;
        addRow();
    }

    document.getElementById('addRowBtn').addEventListener('click', () => addRow());

    // Start with one row
    addRow();

    // Restore old input rows on validation failure
    @if(old('items'))
        document.getElementById('itemsBody').innerHTML = '';
        rowIndex = 0;
        @foreach(old('items') as $i => $item)
            addRow('{{ $item['product_id'] ?? '' }}', '{{ $item['quantity'] ?? '' }}');
        @endforeach
    @endif
</script>
@endpush
