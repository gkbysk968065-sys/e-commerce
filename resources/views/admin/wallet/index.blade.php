@extends('admin.layouts.app')

@section('title', 'Wallet Management')
@section('page-title', 'Wallet Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-wallet me-2"></i>Wallet Management</h2>
    </div>
</div>

<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.wallets.index') }}">
        <div class="position-relative">
            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" name="search" class="form-control" placeholder="Search wallets..." value="{{ request('search') }}" style="padding-left: 45px;">
        </div>
    </form>
</div>

<div class="stats-card">
    @if($wallets->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Total Earnings</th>
                        <th>Available Balance</th>
                        <th>Pending Balance</th>
                        <th>Withdrawn Amount</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wallets as $wallet)
                        <tr>
                            <td>{{ $wallet->id }}</td>
                            <td>{{ $wallet->user->name ?? 'N/A' }}</td>
                            <td>₹{{ number_format($wallet->total_earnings, 2) }}</td>
                            <td><span class="badge bg-success">₹{{ number_format($wallet->available_balance, 2) }}</span></td>
                            <td>₹{{ number_format($wallet->pending_balance, 2) }}</td>
                            <td>₹{{ number_format($wallet->withdrawn_amount, 2) }}</td>
                            <td class="text-end">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('admin.wallets.show', $wallet) }}" class="btn btn-sm btn-outline-info rounded-1" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.wallets.edit', $wallet) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit"><i class="fas fa-edit"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($wallets->hasPages())
            <div class="mt-3">{{ $wallets->links() }}</div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-wallet fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Wallets Found</h5>
        </div>
    @endif
</div>
@endsection
