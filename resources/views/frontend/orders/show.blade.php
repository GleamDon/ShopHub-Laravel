@extends('frontend.layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Order #{{ $order->order_number }}</h1>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Order Items</span>
                    <span class="badge {{ $order->status_badge_class }}">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    @if($item->product_image)
                                        <img src="{{ asset('storage/' . $item->product_image) }}" alt="{{ $item->product_name }}" style="width: 50px; height: 50px; object-fit: cover;" class="me-2">
                                    @endif
                                    {{ $item->product_name }}
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">@peso($item->price, 2)</td>
                                <td class="text-end">@peso($item->subtotal, 2)</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">Shipping Address</div>
                        <div class="card-body">
                            <p class="mb-0">
                                {{ $order->shipping_address['first_name'] }} {{ $order->shipping_address['last_name'] }}<br>
                                {{ $order->shipping_address['address'] }}<br>
                                {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip'] }}<br>
                                {{ $order->shipping_address['country'] }}<br>
                                Phone: {{ $order->shipping_address['phone'] }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">Order Summary</div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>@peso($order->subtotal, 2)</span>
                            </div>
                            @if($order->discount_amount > 0)
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Discount:</span>
                                <span>-@peso($order->discount_amount)</span>
                            </div>
                            @endif
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>{{ $order->shipping_fee == 0 ? 'FREE' : '₱' . number_format($order->shipping_fee, 2) }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total:</span>
                                <span>@peso($order->total)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Order Information</div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Order Number:</strong>
                        <p class="mb-0">{{ $order->order_number }}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Date:</strong>
                        <p class="mb-0">{{ $order->created_at->format('F j, Y g:i A') }}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Payment Method:</strong>
                        <p class="mb-0">{{ strtoupper($order->payment_method) }}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Payment Status:</strong>
                        <p class="mb-0">
                            <span class="badge {{ $order->payment_status_badge_class }}">{{ ucfirst($order->payment_status) }}</span>
                        </p>
                    </div>
                    @if($order->coupon_code)
                    <div class="mb-3">
                        <strong>Coupon Used:</strong>
                        <p class="mb-0">{{ $order->coupon_code }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <button onclick="window.print()" class="btn btn-secondary w-100 mt-3"><i class="bi bi-printer"></i> Print Receipt</button>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-primary w-100 mt-3">Back to Orders</a>
        </div>
    </div>
</div>
@endsection
