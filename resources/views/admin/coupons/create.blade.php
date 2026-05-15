@extends('admin.layouts.app')

@section('title', 'Create Coupon - ShopHub Admin')
@section('page_title', 'Create Coupon')

@section('content')
<form action="{{ route('admin.coupons.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header" style="font-weight: 600;">
                    <i class="bi bi-ticket-perforated me-2"></i>Coupon Details
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label fw-medium">Coupon Code *</label>
                        <input type="text" name="code" class="form-control text-uppercase @error('code') is-invalid @enderror" value="{{ old('code') }}" placeholder="e.g. SUMMER20" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">The code customers will enter at checkout</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Discount Type *</label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Fixed Amount (₱)</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Discount Value *</label>
                            <div class="input-group">
                                <input type="number" name="value" step="0.01" class="form-control @error('value') is-invalid @enderror" value="{{ old('value') }}" placeholder="0.00" required>
                                <span class="input-group-text" id="value-suffix">%</span>
                                @error('value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Minimum Order Amount (₱)</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" name="min_order_amount" step="0.01" class="form-control" value="{{ old('min_order_amount') }}" placeholder="0.00">
                            </div>
                            <small class="text-muted">Leave empty for no minimum</small>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Maximum Uses</label>
                            <input type="number" name="max_uses" class="form-control" value="{{ old('max_uses') }}" placeholder="Unlimited">
                            <small class="text-muted">Leave empty for unlimited uses</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Start Date</label>
                            <input type="date" name="starts_at" class="form-control" value="{{ old('starts_at') }}">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Expiry Date</label>
                            <input type="date" name="expires_at" class="form-control" value="{{ old('expires_at') }}">
                        </div>
                    </div>
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header" style="font-weight: 600;">
                    <i class="bi bi-lightbulb me-2"></i>Quick Tips
                </div>
                <div class="card-body">
                    <ul class="mb-0" style="color: #9898b0; font-size: 13px; padding-left: 20px;">
                        <li class="mb-2"><strong>Percentage:</strong> Great for sales promotions (e.g., 10% off)</li>
                        <li class="mb-2"><strong>Fixed Amount:</strong> Great for fixed discounts (e.g., ₱500 off)</li>
                        <li class="mb-2"><strong>Minimum Order:</strong> Set minimum to encourage higher purchases</li>
                        <li class="mb-2"><strong>Max Uses:</strong> Limited uses for exclusive offers</li>
                    </ul>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>Create Coupon
                </button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Cancel
                </a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.querySelector('select[name="type"]').addEventListener('change', function() {
    document.getElementById('value-suffix').textContent = this.value === 'percentage' ? '%' : '₱';
});
</script>
@endpush
@endsection