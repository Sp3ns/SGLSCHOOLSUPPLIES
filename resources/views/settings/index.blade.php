@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'Store Settings')
@section('breadcrumb')<li class="breadcrumb-item active">Settings</li>@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf

            <!-- Store Information -->
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-shop me-2"></i>Store Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Store Name <span class="text-danger">*</span></label>
                            <input type="text" name="store_name" class="form-control @error('store_name') is-invalid @enderror" value="{{ old('store_name', $settings['store_name']) }}" required>
                            @error('store_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="store_phone" class="form-control" value="{{ old('store_phone', $settings['store_phone']) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Store Address</label>
                            <textarea name="store_address" class="form-control" rows="2">{{ old('store_address', $settings['store_address']) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tax & Inventory -->
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-calculator me-2"></i>Tax & Inventory</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tax Rate (%) <span class="text-danger">*</span></label>
                            <input type="number" name="tax_rate" class="form-control @error('tax_rate') is-invalid @enderror" value="{{ old('tax_rate', $settings['tax_rate']) }}" step="0.01" min="0" max="100" required>
                            <small class="text-muted">Set to 0 to disable tax</small>
                            @error('tax_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Low Stock Threshold</label>
                            <input type="number" name="low_stock_threshold" class="form-control" value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" min="0">
                            <small class="text-muted">Alert when stock falls below this</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Receipt -->
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-receipt me-2"></i>Receipt Settings</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Receipt Footer Message</label>
                        <textarea name="receipt_footer" class="form-control" rows="2" placeholder="e.g. Thank you for your purchase!">{{ old('receipt_footer', $settings['receipt_footer']) }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-lg me-1"></i>Save Settings</button>
        </form>
    </div>
</div>
@endsection
