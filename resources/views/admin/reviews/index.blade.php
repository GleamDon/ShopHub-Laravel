@extends('admin.layouts.app')

@section('title', 'Reviews - ShopHub Admin')
@section('page_title', 'Review Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="page-subtitle mb-0">Manage customer product reviews</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <form method="GET" class="p-4 border-bottom">
            <div class="row g-3">
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="padding: 16px 20px;">Product</th>
                        <th style="padding: 16px 20px;">Customer</th>
                        <th style="padding: 16px 20px;">Rating</th>
                        <th style="padding: 16px 20px;">Review</th>
                        <th style="padding: 16px 20px;">Status</th>
                        <th style="padding: 16px 20px;">Date</th>
                        <th style="padding: 16px 20px; width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                    <tr>
                        <td style="padding: 16px 20px;">{{ $review->product->name ?? 'N/A' }}</td>
                        <td style="padding: 16px 20px;">{{ $review->user->name ?? 'N/A' }}</td>
                        <td style="padding: 16px 20px;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <i class="bi bi-star-fill text-warning"></i>
                                @else
                                    <i class="bi bi-star" style="color: #d1d5db;"></i>
                                @endif
                            @endfor
                            <span class="ms-1" style="color: #64748b;">{{ $review->rating }}/5</span>
                        </td>
                        <td style="padding: 16px 20px;">
                            <div class="fw-medium">{{ $review->title ?? '' }}</div>
                            <small style="color: #9898b0;">{{ Str::limit($review->comment, 50) }}</small>
                        </td>
                        <td style="padding: 16px 20px;">
                                @if($review->is_approved)
                                <span class="badge" style="background: #1a3a1e; color: #34d399;">Approved</span>
                            @else
                                <span class="badge" style="background: #3a3a1e; color: #fbbf24;">Pending</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px; color: #9898b0;">{{ $review->created_at->format('M j, Y') }}</td>
                        <td style="padding: 16px 20px;">
                            <div class="btn-group">
                                @if(!$review->is_approved)
                                    <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Approve">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.reviews.disapprove', $review->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Disapprove">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this review?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5" style="color: #6a6a80;">
                            <i class="bi bi-star-half" style="font-size: 48px;"></i>
                            <p class="mt-2 mb-0">No reviews found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($reviews->hasPages())
    <div class="card-footer border-top-0">
        <div class="d-flex justify-content-between align-items-center">
            <span style="color: #9898b0; font-size: 14px;">Showing {{ $reviews->firstItem() }} to {{ $reviews->lastItem() }} of {{ $reviews->total() }} reviews</span>
            {{ $reviews->links() }}
        </div>
    </div>
    @endif
</div>
@endsection