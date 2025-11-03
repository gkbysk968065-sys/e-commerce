@extends('admin.layouts.app')

@section('title', 'Address Details')
@section('page-title', 'Address Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Address Details</h2>
    <div>
        <a href="{{ route('admin.addresses.edit', $address) }}" class="btn btn-warning me-2"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.addresses.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">User:</label>
                <p class="form-control-plaintext">{{ $address->user->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Type:</label>
                <p class="form-control-plaintext"><span class="badge bg-info">{{ ucfirst($address->type) }}</span></p>
            </div>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Address:</label>
        <p class="form-control-plaintext">{{ $address->address_line1 }}<br>{{ $address->address_line2 }}</p>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label fw-bold">City:</label>
                <p class="form-control-plaintext">{{ $address->city }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label fw-bold">State:</label>
                <p class="form-control-plaintext">{{ $address->state }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label fw-bold">Pincode:</label>
                <p class="form-control-plaintext">{{ $address->pincode }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
