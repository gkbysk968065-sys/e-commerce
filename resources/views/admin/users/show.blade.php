@extends('admin.layouts.app')

@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="fas fa-user me-2"></i>User Profile</h2>
    <div class="">
         <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-success">
            <i class="fas fa-edit me-1"></i>Edit User
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary ">
            <i class="fas fa-arrow-left me-1"></i> 
            back
        </a>
    </div>
</div>

<!-- Top Summary Card -->
<div class="stats-card mb-4 p-0">
    <div class="row g-0 align-items-center">
        <div class="col-md-2 d-flex justify-content-center align-items-center p-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:90px;height:90px;background: linear-gradient(135deg,#6a11cb,#2575fc);color:#fff;font-size:36px;">
                {{ strtoupper(substr($user->name,0,1)) }}
            </div>
        </div>
        <div class="col-md-6 p-4">
            <h4 class="mb-1">{{ $user->name }}</h4>
            <div class="text-muted mb-2"><i class="fas fa-envelope me-2"></i>{{ $user->email }}</div>
            <div class="text-muted"><i class="fas fa-phone me-2"></i>{{ $user->phone ?? 'N/A' }}</div>
        </div>
        <div class="col-md-4 p-4">
            <div class="mb-2">
                @php
                    $roleName = $user->role->name ?? null;
                    $roleColor = $roleName === 'admin' ? 'danger' : ($roleName === 'customer' ? 'primary' : ($roleName === 'show-owner' ? 'warning' : ($roleName === 'delivery' ? 'success' : 'secondary')));
                @endphp
                <span class="badge bg-{{ $roleColor }} me-2">
                    {{ $roleName ? ucfirst(str_replace('-', ' ', $roleName)) : 'No Role' }}
                </span>
                {!! $user->is_verified ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-secondary">Not Verified</span>' !!}
            </div>
            <div class="text-muted small"><i class="fas fa-clock me-1"></i>Member since {{ $user->created_at->format('M d, Y') }}</div>
            <div class="text-muted small"><i class="fas fa-sync me-1"></i>Updated {{ $user->updated_at->format('M d, Y') }}</div>
        </div>
    </div>
</div>

<!-- Details Grid -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="stats-card h-100">
            <h6 class="mb-3 text-uppercase text-muted"><i class="fas fa-info-circle me-2"></i>Basic Information</h6>
            <div class="row g-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">User ID</span>
                        <span>#{{ $user->id }}</span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Full Name</span>
                        <span>{{ $user->name }}</span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Email</span>
                        <span>{{ $user->email }}</span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Phone</span>
                        <span>{{ $user->phone ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Address</span>
                        <span class="text-end" style="max-width:60%">{{ $user->address ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="stats-card h-100">
            <h6 class="mb-3 text-uppercase text-muted"><i class="fas fa-shield-alt me-2"></i>Status</h6>
            <div class="row g-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Role</span>
                        <span class="badge bg-{{ $roleColor }}">{{ $roleName ? ucfirst(str_replace('-', ' ', $roleName)) : 'No Role' }}</span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Verification</span>
                        {!! $user->is_verified ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-secondary">Not Verified</span>' !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Conditional Sections -->
@if($roleName === 'show-owner')
<div class="stats-card mt-4">
    <h6 class="mb-3 text-uppercase text-muted"><i class="fas fa-store me-2"></i>Shop Owner Details</h6>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted">Shop Name</span>
                <span>{{ $user->shop_name ?? 'N/A' }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted">Category</span>
                <span>{{ $user->category ?? 'N/A' }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted">Aadhar Number</span>
                <span>{{ $user->aadhar_number ?? 'N/A' }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted">GST</span>
                <span>{{ $user->gst ?? 'N/A' }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-between py-2">
                <span class="text-muted">FSSAI Licence</span>
                <span>{{ $user->fssai_license ?? 'N/A' }}</span>
            </div>
        </div>
    </div>
</div>
@endif

@if($roleName === 'delivery')
<div class="stats-card mt-4">
    <h6 class="mb-3 text-uppercase text-muted"><i class="fas fa-motorcycle me-2"></i>Delivery Details</h6>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted">Aadhar Number</span>
                <span>{{ $user->aadhar_number ?? 'N/A' }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted">Pan Card</span>
                <span>{{ $user->pan_card ?? 'N/A' }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-between py-2">
                <span class="text-muted">Ride Type</span>
                <span>{{ $user->ride_type ?? 'N/A' }}</span>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
