@extends('admin.layouts.app')

@section('title', 'Role Details')
@section('page-title', 'Role Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Role Details: {{ $role->name }}</h2>
    <div>
        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-1"></i>Edit Role
        </a>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Roles
        </a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Role Name:</label>
                <p class="form-control-plaintext">
                    <span class="badge bg-primary fs-6">{{ $role->name }}</span>
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <p class="form-control-plaintext">
                    @if($role->status === 'active')
                        <span class="badge bg-success fs-6">Active</span>
                    @else
                        <span class="badge bg-secondary fs-6">Inactive</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    
    <div class="mb-3">
        <label class="form-label fw-bold">Description:</label>
        <p class="form-control-plaintext">
            {{ $role->description ?? 'No description provided' }}
        </p>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Created At:</label>
                <p class="form-control-plaintext">{{ $role->created_at->format('M d, Y H:i:s') }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Updated At:</label>
                <p class="form-control-plaintext">{{ $role->updated_at->format('M d, Y H:i:s') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Users with this role -->
<div class="stats-card mt-4">
    <h5 class="mb-3">
        <i class="fas fa-users me-1"></i>Users with this Role ({{ $role->users()->count() }})
    </h5>
    
    @if($role->users()->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($role->users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? 'N/A' }}</td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info" title="View User">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-4">
            <i class="fas fa-users fa-2x text-muted mb-3"></i>
            <p class="text-muted">No users assigned to this role.</p>
        </div>
    @endif
</div>
@endsection
