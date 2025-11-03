@extends('admin.layouts.app')

@section('title', 'Shop Details')
@section('page-title', 'Shop Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Shop Details: {{ $shop->name }}</h2>
    <div>
        <a href="{{ route('admin.shops.edit', $shop) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-1"></i>Edit Shop
        </a>
        <a href="{{ route('admin.shops.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Shops
        </a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Shop Name:</label>
                <p class="form-control-plaintext">
                    <span class="badge bg-primary fs-6">{{ $shop->name }}</span>
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <p class="form-control-plaintext">
                    @if($shop->status === 'active')
                        <span class="badge bg-success fs-6">Active</span>
                    @elseif($shop->status === 'inactive')
                        <span class="badge bg-secondary fs-6">Inactive</span>
                    @else
                        <span class="badge bg-danger fs-6">Suspended</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Owner:</label>
                <p class="form-control-plaintext">{{ $shop->user->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Email:</label>
                <p class="form-control-plaintext">{{ $shop->email ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Phone:</label>
                <p class="form-control-plaintext">{{ $shop->phone ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Category:</label>
                <p class="form-control-plaintext">{{ $shop->category ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    
    <div class="mb-3">
        <label class="form-label fw-bold">Description:</label>
        <p class="form-control-plaintext">{{ $shop->description ?? 'No description provided' }}</p>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Rating:</label>
                <p class="form-control-plaintext">
                    <span class="badge bg-info">{{ $shop->rating }}</span>
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Total Reviews:</label>
                <p class="form-control-plaintext">{{ $shop->total_reviews }}</p>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Created At:</label>
                <p class="form-control-plaintext">{{ $shop->created_at->format('M d, Y H:i:s') }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Updated At:</label>
                <p class="form-control-plaintext">{{ $shop->updated_at->format('M d, Y H:i:s') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
