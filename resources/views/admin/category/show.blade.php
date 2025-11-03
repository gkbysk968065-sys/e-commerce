@extends('admin.layouts.app')

@section('title', 'Category Details')
@section('page-title', 'Category Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Category: {{ $category->name }}</h2>
    <div>
        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning me-2"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Name:</label>
                <p class="form-control-plaintext"><span class="badge bg-primary fs-6">{{ $category->name }}</span></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <p class="form-control-plaintext">
                    @if($category->status === 'active')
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
        <p class="form-control-plaintext">{{ $category->description ?? 'No description' }}</p>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Sort Order:</label>
                <p class="form-control-plaintext">{{ $category->sort_order }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Menu Items:</label>
                <p class="form-control-plaintext"><span class="badge bg-info">{{ $category->menuItems()->count() }}</span></p>
            </div>
        </div>
    </div>
</div>
@endsection
