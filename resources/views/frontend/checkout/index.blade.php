@extends('frontend.layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Checkout</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header" style="background: #222238 !important;">
                        <h5 class="mb-0">Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="shipping_first_name" class="form-control @error('shipping_first_name') is-invalid @enderror" value="{{ auth()->user()->name ?? old('shipping_first_name') }}" required>
                                @error('shipping_first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="shipping_last_name" class="form-control @error('shipping_last_name') is-invalid @enderror" value="{{ old('shipping_last_name') }}" required>
                                @error('shipping_last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="shipping_email" class="form-control @error('shipping_email') is-invalid @enderror" value="{{ auth()->user()->email ?? old('shipping_email') }}" required>
                            @error('shipping_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="shipping_phone" class="form-control @error('shipping_phone') is-invalid @enderror" value="{{ old('shipping_phone') }}" required>
                            @error('shipping_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address *</label>
                            <input type="text" name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" value="{{ old('shipping_address') }}" placeholder="Street address" required>
                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" name="shipping_city" class="form-control @error('shipping_city') is-invalid @enderror" value="{{ old('shipping_city') }}" required>
                                @error('shipping_city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State *</label>
                                <input type="text" name="shipping_state" class="form-control @error('shipping_state') is-invalid @enderror" value="{{ old('shipping_state') }}" required>
                                @error('shipping_state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">ZIP Code *</label>
                                <input type="text" name="shipping_zip" class="form-control @error('shipping_zip') is-invalid @enderror" value="{{ old('shipping_zip') }}" required>
                                @error('shipping_zip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Country *</label>
                            <input type="text" name="shipping_country" class="form-control @error('shipping_country') is-invalid @enderror" value="{{ old('shipping_country') ?? 'United States' }}" required>
                            @error('shipping_country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Order Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Special instructions for your order">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header" style="background: #222238 !important;">
                        <h5 class="mb-0">Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                            <label class="form-check-label" for="cod">
                                <strong>Cash on Delivery (COD)</strong>
                                <small class="d-block text-muted">Pay when you receive your order</small>
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe">
                            <label class="form-check-label" for="stripe">
                                <strong>Credit/Debit Card (Stripe)</strong>
                                <small class="d-block text-muted">Pay securely with your card</small>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header" style="background: #222238 !important;">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            @foreach($cart->items as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                                <span>@peso($item->subtotal)</span>
                            </div>
                            @endforeach
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>@peso($cart->subtotal)</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>{{ $cart->subtotal >= 5000 ? 'FREE' : '₱500.00' }}</span>
                        </div>
                        @if(session('coupon'))
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Coupon ({{ session('coupon.code') }})</span>
                                <span>-@peso(session('coupon.discount'))</span>
                            </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-danger h4">@peso($cart->subtotal + ($cart->subtotal >= 5000 ? 0 : 500) - (session('coupon.discount') ?? 0))</strong>
                        </div>

                        @if(!session('coupon'))
                        <div class="mb-3">
                            <form action="{{ route('checkout.applyCoupon') }}" method="POST">
                                @csrf
                                <label class="form-label">Have a coupon?</label>
                                <div class="input-group">
                                    <input type="text" name="coupon_code" class="form-control" placeholder="Enter code">
                                    <button type="submit" class="btn btn-outline-primary">Apply</button>
                                </div>
                            </form>
                        </div>
                        @else
                        <div class="mb-3">
                            <form action="{{ route('checkout.removeCoupon') }}" method="POST">
                                @csrf
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-success">{{ session('coupon.code') }}</span>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                </div>
                            </form>
                        </div>
                        @endif

                        <button type="submit" class="btn btn-primary btn-lg w-100">Place Order</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
