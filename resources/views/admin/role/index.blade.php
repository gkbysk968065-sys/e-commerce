@extends('admin.layouts.app')

@section('title', 'Role Management')
@section('page-title', 'Role Management')

@section('content')

<!-- Statistics Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-user-tag"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $roles->count() }}</h3>
                <p>Total Roles</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $roles->where('status', 'active')->count() }}</h3>
                <p>Active Roles</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $roles->where('status', 'inactive')->count() }}</h3>
                <p>Inactive Roles</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $roles->sum(function($role) { return $role->users()->count(); }) }}</h3>
                <p>Total Users</p>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-user-tag me-2"></i>Role Management</h2>
    </div>
    <div>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Add New Role
        </a>
    </div>
</div>

<!-- Search Bar -->
<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.roles.index') }}">
        <div class="position-relative">
            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" 
                   name="search" 
                   class="form-control" 
                   placeholder="Search roles by name..."
                   value="{{ request('search') }}"
                   style="padding-left: 45px;">
        </div>
    </form>
</div>

<div class="stats-card">
    @if($roles->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Users Count</th>
                        <th>Created At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $role->name }}</span>
                            </td>
                            <td>{{ $role->description ?? 'No description' }}</td>
                            <td>
                                @if($role->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $role->users()->count() }}</span>
                            </td>
                            <td>{{ $role->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group gap-2" role="group">
                                    <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-sm btn-outline-info rounded-1" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?')">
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
    @else
        <div class="text-center py-5">
            <i class="fas fa-user-tag fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Roles Found</h5>
            <p class="text-muted">Start by creating your first role.</p>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Create First Role
            </a>
        </div>
    @endif
</div>


@endsection
