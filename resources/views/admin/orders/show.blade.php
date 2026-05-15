@extends('admin.layouts.app')

@section('title', 'Order Details - ShopHub Admin')
@section('page_title', 'Order #' . $order->order_number)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center" style="font-weight: 600;">
                <span><i class="bi bi-box-seam me-2"></i>Order Items</span>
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
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="padding: 16px 20px;">Product</th>
                                <th style="padding: 16px 20px; text-align: center;">Quantity</th>
                                <th style="padding: 16px 20px; text-align: right;">Unit Price</th>
                                <th style="padding: 16px 20px; text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td style="padding: 16px 20px;">
                                    <div class="d-flex align-items-center">
                                        @if($item->product_image)
                                            <img src="{{ asset('storage/' . $item->product_image) }}" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" class="me-3">
                                        @endif
                                        <span class="fw-medium">{{ $item->product_name }}</span>
                                    </div>
                                </td>
                                <td style="padding: 16px 20px; text-align: center;">{{ $item->quantity }}</td>
                                <td style="padding: 16px 20px; text-align: right;">@peso($item->price, 2)</td>
                                <td style="padding: 16px 20px; text-align: right;"><strong>@peso($item->subtotal, 2)</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header" style="font-weight: 600;">
                <i class="bi bi-arrow-repeat me-2"></i>Update Order Status
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Order Status</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Update Status
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header" style="font-weight: 600;">
                <i class="bi bi-info-circle me-2"></i>Order Information
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="d-block" style="font-size: 12px; color: #9898b0;">Order Number</small>
                    <strong>{{ $order->order_number }}</strong>
                </div>
                <div class="mb-3">
                    <small class="d-block" style="font-size: 12px; color: #9898b0;">Order Date</small>
                    <span>{{ $order->created_at->format('F j, Y g:i A') }}</span>
                </div>
                <div class="mb-3">
                    <small class="d-block" style="font-size: 12px; color: #9898b0;">Customer</small>
                    <span class="fw-medium">{{ $order->user->name ?? 'Guest' }}</span>
                    @if($order->user)
                        <small class="d-block" style="color: #9898b0;">{{ $order->user->email }}</small>
                    @endif
                </div>
                <div class="mb-3">
                    <small class="d-block" style="font-size: 12px; color: #9898b0;">Payment Method</small>
                    <span>{{ strtoupper($order->payment_method) }}</span>
                </div>
                <div class="mb-0">
                    <small class="d-block" style="font-size: 12px; color: #9898b0;">Payment Status</small>
                    <form action="{{ route('admin.orders.payment', $order->id) }}" method="POST" class="mt-2">
                        @csrf
                        @method('PUT')
                        <div class="input-group input-group-sm">
                            <select name="payment_status" class="form-select">
                                <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                            <button type="submit" class="btn btn-outline-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header" style="font-weight: 600;">
                <i class="bi bi-geo-alt me-2"></i>Shipping Address
            </div>
            <div class="card-body">
                <p class="mb-0" style="line-height: 1.8;">
                    {{ $order->shipping_address['first_name'] }} {{ $order->shipping_address['last_name'] }}<br>
                    {{ $order->shipping_address['address'] }}<br>
                    {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip'] }}<br>
                    {{ $order->shipping_address['country'] }}<br>
                    <i class="bi bi-phone me-2"></i>{{ $order->shipping_address['phone'] }}
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header" style="font-weight: 600;">
                <i class="bi bi-receipt me-2"></i>Order Summary
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span style="color: #9898b0;">Subtotal</span>
                    <span>@peso($order->subtotal, 2)</span>
                </div>
                @if($order->discount_amount > 0)
                <div class="d-flex justify-content-between mb-3 text-success">
                    <span>Discount</span>
                    <span>-@peso($order->discount_amount)</span>
                </div>
                @endif
                <div class="d-flex justify-content-between mb-3">
                    <span style="color: #9898b0;">Shipping</span>
                    <span>{{ $order->shipping_fee == 0 ? 'FREE' : @peso($order->shipping_fee) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold" style="font-size: 18px;">Total</span>
                    <span class="fw-bold" style="font-size: 18px; color: #34d399;">@peso($order->total)</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection