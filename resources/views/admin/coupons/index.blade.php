@extends('admin.layouts.app')

@section('title', 'Coupons - ShopHub Admin')
@section('page_title', 'Coupon Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="page-subtitle mb-0">Create and manage discount coupons</p>
    </div>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Create Coupon
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="padding: 16px 20px;">Coupon Code</th>
                        <th style="padding: 16px 20px;">Type</th>
                        <th style="padding: 16px 20px;">Value</th>
                        <th style="padding: 16px 20px;">Min. Order</th>
                        <th style="padding: 16px 20px;">Usage</th>
                        <th style="padding: 16px 20px;">Expires</th>
                        <th style="padding: 16px 20px;">Status</th>
                        <th style="padding: 16px 20px; width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                    <tr>
                        <td style="padding: 16px 20px;"><code class="fw-bold" style="background: #1e1a4e; color: #818cf8; padding: 4px 8px; border-radius: 4px;">{{ $coupon->code }}</code></td>
                        <td style="padding: 16px 20px;">{{ ucfirst($coupon->type) }}</td>
                        <td style="padding: 16px 20px;">
                            @if($coupon->type === 'percentage')
                                <span class="fw-bold" style="color: #818cf8;">{{ $coupon->value }}%</span>
                            @else
                                <span class="fw-bold" style="color: #34d399;">@peso($coupon->value)</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">{{ $coupon->min_order_amount ? @peso($coupon->min_order_amount) : '-' }}</td>
                        <td style="padding: 16px 20px;">{{ $coupon->used_count }}{{ $coupon->max_uses ? '/' . $coupon->max_uses : '' }} used</td>
                        <td style="padding: 16px 20px; color: #9898b0;">{{ $coupon->expires_at ? $coupon->expires_at->format('M j, Y') : 'Never' }}</td>
                        <td style="padding: 16px 20px;">
                            @if($coupon->is_active)
                                <span class="badge" style="background: #1a3a1e; color: #34d399;">Active</span>
                            @else
                                <span class="badge" style="background: #1e1e32; color: #94a3b8;">Inactive</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            <div class="btn-group">
                                <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this coupon?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color: #6a6a80;">
                            <i class="bi bi-ticket-perforated" style="font-size: 48px;"></i>
                            <p class="mt-2 mb-0">No coupons found</p>
                            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm mt-2">Create your first coupon</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($coupons->hasPages())
    <div class="card-footer border-top-0">
        <div class="d-flex justify-content-between align-items-center">
            <span style="color: #9898b0; font-size: 14px;">Showing {{ $coupons->firstItem() }} to {{ $coupons->lastItem() }} of {{ $coupons->total() }} coupons</span>
            {{ $coupons->links() }}
        </div>
    </div>
    @endif
</div>
@endsection