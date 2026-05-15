@extends('admin.layouts.app')

@section('title', 'Activity Logs - ShopHub Admin')
@section('page_title', 'Activity Logs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="page-subtitle mb-0">Track all administrative activities</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <form method="GET" class="p-4 border-bottom">
            <div class="row g-3">
                <div class="col-md-3">
                    <select name="action" class="form-select">
                        <option value="">All Actions</option>
                        <option value="created" {{ request('action') === 'created' ? 'selected' : '' }}>Created</option>
                        <option value="updated" {{ request('action') === 'updated' ? 'selected' : '' }}>Updated</option>
                        <option value="deleted" {{ request('action') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="From">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="To">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.logs.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="padding: 16px 20px;">User</th>
                        <th style="padding: 16px 20px;">Action</th>
                        <th style="padding: 16px 20px;">Model</th>
                        <th style="padding: 16px 20px;">IP Address</th>
                        <th style="padding: 16px 20px;">Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td style="padding: 16px 20px;">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-2" style="width: 32px; height: 32px; background: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 12px; font-weight: 600;">
                                    {{ strtoupper(substr($log->user->name ?? 'System', 0, 1)) }}
                                </div>
                                {{ $log->user->name ?? 'System' }}
                            </div>
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($log->action === 'created')
                                <span class="badge" style="background: #1a3a1e; color: #34d399;"><i class="bi bi-plus-circle me-1"></i>Created</span>
                            @elseif($log->action === 'updated')
                                <span class="badge" style="background: #1a2a4e; color: #60a5fa;"><i class="bi bi-pencil me-1"></i>Updated</span>
                            @elseif($log->action === 'deleted')
                                <span class="badge" style="background: #3a1a1a; color: #f87171;"><i class="bi bi-trash me-1"></i>Deleted</span>
                            @else
                                <span class="badge" style="background: #1e1e32; color: #94a3b8;">{{ ucfirst($log->action) }}</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($log->model_type)
                                <span style="font-weight: 500;">{{ class_basename($log->model_type) }}</span>
                                @if($log->model_id)
                                    <span style="color: #9898b0;">#{{ $log->model_id }}</span>
                                @endif
                            @else
                                <span style="color: #6a6a80;">-</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px; color: #9898b0;">{{ $log->ip_address ?? '-' }}</td>
                        <td style="padding: 16px 20px; color: #9898b0;">{{ $log->created_at->format('M j, Y g:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5" style="color: #6a6a80;">
                            <i class="bi bi-clock-history" style="font-size: 48px;"></i>
                            <p class="mt-2 mb-0">No activity logs found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
    <div class="card-footer border-top-0">
        <div class="d-flex justify-content-between align-items-center">
            <span style="color: #9898b0; font-size: 14px;">Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} logs</span>
            {{ $logs->links() }}
        </div>
    </div>
    @endif
</div>
@endsection