@extends('admin.layouts.app')

@section('title', 'Categories - ShopHub Admin')
@section('page_title', 'Categories Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="page-subtitle mb-0">Organize your products with categories</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add New Category
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="padding: 16px 20px; width: 80px;">Image</th>
                        <th style="padding: 16px 20px;">Category Name</th>
                        <th style="padding: 16px 20px;">Slug</th>
                        <th style="padding: 16px 20px;">Parent</th>
                        <th style="padding: 16px 20px;">Products</th>
                        <th style="padding: 16px 20px;">Status</th>
                        <th style="padding: 16px 20px; width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td style="padding: 16px 20px;">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div class="d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #1e1e32; border-radius: 8px;">
                                    <i class="bi bi-folder" style="color: #9898b0;"></i>
                                </div>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            <div class="fw-medium">{{ $category->name }}</div>
                        </td>
                        <td style="padding: 16px 20px;"><code style="font-size: 12px;">{{ $category->slug }}</code></td>
                        <td style="padding: 16px 20px;">{{ $category->parent->name ?? '-' }}</td>
                        <td style="padding: 16px 20px;">{{ $category->products_count ?? 0 }}</td>
                        <td style="padding: 16px 20px;">
                            @if($category->is_active)
                                <span class="badge" style="background: #1a3a1e; color: #34d399;">Active</span>
                            @else
                                <span class="badge" style="background: #1e1e32; color: #94a3b8;">Inactive</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            <div class="btn-group">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this category?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5" style="color: #6a6a80;">
                            <i class="bi bi-collection" style="font-size: 48px;"></i>
                            <p class="mt-2 mb-0">No categories found</p>
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm mt-2">Add your first category</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection