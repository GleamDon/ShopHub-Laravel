@extends('frontend.layouts.app')

@section('title', 'Products')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header">Categories</div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><a href="{{ route('products.index') }}" class="text-decoration-none {{ !request('category') ? 'fw-bold' : '' }}">All Products</a></li>
                        @foreach($categories as $cat)
                            <li class="ms-2">
                                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="text-decoration-none {{ request('category') == $cat->slug ? 'fw-bold' : '' }}">{{ $cat->name }}</a>
                                @if($cat->children->count() > 0)
                                    <ul class="list-unstyled ms-3">
                                        @foreach($cat->children as $child)
                                            <li><a href="{{ route('products.index', ['category' => $child->slug]) }}" class="text-decoration-none small">{{ $child->name }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Products</h1>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Sort by: {{ request('sort') ? ucfirst(str_replace('_', ' ', request('sort'))) : 'Newest' }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}">Newest</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}">Price: Low to High</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}">Price: High to Low</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'name']) }}">Name: A-Z</a></li>
                    </ul>
                </div>
            </div>

            @if($products->count() > 0)
                <div class="row">
                    @foreach($products as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 product-card">
                            @if($product->sale_price)
                                <span class="badge bg-danger position-absolute" style="top: 10px; right: 10px;">-{{ $product->discount_percent }}%</span>
                            @endif
                            <a href="{{ route('products.show', $product->slug) }}">
                                <img src="{{ $product->featured_image ? asset('storage/' . $product->featured_image) : 'https://via.placeholder.com/300x300' }}" class="card-img-top" alt="{{ $product->name }}">
                            </a>
                            <div class="card-body">
                                <p class="text-muted small mb-1">{{ $product->category->name ?? 'Uncategorized' }}</p>
                                <h5 class="card-title">
                                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none" style="color: #e0e0ec;">{{ $product->name }}</a>
                                </h5>
                                <div class="d-flex align-items-center mb-2">
                                    @if($product->sale_price)
                                        <span class="text-decoration-line-through text-muted me-2">@peso($product->price, 2)</span>
                                        <span class="text-danger fw-bold">@peso($product->sale_price, 2)</span>
                                    @else
                                        <span class="fw-bold">@peso($product->price, 2)</span>
                                    @endif
                                </div>
                                @if($product->stock_status === 'out_of_stock')
                                    <span class="badge bg-secondary">Out of Stock</span>
                                @elseif($product->stock_status === 'low_stock')
                                    <span class="badge bg-warning">Low Stock</span>
                                @endif
                            </div>
                            <div class="card-footer border-top-0">
                                @auth
                                    <div class="d-flex gap-1">
                                        <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-sm w-100" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                                <i class="bi bi-cart-plus"></i> Cart
                                            </button>
                                        </form>
                                        <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <input type="hidden" name="buy_now" value="1">
                                            <button type="submit" class="btn btn-success btn-sm w-100" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                                <i class="bi bi-bag-check"></i> Buy
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="d-flex gap-1">
                                        <button type="button" class="btn btn-primary btn-sm flex-grow-1" onclick="showLoginForCart({{ $product->id }}, 1)" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                            <i class="bi bi-cart-plus"></i> Cart
                                        </button>
                                        <button type="button" class="btn btn-success btn-sm flex-grow-1" onclick="showLoginForBuy({{ $product->id }}, 1)" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                            <i class="bi bi-bag-check"></i> Buy
                                        </button>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @else
                <div class="alert alert-info">No products found.</div>
            @endif
        </div>
    </div>
</div>

<style>
.product-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}
</style>
@endsection
