@extends('admin.layouts.app')

@section('title', 'Menu Item Details')
@section('page-title', 'Menu Item Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Menu Item: {{ $menuItem->name }}</h2>
    <div>
        <a href="{{ route('admin.menu-items.edit', $menuItem) }}" class="btn btn-warning me-2"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.menu-items.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Name:</label>
                <p class="form-control-plaintext"><strong>{{ $menuItem->name }}</strong></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Price:</label>
                <p class="form-control-plaintext"><span class="badge bg-success fs-6">₹{{ number_format($menuItem->price, 2) }}</span></p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Shop:</label>
                <p class="form-control-plaintext">{{ $menuItem->shop->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Category:</label>
                <p class="form-control-plaintext"><span class="badge bg-info">{{ $menuItem->category->name ?? 'N/A' }}</span></p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Type:</label>
                <p class="form-control-plaintext">
                    @if($menuItem->type === 'veg')
                        <span class="badge bg-success fs-6">Veg</span>
                    @else
                        <span class="badge bg-danger fs-6">Non-Veg</span>
                    @endif
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <p class="form-control-plaintext">
                    @if($menuItem->status === 'active')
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
        <p class="form-control-plaintext">{{ $menuItem->description ?? 'No description' }}</p>
    </div>
</div>
@endsection
