@extends('frontend.layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">My Orders</h1>

    @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->created_at->format('M j, Y') }}</td>
                        <td>{{ $order->items->count() }} items</td>
                        <td>@peso($order->total, 2)</td>
                        <td>
                            <span class="badge {{ $order->status_badge_class }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-receipt" style="font-size: 4rem;"></i>
            <h3 class="mt-3">No Orders Yet</h3>
            <p>You haven't placed any orders yet.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Start Shopping</a>
        </div>
    @endif
</div>
@endsection
