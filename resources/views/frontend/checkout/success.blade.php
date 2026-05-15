@extends('frontend.layouts.app')

@section('title', 'Order Confirmation')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5 no-print">
        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
        <h1 class="mt-3">Thank You for Your Order!</h1>
        <p class="lead">Your order has been placed successfully.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card print-receipt">
                <div class="card-header" style="background: #222238 !important;">
                    <h5 class="mb-0">Order Details</h5>
                </div>
                <div class="card-body">
                    <div class="print-only text-center mb-4" style="border-bottom: 2px dashed #333; padding-bottom: 16px;">
                        <h2 style="margin: 0; font-size: 28px;">ShopHub</h2>
                        <p style="margin: 4px 0 0; color: #666; font-size: 14px;">Official Receipt</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Order Number</h6>
                            <p class="fw-bold">{{ $order->order_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Date</h6>
                            <p>{{ $order->created_at->format('F j, Y g:i A') }}</p>
                        </div>
                    </div>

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
                                <td>{{ $item->product_name }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">@peso($item->price, 2)</td>
                                <td class="text-end">@peso($item->subtotal, 2)</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="row justify-content-end">
                        <div class="col-md-5">
                            <div class="d-flex justify-content-between">
                                <span>Subtotal:</span>
                                <span>@peso($order->subtotal)</span>
                            </div>
                            @if($order->discount_amount > 0)
                            <div class="d-flex justify-content-between text-success">
                                <span>Discount:</span>
                                <span>-@peso($order->discount_amount)</span>
                            </div>
                            @endif
                            <div class="d-flex justify-content-between">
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

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6>Shipping Address</h6>
                            <p class="mb-0">
                                {{ $order->shipping_address['first_name'] }} {{ $order->shipping_address['last_name'] }}<br>
                                {{ $order->shipping_address['address'] }}<br>
                                {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip'] }}<br>
                                {{ $order->shipping_address['country'] }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Payment Method</h6>
                            <p>{{ strtoupper($order->payment_method) }}</p>
                            <h6>Payment Status</h6>
                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>

                    <div class="print-only text-center mt-4" style="border-top: 2px dashed #333; padding-top: 16px;">
                        <p style="margin: 0; color: #666; font-size: 12px;">Thank you for shopping with ShopHub!</p>
                        <p style="margin: 2px 0 0; color: #666; font-size: 12px;">{{ $order->created_at->format('F j, Y') }}</p>
                    </div>
                </div>
                <div class="card-footer text-center no-print">
                    <button onclick="window.print()" class="btn btn-secondary me-2"><i class="bi bi-printer"></i> Print Receipt</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-primary">View All Orders</a>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
