@extends('layouts.app')
@section('title', 'Stock Out')
@section('page-title', 'Stock Out - Remove Inventory')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('stocks.index') }}">Stock Logs</a></li>
    <li class="breadcrumb-item active">Stock Out</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header bg-danger text-white d-flex align-items-center">
                <i class="bi bi-dash-circle me-2"></i>Remove Stock (Stock Out) — Multiple Products
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('stocks.store-out') }}" id="stockOutForm">
                    @csrf

                    {{-- Shared fields --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Reason / Notes</label>
                            <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="e.g. Damaged goods, returned to supplier">
                        </div>
                    </div>

                    {{-- Items table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:50px">#</th>
                                    <th>Product <span class="text-danger">*</span></th>
                                    <th style="width:140px">Available Stock</th>
                                    <th style="width:140px">Quantity <span class="text-danger">*</span></th>
                                    <th style="width:60px"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                {{-- Rows are added dynamically via JS --}}
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-outline-danger btn-sm mt-2" id="addRowBtn">
                        <i class="bi bi-plus-lg me-1"></i>Add Product
                    </button>

                    @if($errors->has('items'))
                        <div class="text-danger small mt-2">{{ $errors->first('items') }}</div>
                    @endif

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-danger"><i class="bi bi-check-lg me-1"></i>Submit Stock Out</button>
                        <a href="{{ route('stocks.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const productsData = @json($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'stock' => $p->stock]));
    let rowIndex = 0;

    function buildProductOptions(selectedId) {
        let opts = '<option value="">Select Product</option>';
        productsData.forEach(p => {
            const sel = (p.id == selectedId) ? 'selected' : '';
            opts += `<option value="${p.id}" ${sel}>${p.name} (Stock: ${p.stock})</option>`;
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
                <input type="number" name="items[${rowIndex}][quantity]" class="form-control form-control-sm qty-input" min="1" value="${quantity}" required placeholder="Qty">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Remove"><i class="bi bi-trash"></i></button>
            </td>
        `;
        document.getElementById('itemsBody').appendChild(row);

        // Show available stock when product changes
        const selectEl = row.querySelector('.product-select');
        const stockCell = row.querySelector('.available-stock');
        const qtyInput = row.querySelector('.qty-input');

        selectEl.addEventListener('change', function() {
            const pid = this.value;
            const p = productsData.find(x => x.id == pid);
            stockCell.textContent = p ? p.stock : '—';
            if (p) qtyInput.max = p.stock;
        });

        // Trigger change to show stock if pre-selected
        if (productId) selectEl.dispatchEvent(new Event('change'));

        // Remove button
        row.querySelector('.remove-row').addEventListener('click', function() {
            row.remove();
            renumberRows();
        });
    }

    function renumberRows() {
        document.querySelectorAll('#itemsBody tr').forEach((tr, i) => {
            tr.querySelector('.row-number').textContent = i + 1;
        });
    }

    document.getElementById('addRowBtn').addEventListener('click', () => addRow());

    // Start with one row
    addRow();

    // Restore old input rows if validation failed
    @if(old('items'))
        // Clear the default first row
        document.getElementById('itemsBody').innerHTML = '';
        rowIndex = 0;
        @foreach(old('items') as $i => $item)
            addRow('{{ $item['product_id'] ?? '' }}', '{{ $item['quantity'] ?? '' }}');
        @endforeach
    @endif
</script>
@endpush
