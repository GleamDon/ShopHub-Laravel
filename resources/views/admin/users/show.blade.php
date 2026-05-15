@extends('admin.layouts.app')

@section('title', 'Customer Details - ShopHub Admin')
@section('page_title', 'Customer Details')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header" style="font-weight: 600;">
                <i class="bi bi-person-circle me-2"></i>Customer Information
            </div>
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-3" style="width: 100px; height: 100px; background: linear-gradient(135deg, #4f46e5, #6366f1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 40px; font-weight: 600;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h4 class="mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-3">{{ $user->email }}</p>
                
                <div class="d-flex justify-content-center gap-2 mb-4">
                    @if($user->is_active)
                        <span class="badge" style="background: #1a3a1e; color: #34d399;"><i class="bi bi-check-circle me-1"></i>Active</span>
                    @else
                        <span class="badge" style="background: #3a1a1a; color: #f87171;"><i class="bi bi-x-circle me-1"></i>Inactive</span>
                    @endif
                    <span class="badge" style="background: #1e1a4e; color: #818cf8;">{{ ucfirst($user->role) }}</span>
                </div>

                <hr>

                <div class="text-start mt-4">
                    <div class="mb-3">
                        <small class="d-block" style="font-size: 12px; color: #9898b0;">Member Since</small>
                        <span class="fw-medium">{{ $user->created_at->format('F j, Y') }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="d-block" style="font-size: 12px; color: #9898b0;">Total Orders</small>
                        <span class="fw-medium">{{ $user->orders->count() }}</span>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <a href="{{ route('admin.users.toggle', $user->id) }}" class="btn {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                        <i class="bi bi-{{ $user->is_active ? 'x-circle' : '-check-circle' }} me-2"></i>
                        {{ $user->is_active ? 'Deactivate User' : 'Activate User' }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center" style="font-weight: 600;">
                <span><i class="bi bi-receipt me-2"></i>Order History</span>
                <span class="badge" style="background: #1e1a4e; color: #818cf8;">{{ $user->orders->count() }} orders</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="padding: 16px 20px;">Order Number</th>
                                <th style="padding: 16px 20px;">Total</th>
                                <th style="padding: 16px 20px;">Status</th>
                                <th style="padding: 16px 20px;">Payment</th>
                                <th style="padding: 16px 20px;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td style="padding: 16px 20px;"><a href="{{ route('admin.orders.show', $order->id) }}" class="fw-medium">{{ $order->order_number }}</a></td>
                                <td style="padding: 16px 20px;"><strong>@peso($order->total, 2)</strong></td>
                                <td style="padding: 16px 20px;">
                                    @if($order->status === 'pending')
                                        <span class="badge" style="background: #3a3a1e; color: #fbbf24;">Pending</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge" style="background: #1a2a4e; color: #60a5fa;">Processing</span>
                                    @elseif($order->status === 'shipped')
                                        <span class="badge" style="background: #1e1a4e; color: #818cf8;">Shipped</span>
                                    @elseif($order->status === 'delivered')
                                        <span class="badge" style="background: #1a3a1e; color: #34d399;">Delivered</span>
                                    @elseif($order->status === 'cancelled')
                                        <span class="badge" style="background: #3a1a1a; color: #f87171;">Cancelled</span>
                                    @endif
                                </td>
                                <td style="padding: 16px 20px;">
                                    @if($order->payment_status === 'paid')
                                        <span class="badge" style="background: #1a3a1e; color: #34d399;">Paid</span>
                                    @else
                                        <span class="badge" style="background: #3a3a1e; color: #fbbf24;">Pending</span>
                                    @endif
                                </td>
                                <td style="padding: 16px 20px; color: #9898b0;">{{ $order->created_at->format('M j, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5" style="color: #6a6a80;">
                                    <i class="bi bi-receipt" style="font-size: 48px;"></i>
                                    <p class="mt-2 mb-0">No orders found</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($orders->hasPages())
            <div class="card-footer border-top-0">
                {{ $orders->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection