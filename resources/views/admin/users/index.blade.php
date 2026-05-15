@extends('admin.layouts.app')

@section('title', 'Customers - ShopHub Admin')
@section('page_title', 'Customer Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="page-subtitle mb-0">Manage registered customers</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <form method="GET" class="p-4 border-bottom">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name or email..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="padding: 16px 20px;">Customer</th>
                        <th style="padding: 16px 20px;">Email</th>
                        <th style="padding: 16px 20px;">Orders</th>
                        <th style="padding: 16px 20px;">Status</th>
                        <th style="padding: 16px 20px;">Joined</th>
                        <th style="padding: 16px 20px; width: 80px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td style="padding: 16px 20px;">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3" style="width: 40px; height: 40px; background: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 600;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="fw-medium">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td style="padding: 16px 20px;">{{ $user->email }}</td>
                        <td style="padding: 16px 20px;">{{ $user->orders->count() }} orders</td>
                        <td style="padding: 16px 20px;">
                            @if($user->is_active)
                                <span class="badge" style="background: #1a3a1e; color: #34d399;">Active</span>
                            @else
                                <span class="badge" style="background: #3a1a1a; color: #f87171;">Inactive</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px; color: #9898b0;">{{ $user->created_at->format('M j, Y') }}</td>
                        <td style="padding: 16px 20px;">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color: #6a6a80;">
                            <i class="bi bi-people" style="font-size: 48px;"></i>
                            <p class="mt-2 mb-0">No customers found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer border-top-0">
        <div class="d-flex justify-content-between align-items-center">
            <span style="color: #9898b0; font-size: 14px;">Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} customers</span>
            {{ $users->links() }}
        </div>
    </div>
    @endif
</div>
@endsection