@extends('admin.layouts.app')

@section('title', 'Withdrawal Management')
@section('page-title', 'Withdrawal Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-money-bill-wave me-2"></i>Withdrawal Management</h2>
    </div>
</div>

<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.withdrawals.index') }}">
        <div class="row">
            <div class="col-md-8">
                <div class="position-relative">
                    <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search withdrawals..." value="{{ request('search') }}" style="padding-left: 45px;">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
        </div>
    </form>
</div>

<div class="stats-card">
    @if($withdrawals->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Withdrawal #</th>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Transaction ID</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($withdrawals as $withdrawal)
                        <tr>
                            <td><strong>{{ $withdrawal->withdrawal_number }}</strong></td>
                            <td>{{ $withdrawal->user->name ?? 'N/A' }}</td>
                            <td>₹{{ number_format($withdrawal->amount, 2) }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'completed' => 'success',
                                        'failed' => 'danger',
                                        'cancelled' => 'secondary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$withdrawal->status] ?? 'secondary' }}">{{ ucfirst($withdrawal->status) }}</span>
                            </td>
                            <td>{{ $withdrawal->transaction_id ?? 'N/A' }}</td>
                            <td>{{ $withdrawal->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('admin.withdrawals.show', $withdrawal) }}" class="btn btn-sm btn-outline-info rounded-1" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.withdrawals.edit', $withdrawal) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit"><i class="fas fa-edit"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($withdrawals->hasPages())
            <div class="mt-3">{{ $withdrawals->links() }}</div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Withdrawals Found</h5>
        </div>
    @endif
</div>
@endsection
