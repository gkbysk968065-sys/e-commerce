@extends('admin.layouts.app')

@section('title', 'Menu Item Management')
@section('page-title', 'Menu Item Management')

@section('content')

<div class="row mt-4">
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-utensils"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $menuItems->total() }}</h3>
                <p>Total Menu Items</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $menuItems->where('status', 'active')->count() }}</h3>
                <p>Active Items</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-store"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $menuItems->groupBy('shop_id')->count() }}</h3>
                <p>Shops</p>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-utensils me-2"></i>Menu Item Management</h2>
    </div>
    <div>
        <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Add New Menu Item
        </a>
    </div>
</div>

<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.menu-items.index') }}">
        <div class="position-relative">
            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" name="search" class="form-control" placeholder="Search menu items..." value="{{ request('search') }}" style="padding-left: 45px;">
        </div>
    </form>
</div>

<div class="stats-card">
    @if($menuItems->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Shop</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Type</th>
                        <th>Available</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menuItems as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->shop->name ?? 'N/A' }}</td>
                            <td><span class="badge bg-info">{{ $item->category->name ?? 'N/A' }}</span></td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td>
                                @if($item->type === 'veg')
                                    <span class="badge bg-success">Veg</span>
                                @else
                                    <span class="badge bg-danger">Non-Veg</span>
                                @endif
                            </td>
                            <td>
                                @if($item->is_available)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('admin.menu-items.show', $item) }}" class="btn btn-sm btn-outline-info rounded-1" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.menu-items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
        @if($menuItems->hasPages())
            <div class="mt-3">{{ $menuItems->links() }}</div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Menu Items Found</h5>
            <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Create First Menu Item</a>
        </div>
    @endif
</div>
@endsection
