@extends('admin.layouts.app')

@section('title', 'Dashboard - ShopHub Admin')
@section('page_title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-white-50 mb-1" style="font-size: 13px;">Today's Orders</p>
                        <h2 class="text-white mb-0" style="font-size: 32px; font-weight: 700;">{{ $todayOrders }}</h2>
                    </div>
                    <div class="stat-icon" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-cart3 text-white"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-white-50" style="font-size: 12px;"><i class="bi bi-arrow-up"></i> vs yesterday</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-white-50 mb-1" style="font-size: 13px;">Today's Revenue</p>
                        <h2 class="text-white mb-0" style="font-size: 32px; font-weight: 700;">@peso($todayRevenue, 0)</h2>
                    </div>
                    <div class="stat-icon" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-currency-exchange text-white"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-white-50" style="font-size: 12px;"><i class="bi bi-arrow-up"></i> vs yesterday</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-white-50 mb-1" style="font-size: 13px;">Total Products</p>
                        <h2 class="text-white mb-0" style="font-size: 32px; font-weight: 700;">{{ $totalProducts }}</h2>
                    </div>
                    <div class="stat-icon" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-box-seam text-white"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-white-50" style="font-size: 12px;">In stock</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-white-50 mb-1" style="font-size: 13px;">Pending Orders</p>
                        <h2 class="text-white mb-0" style="font-size: 32px; font-weight: 700;">{{ $pendingOrders }}</h2>
                    </div>
                    <div class="stat-icon" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-clock text-white"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-white-50" style="font-size: 12px;">Awaiting processing</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="font-weight: 600;">Recent Orders</h5>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="padding: 14px 20px;">Order Number</th>
                                <th style="padding: 14px 20px;">Customer</th>
                                <th style="padding: 14px 20px;">Total</th>
                                <th style="padding: 14px 20px;">Status</th>
                                <th style="padding: 14px 20px;">Date</th>
                                <th style="padding: 14px 20px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td style="padding: 16px 20px;"><strong>{{ $order->order_number }}</strong></td>
                                <td style="padding: 16px 20px;">{{ $order->user->name ?? 'Guest' }}</td>
                                <td style="padding: 16px 20px;"><strong>@peso($order->total, 2)</strong></td>
                                <td style="padding: 16px 20px;">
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
                                </td>
                                <td style="padding: 16px 20px; color: #9898b0;">{{ $order->created_at->format('M j, Y') }}</td>
                                <td style="padding: 16px 20px;">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5" style="color: #6a6a80;">
                                    <i class="bi bi-receipt" style="font-size: 48px;"></i>
                                    <p class="mt-2 mb-0">No orders yet</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="font-weight: 600;">Low Stock Alert</h5>
                <a href="{{ route('admin.products.index') }}?status=low" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($lowStockProducts as $product)
                <div class="d-flex justify-content-between align-items-center p-3" style="border-bottom: 1px solid var(--border-color);">
                    <div>
                        <p class="mb-0 fw-medium">{{ $product->name }}</p>
                        <small style="color: #6a6a80;">SKU: {{ $product->sku }}</small>
                    </div>
                    @if($product->stock_status === 'out_of_stock')
                    <span class="badge" style="background: #3a1a1a; color: #f87171;">Out of Stock</span>
                    @else
                    <span class="badge" style="background: #3a3a1e; color: #fbbf24;">{{ $product->stock_quantity }} left</span>
                    @endif
                </div>
                @empty
                <div class="text-center py-4" style="color: #6a6a80;">
                    <i class="bi bi-check-circle" style="font-size: 48px;"></i>
                    <p class="mt-2 mb-0">All products in stock</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <p class="text-muted mb-2" style="font-size: 13px;">This Week's Revenue</p>
                <h3 class="mb-0" style="color: #10b981; font-weight: 700;">@peso($weekRevenue, 2)</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <p class="text-muted mb-2" style="font-size: 13px;">This Month's Revenue</p>
                <h3 class="mb-0" style="color: #10b981; font-weight: 700;">@peso($monthRevenue, 2)</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <p class="text-muted mb-2" style="font-size: 13px;">This Year's Revenue</p>
                <h3 class="mb-0" style="color: #10b981; font-weight: 700;">@peso($yearRevenue, 2)</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0" style="font-weight: 600;">Overview</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom: 1px solid var(--border-color);">
                    <span style="color: #9898b0;">Total Customers</span>
                    <strong>{{ $totalCustomers }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom: 1px solid var(--border-color);">
                    <span style="color: #9898b0;">Total Categories</span>
                    <strong>{{ $totalCategories }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center py-3">
                    <span style="color: #9898b0;">Total Products</span>
                    <strong>{{ $totalProducts }}</strong>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0" style="font-weight: 600;">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center p-3" style="border-radius: 10px;">
                            <i class="bi bi-plus-circle me-2"></i> Add Product
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center p-3" style="border-radius: 10px;">
                            <i class="bi bi-folder-plus me-2"></i> Add Category
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.coupons.create') }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center p-3" style="border-radius: 10px;">
                            <i class="bi bi-ticket-perforated me-2"></i> Create Coupon
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center p-3" style="border-radius: 10px;">
                            <i class="bi bi-receipt me-2"></i> View Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection