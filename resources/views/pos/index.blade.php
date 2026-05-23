@extends('layouts.app')

@section('title', 'Point of Sale')
@section('page-title', 'Point of Sale')
@section('breadcrumb')
    <li class="breadcrumb-item active">POS</li>
@endsection

@section('content')
<div class="pos-container">

    <!-- Left: Product Grid -->
    <div class="pos-products-panel">
        <!-- Search Bar -->
        <div class="product-search-bar">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="position-relative">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" id="productSearch" class="form-control" placeholder="Search products by name or barcode..." value="{{ $search }}" autofocus>
                    </div>
                </div>
                <div class="col-auto">
                    <select id="categoryFilter" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="product-grid" id="productGrid">
            @forelse($products as $product)
            <div class="product-card {{ $product->stock <= 0 ? 'out-of-stock' : '' }}"
                 data-id="{{ $product->id }}"
                 data-name="{{ $product->name }}"
                 data-price="{{ $product->price }}"
                 data-stock="{{ $product->stock }}"
                 data-category="{{ $product->category_id }}"
                 onclick="addToCart(this)">
                <div class="product-emoji">📦</div>
                <div class="product-name" title="{{ $product->name }}">{{ $product->name }}</div>
                <div class="product-price">₱{{ number_format($product->price, 2) }}</div>
                <div class="product-stock">
                    @if($product->stock <= 0)
                        <span class="text-danger">Out of Stock</span>
                    @elseif($product->stock <= $product->low_stock_threshold)
                        <span class="text-warning">{{ $product->stock }} left</span>
                    @else
                        {{ $product->stock }} in stock
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state" style="grid-column: 1/-1;">
                <i class="bi bi-search d-block"></i>
                <p>No products found. Add products in Inventory first.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Right: Cart Panel -->
    <div class="pos-cart-panel">
        <div class="cart-card">
            <!-- Cart Header -->
            <div class="cart-header">
                <span><i class="bi bi-cart3 me-2"></i>Current Order</span>
                <button class="btn btn-sm btn-outline-light py-0 px-2" onclick="clearCart()" title="Clear Cart">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>

            <!-- Cart Items -->
            <div class="cart-items" id="cartItems">
                <div class="empty-state" id="emptyCart">
                    <i class="bi bi-cart-x d-block"></i>
                    <p class="mb-0">No items in cart.<br><small>Click products to add them.</small></p>
                </div>
            </div>

            <!-- Cart Footer with Totals & Payment -->
            <div class="cart-footer">
                <div class="cart-total-row">
                    <span>Subtotal</span>
                    <span id="subtotalDisplay">₱0.00</span>
                </div>
                <div class="cart-total-row">
                    <span>Tax (<span id="taxRateDisplay">{{ $taxRate }}</span>%)</span>
                    <span id="taxDisplay">₱0.00</span>
                </div>
                <div class="cart-total-row grand-total">
                    <span>Total</span>
                    <span class="total-amount" id="totalDisplay">₱0.00</span>
                </div>

                <!-- Payment Section -->
                <div class="payment-section">
                    <div class="mb-2">
                        <label class="form-label small mb-1">Amount Paid (₱)</label>
                        <input type="number" class="form-control" id="amountPaid" placeholder="0.00" min="0" step="0.01" oninput="calculateChange()">
                    </div>
                    <div class="change-display" id="changeSection" style="display:none;">
                        <div class="change-label">Change</div>
                        <div class="change-amount" id="changeDisplay">₱0.00</div>
                    </div>
                    <button class="btn btn-accent w-100 mt-3" id="checkoutBtn" onclick="processCheckout()" disabled>
                        <i class="bi bi-check-circle me-1"></i>Complete Sale
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for checkout -->
<form id="checkoutForm" method="POST" action="{{ route('pos.checkout') }}" style="display:none;">
    @csrf
    <input type="hidden" name="amount_paid" id="formAmountPaid">
    <div id="formCartItems"></div>
</form>

@endsection

@push('scripts')
<script>
// ── Cart State ──────────────────────────────────────────────────────
let cart = [];
const TAX_RATE = {{ $taxRate }};

/**
 * Add a product to the cart (or increase quantity if already exists).
 */
function addToCart(el) {
    const id = parseInt(el.dataset.id);
    const name = el.dataset.name;
    const price = parseFloat(el.dataset.price);
    const maxStock = parseInt(el.dataset.stock);

    // Check if already in cart
    const existing = cart.find(item => item.id === id);
    if (existing) {
        if (existing.qty >= maxStock) {
            alert(`Cannot add more. Only ${maxStock} in stock.`);
            return;
        }
        existing.qty++;
    } else {
        cart.push({ id, name, price, qty: 1, maxStock });
    }

    // Visual feedback
    el.classList.add('pulse-animate');
    setTimeout(() => el.classList.remove('pulse-animate'), 300);

    renderCart();
}

/**
 * Remove an item from the cart.
 */
function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

/**
 * Update item quantity.
 */
function updateQty(index, newQty) {
    newQty = parseInt(newQty);
    if (isNaN(newQty) || newQty < 1) {
        removeFromCart(index);
        return;
    }
    if (newQty > cart[index].maxStock) {
        alert(`Only ${cart[index].maxStock} available in stock.`);
        newQty = cart[index].maxStock;
    }
    cart[index].qty = newQty;
    renderCart();
}

/**
 * Clear all items in the cart.
 */
function clearCart() {
    if (cart.length === 0) return;
    if (confirm('Clear all items from cart?')) {
        cart = [];
        renderCart();
    }
}

/**
 * Render the cart items and update totals.
 */
function renderCart() {
    const container = document.getElementById('cartItems');
    const emptyMsg = document.getElementById('emptyCart');

    if (cart.length === 0) {
        container.innerHTML = '';
        container.appendChild(emptyMsg);
        emptyMsg.style.display = '';
        updateTotals(0);
        return;
    }

    let html = '';
    cart.forEach((item, index) => {
        const lineTotal = item.price * item.qty;
        html += `
        <div class="cart-item fade-in-up">
            <div class="cart-item-name">
                <div>${item.name}</div>
                <small class="text-muted">₱${item.price.toFixed(2)} each</small>
            </div>
            <div class="cart-item-qty">
                <button class="btn btn-outline-secondary" onclick="updateQty(${index}, ${item.qty - 1})">
                    <i class="bi bi-dash"></i>
                </button>
                <input type="number" value="${item.qty}" min="1" max="${item.maxStock}"
                       onchange="updateQty(${index}, this.value)">
                <button class="btn btn-outline-secondary" onclick="updateQty(${index}, ${item.qty + 1})">
                    <i class="bi bi-plus"></i>
                </button>
            </div>
            <div class="cart-item-price">₱${lineTotal.toFixed(2)}</div>
            <button class="btn btn-sm text-danger p-0" onclick="removeFromCart(${index})">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>`;
    });

    container.innerHTML = html;

    // Calculate subtotal
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    updateTotals(subtotal);
}

/**
 * Update displayed totals.
 */
function updateTotals(subtotal) {
    const taxAmount = subtotal * (TAX_RATE / 100);
    const total = subtotal + taxAmount;

    document.getElementById('subtotalDisplay').textContent = '₱' + subtotal.toFixed(2);
    document.getElementById('taxDisplay').textContent = '₱' + taxAmount.toFixed(2);
    document.getElementById('totalDisplay').textContent = '₱' + total.toFixed(2);

    // Store for change calculation
    window._currentTotal = total;
    calculateChange();
}

/**
 * Calculate and display change.
 */
function calculateChange() {
    const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
    const total = window._currentTotal || 0;
    const change = amountPaid - total;
    const changeSection = document.getElementById('changeSection');
    const checkoutBtn = document.getElementById('checkoutBtn');

    if (amountPaid > 0) {
        changeSection.style.display = '';
        document.getElementById('changeDisplay').textContent = '₱' + Math.max(0, change).toFixed(2);

        if (change >= 0 && cart.length > 0) {
            checkoutBtn.disabled = false;
            changeSection.style.background = 'linear-gradient(135deg, rgba(0,196,154,.1), rgba(0,196,154,.05))';
            document.getElementById('changeDisplay').style.color = '#00a37f';
        } else {
            checkoutBtn.disabled = true;
            changeSection.style.background = 'linear-gradient(135deg, rgba(231,76,60,.1), rgba(231,76,60,.05))';
            document.getElementById('changeDisplay').style.color = '#c0392b';
        }
    } else {
        changeSection.style.display = 'none';
        checkoutBtn.disabled = true;
    }
}

/**
 * Submit the checkout form.
 */
function processCheckout() {
    if (cart.length === 0) return;

    const total = window._currentTotal || 0;
    const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;

    if (amountPaid < total) {
        alert('Insufficient payment amount.');
        return;
    }

    // Populate hidden form
    document.getElementById('formAmountPaid').value = amountPaid;
    const formItems = document.getElementById('formCartItems');
    formItems.innerHTML = '';

    cart.forEach((item, i) => {
        formItems.innerHTML += `
            <input type="hidden" name="cart[${i}][id]" value="${item.id}">
            <input type="hidden" name="cart[${i}][qty]" value="${item.qty}">
        `;
    });

    document.getElementById('checkoutForm').submit();
}

// ── Product Search (client-side filter) ─────────────────────────────
document.getElementById('productSearch').addEventListener('input', function() {
    filterProducts();
});

document.getElementById('categoryFilter').addEventListener('change', function() {
    filterProducts();
});

function filterProducts() {
    const search = document.getElementById('productSearch').value.toLowerCase();
    const catFilter = document.getElementById('categoryFilter').value;
    const cards = document.querySelectorAll('.product-card');

    cards.forEach(card => {
        const name = card.dataset.name.toLowerCase();
        const category = card.dataset.category;
        const matchSearch = name.includes(search);
        const matchCat = !catFilter || category === catFilter;

        card.style.display = (matchSearch && matchCat) ? '' : 'none';
    });
}
</script>
@endpush
