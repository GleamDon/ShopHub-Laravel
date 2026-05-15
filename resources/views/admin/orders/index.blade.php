@extends('admin.layouts.app')

@section('title', 'Orders - ShopHub Admin')
@section('page_title', 'Orders Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="page-subtitle mb-0">Track and manage customer orders</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <form method="GET" class="p-4 border-bottom">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search order #..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="padding: 16px 20px;">Order Number</th>
                        <th style="padding: 16px 20px;">Customer</th>
                        <th style="padding: 16px 20px;">Items</th>
                        <th style="padding: 16px 20px;">Total</th>
                        <th style="padding: 16px 20px;">Payment</th>
                        <th style="padding: 16px 20px;">Status</th>
                        <th style="padding: 16px 20px;">Date</th>
                        <th style="padding: 16px 20px; width: 80px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td style="padding: 16px 20px;"><strong>{{ $order->order_number }}</strong></td>
                        <td style="padding: 16px 20px;">{{ $order->user->name ?? 'Guest' }}</td>
                        <td style="padding: 16px 20px;">{{ $order->items->count() }} items</td>
                        <td style="padding: 16px 20px;"><strong>@peso($order->total, 2)</strong></td>
                        <td style="padding: 16px 20px;">
                            @if($order->payment_status === 'paid')
                                <span class="badge" style="background: #1a3a1e; color: #34d399;">Paid</span>
                            @else
                                <span class="badge" style="background: #3a3a1e; color: #fbbf24;">Pending</span>
                            @endif
                        </td>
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
                        <td style="padding: 16px 20px; color: #9898b0;">{{ $order->created_at->format('M j, Y') }}</td>
                        <td style="padding: 16px 20px;">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color: #6a6a80;">
                            <i class="bi bi-receipt-cutoff" style="font-size: 48px;"></i>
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
        <div class="d-flex justify-content-between align-items-center">
            <span style="color: #9898b0; font-size: 14px;">Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders</span>
            {{ $orders->links() }}
        </div>
    </div>
    @endif
</div>
@endsection