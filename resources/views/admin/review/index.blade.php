@extends('admin.layouts.app')

@section('title', 'Review Management')
@section('page-title', 'Review Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-star me-2"></i>Review Management</h2>
    </div>
</div>

<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.reviews.index') }}">
        <div class="position-relative">
            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" name="search" class="form-control" placeholder="Search reviews..." value="{{ request('search') }}" style="padding-left: 45px;">
        </div>
    </form>
</div>

<div class="stats-card">
    @if($reviews->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Shop</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>{{ $review->user->name ?? 'N/A' }}</td>
                            <td>{{ $review->shop->name ?? 'N/A' }}</td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                                <span class="badge bg-info ms-2">{{ $review->rating }}</span>
                            </td>
                            <td>{{ Str::limit($review->comment ?? 'No comment', 50) }}</td>
                            <td>
                                @if($review->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Hidden</span>
                                @endif
                            </td>
                            <td>{{ $review->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('admin.reviews.show', $review) }}" class="btn btn-sm btn-outline-info rounded-1" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.reviews.edit', $review) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
        @if($reviews->hasPages())
            <div class="mt-3">{{ $reviews->links() }}</div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-star fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Reviews Found</h5>
        </div>
    @endif
</div>
@endsection
