@extends('admin.layouts.app')

@section('title', 'Review Details')
@section('page-title', 'Review Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Review Details</h2>
    <div>
        <a href="{{ route('admin.reviews.edit', $review) }}" class="btn btn-warning me-2"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Customer:</label>
                <p class="form-control-plaintext">{{ $review->user->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Shop:</label>
                <p class="form-control-plaintext">{{ $review->shop->name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Rating:</label>
        <p class="form-control-plaintext">
            @for($i = 1; $i <= 5; $i++)
                <i class="fas fa-star fa-lg {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
            @endfor
            <span class="badge bg-info ms-2 fs-6">{{ $review->rating }}/5</span>
        </p>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Comment:</label>
        <p class="form-control-plaintext">{{ $review->comment ?? 'No comment provided' }}</p>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <p class="form-control-plaintext">
                    @if($review->status === 'active')
                        <span class="badge bg-success fs-6">Active</span>
                    @else
                        <span class="badge bg-secondary fs-6">Hidden</span>
                    @endif
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Created At:</label>
                <p class="form-control-plaintext">{{ $review->created_at->format('M d, Y H:i:s') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
