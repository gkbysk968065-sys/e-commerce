@extends('admin.layouts.app')

@section('title', 'Address Management')
@section('page-title', 'Address Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-map-marker-alt me-2"></i>Address Management</h2>
    </div>
</div>

<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.addresses.index') }}">
        <div class="position-relative">
            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" name="search" class="form-control" placeholder="Search addresses..." value="{{ request('search') }}" style="padding-left: 45px;">
        </div>
    </form>
</div>

<div class="stats-card">
    @if($addresses->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Type</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Pincode</th>
                        <th>Default</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($addresses as $address)
                        <tr>
                            <td>{{ $address->id }}</td>
                            <td>{{ $address->user->name ?? 'N/A' }}</td>
                            <td><span class="badge bg-info">{{ ucfirst($address->type) }}</span></td>
                            <td>{{ Str::limit($address->address_line1, 30) }}</td>
                            <td>{{ $address->city }}</td>
                            <td>{{ $address->pincode }}</td>
                            <td>
                                @if($address->is_default)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('admin.addresses.show', $address) }}" class="btn btn-sm btn-outline-info rounded-1" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.addresses.edit', $address) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.addresses.destroy', $address) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
        @if($addresses->hasPages())
            <div class="mt-3">{{ $addresses->links() }}</div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Addresses Found</h5>
        </div>
    @endif
</div>
@endsection
