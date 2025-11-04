@extends('admin.layouts.app')

@section('title', 'Category Management')
@section('page-title', 'Category Management')

@section('content')

<div class="row mt-4">
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $categories->total() }}</h3>
                <p>Total Categories</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $categories->where('status', 'active')->count() }}</h3>
                <p>Active Categories</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $categories->where('status', 'inactive')->count() }}</h3>
                <p>Inactive Categories</p>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-tags me-2"></i>Category Management</h2>
    </div>
    <div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-1"></i>Add New Category
        </a>
    </div>
</div>

<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.categories.index') }}">
        <div class="position-relative">
            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" name="search" class="form-control" placeholder="Search categories..." value="{{ request('search') }}" style="padding-left: 45px;">
        </div>
    </form>
</div>

<div class="stats-card">
    @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Menu Items</th>
                        <th>Created At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td><span class="badge bg-primary">{{ $category->name }}</span></td>
                            <td>{{ Str::limit($category->description ?? 'No description', 50) }}</td>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                @if($category->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td><span class="badge bg-info">{{ $category->menuItems()->count() }}</span></td>
                            <td>{{ $category->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-sm btn-outline-info rounded-1" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-1" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="mt-3">{{ $categories->links() }}</div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Categories Found</h5>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Create First Category</a>
        </div>
    @endif
</div>
@endsection
