@extends('admin.layouts.app')

@section('title', 'Shop Management')
@section('page-title', 'Shop Management')

@section('content')

<!-- Statistics Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-store"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $shops->total() }}</h3>
                <p>Total Shops</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $shops->where('status', 'active')->count() }}</h3>
                <p>Active Shops</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $shops->where('status', 'inactive')->count() }}</h3>
                <p>Inactive Shops</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-ban"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $shops->where('status', 'suspended')->count() }}</h3>
                <p>Suspended Shops</p>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-store me-2"></i>Shop Management</h2>
    </div>
    <div>
        <a href="{{ route('admin.shops.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-1"></i>Add New Shop
        </a>
    </div>
</div>

<!-- Search Bar -->
<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.shops.index') }}">
        <div class="position-relative">
            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" 
                   name="search" 
                   class="form-control" 
                   placeholder="Search shops by name, email, or phone..."
                   value="{{ request('search') }}"
                   style="padding-left: 45px;">
        </div>
    </form>
</div>

<div class="stats-card">
    @if($shops->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Owner</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Category</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shops as $shop)
                        <tr>
                            <td>{{ $shop->id }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $shop->name }}</span>
                            </td>
                            <td>{{ $shop->user->name ?? 'N/A' }}</td>
                            <td>{{ $shop->email ?? 'N/A' }}</td>
                            <td>{{ $shop->phone ?? 'N/A' }}</td>
                            <td>{{ $shop->category ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $shop->rating }}</span>
                            </td>
                            <td>
                                @if($shop->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($shop->status === 'inactive')
                                    <span class="badge bg-secondary">Inactive</span>
                                @else
                                    <span class="badge bg-danger">Suspended</span>
                                @endif
                            </td>
                            <td>{{ $shop->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group gap-2" role="group">
                                    <a href="{{ route('admin.shops.show', $shop) }}" class="btn btn-sm btn-outline-info rounded-1" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.shops.edit', $shop) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.shops.destroy', $shop) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this shop?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-1" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($shops->hasPages())
            <div class="mt-3">
                {{ $shops->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-store fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Shops Found</h5>
            <p class="text-muted">Start by creating your first shop.</p>
            <a href="{{ route('admin.shops.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-1"></i>Create First Shop
            </a>
        </div>
    @endif
</div>

@endsection
