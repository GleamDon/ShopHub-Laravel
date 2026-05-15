@extends('frontend.layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">My Wishlist</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($wishlists->count() > 0)
        <div class="row">
            @foreach($wishlists as $wishlist)
            @if($wishlist->product)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="{{ $wishlist->product->featured_image ? asset('storage/' . $wishlist->product->featured_image) : 'https://via.placeholder.com/300x300' }}" class="card-img-top" alt="{{ $wishlist->product->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $wishlist->product->name }}</h5>
                        <p class="fw-bold">@peso($wishlist->product->current_price, 2)</p>
                        <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $wishlist->product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-primary btn-sm" {{ $wishlist->product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                Add to Cart
                            </button>
                        </form>
                        <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-heart" style="font-size: 4rem;"></i>
            <h3 class="mt-3">Your Wishlist is Empty</h3>
            <p>Save items you like by clicking the heart icon on products.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Browse Products</a>
        </div>
    @endif
</div>
@endsection
