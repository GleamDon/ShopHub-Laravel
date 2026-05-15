@extends('frontend.layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <img src="{{ $product->featured_image ? asset('storage/' . $product->featured_image) : 'https://via.placeholder.com/500x500' }}" class="card-img-top" alt="{{ $product->name }}">
            </div>
        </div>
        <div class="col-md-6">
            <h1 class="mb-2">{{ $product->name }}</h1>
            <p class="text-muted">SKU: {{ $product->sku }}</p>
            
            <div class="mb-3">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= round($product->average_rating))
                        <i class="bi bi-star-fill text-warning"></i>
                    @else
                        <i class="bi bi-star text-warning"></i>
                    @endif
                @endfor
                <span class="text-muted">({{ $product->review_count }} reviews)</span>
            </div>

            <div class="mb-3">
                @if($product->sale_price)
                    <span class="display-6 text-decoration-line-through text-muted">@peso($product->price)</span>
                    <span class="display-6 text-danger fw-bold ms-2">@peso($product->sale_price)</span>
                    <span class="badge bg-danger ms-2">Save {{ $product->discount_percent }}%</span>
                @else
                    <span class="display-6 fw-bold">@peso($product->price)</span>
                @endif
            </div>

            <p class="mb-3">
                @if($product->stock_status === 'in_stock')
                    <span class="text-success"><i class="bi bi-check-circle"></i> In Stock</span>
                @elseif($product->stock_status === 'low_stock')
                    <span class="text-warning"><i class="bi bi-exclamation-circle"></i> Only {{ $product->stock_quantity }} left</span>
                @else
                    <span class="text-danger"><i class="bi bi-x-circle"></i> Out of Stock</span>
                @endif
            </p>

            @if($product->short_description)
                <p class="mb-3">{{ $product->short_description }}</p>
            @endif

            <div class="mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-auto">
                        <label class="form-label">Quantity</label>
                        <input type="number" id="cartQuantity" class="form-control" value="1" min="1" max="{{ $product->stock_quantity }}">
                    </div>
                    <div class="col d-flex gap-2">
                        @auth
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" id="authCartQuantity" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-lg w-100" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" id="authBuyQuantity" name="quantity" value="1">
                                <input type="hidden" name="buy_now" value="1">
                                <button type="submit" class="btn btn-success btn-lg w-100" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                    <i class="bi bi-bag-check"></i> Buy Now
                                </button>
                            </form>
                            <script>
                                document.getElementById('cartQuantity').addEventListener('change', function() {
                                    document.getElementById('authCartQuantity').value = this.value;
                                    document.getElementById('authBuyQuantity').value = this.value;
                                });
                            </script>
                        @else
                            <button type="button" class="btn btn-primary btn-lg flex-grow-1" onclick="showLoginForCart({{ $product->id }}, document.getElementById('cartQuantity').value)" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                            <button type="button" class="btn btn-success btn-lg flex-grow-1" onclick="showLoginForBuy({{ $product->id }}, document.getElementById('cartQuantity').value)" {{ $product->stock_status === 'out_of_stock' ? 'disabled' : '' }}>
                                <i class="bi bi-bag-check"></i> Buy Now
                            </button>
                        @endauth
                    </div>
                </div>
            </div>

            @auth
            <form action="{{ route('wishlist.store') }}" method="POST" class="mb-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="btn btn-outline-secondary">
                    <i class="bi bi-heart"></i> Add to Wishlist
                </button>
            </form>
            @endauth

            <hr>

            <div class="mb-3">
                <strong>Description:</strong>
                <p>{{ $product->description }}</p>
            </div>
        </div>
    </div>

    @if($relatedProducts->count() > 0)
    <section class="mt-5">
        <h3 class="mb-4">Related Products</h3>
        <div class="row">
            @foreach($relatedProducts as $related)
            <div class="col-md-3">
                <div class="card">
                    <img src="{{ $related->featured_image ? asset('storage/' . $related->featured_image) : 'https://via.placeholder.com/200x200' }}" class="card-img-top" alt="{{ $related->name }}">
                    <div class="card-body">
                        <h6><a href="{{ route('products.show', $related->slug) }}" class="text-decoration-none">{{ $related->name }}</a></h6>
                        <p class="fw-bold">@peso($related->current_price, 2)</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($product->reviews->count() > 0)
    <section class="mt-5">
        <h3 class="mb-4">Customer Reviews</h3>
        @foreach($product->reviews as $review)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $review->user->name }}</strong>
                        <div class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <i class="bi bi-star-fill"></i>
                                @else
                                    <i class="bi bi-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                </div>
                @if($review->title)
                    <h6 class="mt-2">{{ $review->title }}</h6>
                @endif
                @if($review->comment)
                    <p class="mt-2 mb-0">{{ $review->comment }}</p>
                @endif
            </div>
        </div>
        @endforeach
    </section>
    @endif

    @auth
    <section class="mt-5">
        <h3 class="mb-4">Write a Review</h3>
        <form action="{{ route('reviews.store', $product->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Rating</label>
                <select name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                    <option value="">Select rating</option>
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Very Good</option>
                    <option value="3">3 - Average</option>
                    <option value="2">2 - Poor</option>
                    <option value="1">1 - Terrible</option>
                </select>
                @error('rating')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Title (optional)</label>
                <input type="text" name="title" class="form-control" placeholder="Review title">
            </div>
            <div class="mb-3">
                <label class="form-label">Comment (optional)</label>
                <textarea name="comment" class="form-control" rows="4" placeholder="Share your experience"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Review</button>
        </form>
    </section>
    @endauth
</div>
@endsection
