@extends('frontend.layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Shopping Cart</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($cart && $cart->items->count() > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header" style="background: #222238 !important;">
                        <div class="row">
                            <div class="col-md-6">Product</div>
                            <div class="col-md-2 text-center">Price</div>
                            <div class="col-md-2 text-center">Quantity</div>
                            <div class="col-md-2 text-center">Total</div>
                        </div>
                    </div>
                    <div class="card-body">
                        @foreach($cart->items as $item)
                        <div class="row py-3 border-bottom align-items-center">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item->product->featured_image ? asset('storage/' . $item->product->featured_image) : 'https://via.placeholder.com/80' }}" alt="{{ $item->product->name }}" style="width: 80px; height: 80px; object-fit: cover;" class="me-3">
                                    <div>
                                        <h6><a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none">{{ $item->product->name }}</a></h6>
                                        <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                @peso($item->product->current_price, 2)
                            </div>
                            <div class="col-md-2 text-center">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex justify-content-center align-items-center">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="0" max="{{ $item->product->stock_quantity }}" class="form-control form-control-sm" style="width: 60px;">
                                    <button type="submit" class="btn btn-sm btn-outline-primary ms-2">Update</button>
                                </form>
                            </div>
                            <div class="col-md-2 text-center">
                                <span class="fw-bold">@peso($item->subtotal, 2)</span>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger mt-2">Remove</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Clear Cart</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header" style="background: #222238 !important;">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal ({{ $cart->item_count }} items)</span>
                            <span>@peso($cart->subtotal)</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>{{ $cart->subtotal >= 5000 ? 'FREE' : '₱500.00' }}</span>
                        </div>
                        @if(session('coupon'))
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Discount</span>
                                <span>-@peso(session('coupon.discount'))</span>
                            </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong>@peso($cart->subtotal + ($cart->subtotal >= 5000 ? 0 : 500) - (session('coupon.discount') ?? 0))</strong>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg w-100">Proceed to Checkout</a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 4rem;"></i>
            <h3 class="mt-3">Your cart is empty</h3>
            <p>Looks like you haven't added any items to your cart yet.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Start Shopping</a>
        </div>
    @endif
</div>
@endsection
