@extends('frontend.layouts.app')

@section('title', 'ShopHub - Home')

@section('content')
<section class="hero py-5 mb-4" style="background: linear-gradient(135deg, #1a1a3e 0%, #0d0d1a 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold">Welcome to ShopHub</h1>
                <p class="lead">Discover amazing products at unbeatable prices. Shop the latest electronics, fashion, and home goods.</p>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Shop Now</a>
            </div>
        </div>
    </div>
</section>

@if($featuredProducts->count() > 0)
<section class="mb-5">
    <div class="container">
        <h2 class="mb-4">Featured Products</h2>
        <div class="row">
            @foreach($featuredProducts as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100 product-card">
                    @if($product->sale_price)
                        <span class="badge bg-danger position-absolute" style="top: 10px; right: 10px;">-{{ $product->discount_percent }}%</span>
                    @endif
                    <img src="{{ $product->featured_image ? asset('storage/' . $product->featured_image) : 'https://via.placeholder.com/300x300' }}" class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        <div class="d-flex align-items-center mb-2">    
                            @if($product->sale_price)
                                <span class="text-decoration-line-through text-muted me-2">${{ number_format($product->price, 2) }}</span>
                                <span class="text-danger fw-bold">${{ number_format($product->sale_price, 2) }}</span>
                            @else
                                <span class="fw-bold">${{ number_format($product->price, 2) }}</span>
                            @endif
                        </div>
                        <div class="d-flex gap-1 mt-2">
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-primary btn-sm flex-grow-1">Details</a>
                            @auth
                                <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="buy_now" value="1">
                                    <button type="submit" class="btn btn-success btn-sm w-100" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                        <i class="bi bi-bag-check"></i> Buy
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-success btn-sm flex-grow-1" onclick="showLoginForBuy({{ $product->id }}, 1)" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                    <i class="bi bi-bag-check"></i> Buy
                                </button>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($categories->count() > 0)
<section class="mb-5">
    <div class="container">
        <h2 class="mb-4">Shop by Category</h2>
        <div class="row">
            @foreach($categories as $category)
            <div class="col-md-4 mb-4">
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                    <div class="card bg-dark text-white category-card">
                        <img src="{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/400x200' }}" class="card-img" alt="{{ $category->name }}">
                        <div class="card-img-overlay d-flex align-items-center justify-content-center">
                            <h3 class="card-title">{{ $category->name }}</h3>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($latestProducts->count() > 0)
<section class="mb-5">
    <div class="container">
        <h2 class="mb-4">Latest Products</h2>
        <div class="row">
            @foreach($latestProducts as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100 product-card">
                    @if($product->sale_price)
                        <span class="badge bg-danger position-absolute" style="top: 10px; right: 10px;">Sale</span>
                    @endif
                    <img src="{{ $product->featured_image ? asset('storage/' . $product->featured_image) : 'https://via.placeholder.com/300x300' }}" class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        <div class="d-flex align-items-center mb-2">
                            @if($product->sale_price)
                                <span class="text-decoration-line-through text-muted me-2">${{ number_format($product->price, 2) }}</span>
                                <span class="text-danger fw-bold">${{ number_format($product->sale_price, 2) }}</span>
                            @else
                                <span class="fw-bold">${{ number_format($product->price, 2) }}</span>
                            @endif
                        </div>
                        <div class="d-flex gap-1 mt-2">
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-primary btn-sm flex-grow-1">Details</a>
                            @auth
                                <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="buy_now" value="1">
                                    <button type="submit" class="btn btn-success btn-sm w-100" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                        <i class="bi bi-bag-check"></i> Buy
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-success btn-sm flex-grow-1" onclick="showLoginForBuy({{ $product->id }}, 1)" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                    <i class="bi bi-bag-check"></i> Buy
                                </button>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

<style>
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
}
.category-card {
    overflow: hidden;
    border-color: #2a2a45;
}
.category-card img {
    transition: transform 0.3s ease;
}
.category-card:hover img {
    transform: scale(1.1);
}
</style>
@endsection
