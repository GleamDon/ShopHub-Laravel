@extends('admin.layouts.app')

@section('title', 'Edit Coupon - ShopHub Admin')
@section('page_title', 'Edit Coupon')

@section('content')
<form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header" style="font-weight: 600;">
                    <i class="bi bi-ticket-perforated me-2"></i>Coupon Details
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label fw-medium">Coupon Code *</label>
                        <input type="text" name="code" class="form-control text-uppercase @error('code') is-invalid @enderror" value="{{ old('code', $coupon->code) }}" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Discount Type *</label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="percentage" {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed Amount (₱)</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Discount Value *</label>
                            <div class="input-group">
                                <input type="number" name="value" step="0.01" class="form-control @error('value') is-invalid @enderror" value="{{ old('value', $coupon->value) }}" required>
                                <span class="input-group-text" id="value-suffix">{{ $coupon->type === 'percentage' ? '%' : '₱' }}</span>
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
                                <input type="number" name="min_order_amount" step="0.01" class="form-control" value="{{ old('min_order_amount', $coupon->min_order_amount) }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Maximum Uses</label>
                            <input type="number" name="max_uses" class="form-control" value="{{ old('max_uses', $coupon->max_uses) }}" placeholder="Unlimited">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Start Date</label>
                            <input type="date" name="starts_at" class="form-control" value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-medium">Expiry Date</label>
                            <input type="date" name="expires_at" class="form-control" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header" style="font-weight: 600;">
                    <i class="bi bi-bar-chart me-2"></i>Usage Statistics
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="d-block" style="font-size: 12px; color: #9898b0;">Times Used</small>
                        <span class="fw-bold" style="font-size: 24px;">{{ $coupon->used_count }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="d-block" style="font-size: 12px; color: #9898b0;">Created</small>
                        <span class="fw-medium">{{ $coupon->created_at->format('F j, Y') }}</span>
                    </div>
                    <div class="">
                        <small class="d-block" style="font-size: 12px; color: #9898b0;">Status</small>
                        @if($coupon->is_active)
                                <span class="badge" style="background: #1a3a1e; color: #34d399;">Active</span>
                            @else
                                <span class="badge" style="background: #1e1e32; color: #94a3b8;">Inactive</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-circle me-2"></i>Update Coupon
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