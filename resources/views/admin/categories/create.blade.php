@extends('admin.layouts.app')

@section('title', 'Add New Category - ShopHub Admin')
@section('page_title', 'Add New Category')

@section('content')
<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header" style="font-weight: 600;">
                    <i class="bi bi-collection me-2"></i>Category Information
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label fw-medium">Category Name *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter category name" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium">Parent Category</label>
                        <select name="parent_id" class="form-select">
                            <option value="">None (Top Level)</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Leave empty for top-level category</small>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Category description">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header" style="font-weight: 600;">
                    <i class="bi bi-image me-2"></i>Category Image
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Upload Image</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="text-center p-4 border rounded" style="border-style: dashed; border-color: #2a2a45; background: #121222;">
                        <i class="bi bi-cloud-upload" style="font-size: 48px; color: #6a6a80;"></i>
                        <p class="mb-0 mt-2" style="color: #9898b0;">Click to upload</p>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header" style="font-weight: 600;">
                    <i class="bi bi-sliders me-2"></i>Settings
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
                        <small class="text-muted">Display order (lower numbers appear first)</small>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>Create Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Cancel
                </a>
            </div>
        </div>
    </div>
</form>
@endsection