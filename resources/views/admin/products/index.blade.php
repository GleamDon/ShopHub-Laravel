@extends('admin.layouts.app')

@section('title', 'Products - ShopHub Admin')
@section('page_title', 'Products Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="page-subtitle mb-0">Manage your product inventory</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add New Product
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <form method="GET" class="p-4 border-bottom">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search products..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach(\App\Models\Category::all() as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="padding: 16px 20px; width: 80px;">Image</th>
                        <th style="padding: 16px 20px;">Product Name</th>
                        <th style="padding: 16px 20px;">SKU</th>
                        <th style="padding: 16px 20px;">Category</th>
                        <th style="padding: 16px 20px;">Price</th>
                        <th style="padding: 16px 20px;">Stock</th>
                        <th style="padding: 16px 20px;">Status</th>
                        <th style="padding: 16px 20px; width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td style="padding: 16px 20px;">
                            <img src="{{ $product->featured_image ? asset('storage/' . $product->featured_image) : 'https://via.placeholder.com/50' }}" 
                                 alt="{{ $product->name }}" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                        </td>
                        <td style="padding: 16px 20px;">
                            <div class="fw-medium">{{ $product->name }}</div>
                            @if($product->is_featured)
                                <span class="badge mt-1" style="background: #3a3a1e; color: #fbbf24; font-size: 11px;">Featured</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;"><code style="font-size: 12px;">{{ $product->sku }}</code></td>
                        <td style="padding: 16px 20px;">{{ $product->category->name ?? '-' }}</td>
                        <td style="padding: 16px 20px;">
                            @if($product->sale_price)
                                <div class="text-decoration-line-through small" style="color: #6a6a80;">@peso($product->price)</div>
                                <div class="fw-bold text-danger">@peso($product->sale_price)</div>
                            @else
                                <div class="fw-bold">@peso($product->price)</div>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($product->stock_status === 'out_of_stock')
                                <span class="badge" style="background: #3a1a1a; color: #f87171;">Out of Stock</span>
                            @elseif($product->stock_status === 'low_stock')
                                <span class="badge" style="background: #3a3a1e; color: #fbbf24;">{{ $product->stock_quantity }} (Low)</span>
                            @else
                                <span class="badge" style="background: #1a3a1e; color: #34d399;">{{ $product->stock_quantity }} in stock</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($product->is_active)
                                <span class="badge" style="background: #1a3a1e; color: #34d399;">Active</span>
                            @else
                                <span class="badge" style="background: #1e1e32; color: #94a3b8;">Inactive</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            <div class="btn-group">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color: #6a6a80;">
                            <i class="bi bi-box-seam" style="font-size: 48px;"></i>
                            <p class="mt-2 mb-0">No products found</p>
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm mt-2">Add your first product</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
    <div class="card-footer border-top-0">
        <div class="d-flex justify-content-between align-items-center">
            <span style="color: #9898b0; font-size: 14px;">Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products</span>
            {{ $products->links() }}
        </div>
    </div>
    @endif
</div>
@endsection