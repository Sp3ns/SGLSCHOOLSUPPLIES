@extends('layouts.app')
@section('title', 'Stock In')
@section('page-title', 'Stock In — Add Inventory')
@section('breadcrumb')<li class="breadcrumb-item active">Stock In</li>@endsection

@section('content')

{{-- ════════════════════════════════════════════════════════════════════
     STOCK-IN FORM  (collapsible)
     ════════════════════════════════════════════════════════════════════ --}}
<div class="card mb-4">
    <div class="card-header bg-success text-white d-flex align-items-center justify-content-between"
         data-bs-toggle="collapse" data-bs-target="#stockInForm" role="button" style="cursor:pointer">
        <span><i class="bi bi-plus-circle me-2"></i>New Stock In Transaction</span>
        <i class="bi bi-chevron-down"></i>
    </div>
    <div class="collapse show" id="stockInForm">
        <div class="card-body">
            <form method="POST" action="{{ route('stock-in.store') }}" id="formStockIn">
                @csrf

                {{-- Shared fields --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Supplier</label>
                        <select name="supplier_id" class="form-select" id="supplierSelect">
                            <option value="">— No Supplier —</option>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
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
                               placeholder="Optional notes about this delivery">
                    </div>
                </div>

                {{-- Items table --}}
                <label class="form-label fw-semibold mb-2"><i class="bi bi-list-ul me-1"></i>Products</label>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:45px" class="text-center">#</th>
                                <th>Product <span class="text-danger">*</span></th>
                                <th style="width:130px" class="text-center">Current Stock</th>
                                <th style="width:130px">Quantity <span class="text-danger">*</span></th>
                                <th style="width:55px" class="text-center"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-outline-success btn-sm mt-2" id="addRowBtn">
                    <i class="bi bi-plus-lg me-1"></i>Add Product Row
                </button>

                @if($errors->has('items'))
                    <div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first('items') }}</div>
                @endif

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i>Submit Stock In
                    </button>
                    <button type="reset" class="btn btn-outline-secondary" onclick="resetForm()">Clear</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════════
     STOCK-IN HISTORY
     ════════════════════════════════════════════════════════════════════ --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span class="fw-semibold"><i class="bi bi-clock-history me-2"></i>Stock In History</span>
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
            <input type="text" name="reference" class="form-control form-control-sm" value="{{ request('reference') }}"
                   style="width:170px" placeholder="Reference #">
            <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}" style="width:140px">
            <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}" style="width:140px">
            <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
            @if(request()->hasAny(['product_id','from','to','reference']))
                <a href="{{ route('stock-in.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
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
                                <a href="{{ route('stock-in.group.show', $s->stockGroup) }}" class="text-decoration-none fw-500">
                                    {{ $s->stockGroup->reference }}
                                </a>
                            @else
                                <span class="text-muted">{{ $s->reference ?? '—' }}</span>
                            @endif
                        </td>
                        <td class="fw-500">{{ $s->product->name ?? 'N/A' }}</td>
                        <td class="fw-semibold text-success">+{{ $s->quantity }}</td>
                        <td class="text-muted">{{ $s->stock_before }}</td>
                        <td class="fw-500">{{ $s->stock_after }}</td>
                        <td class="small">{{ $s->supplier->name ?? '—' }}</td>
                        <td class="small">{{ $s->employee->name ?? 'N/A' }}</td>
                        <td class="small text-muted">{{ Str::limit($s->notes, 30) ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox d-block mb-1 fs-4"></i>No stock-in records yet.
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
            const sel = (p.id == selectedId) ? 'selected' : '';
            opts += `<option value="${p.id}" ${sel}>${p.name}</option>`;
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
            <td class="text-center current-stock text-muted">—</td>
            <td>
                <input type="number" name="items[${rowIndex}][quantity]" class="form-control form-control-sm"
                       min="1" value="${quantity}" required placeholder="Qty">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Remove">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        document.getElementById('itemsBody').appendChild(row);

        row.querySelector('.product-select').addEventListener('change', function() {
            const p = productsData.find(x => x.id == this.value);
            row.querySelector('.current-stock').textContent = p ? p.stock : '—';
        });
        if (productId) row.querySelector('.product-select').dispatchEvent(new Event('change'));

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
