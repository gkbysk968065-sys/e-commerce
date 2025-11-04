@extends('admin.layouts.app')

@section('title', 'Bank Account Management')
@section('page-title', 'Bank Account Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-university me-2"></i>Bank Account Management</h2>
    </div>
    <div>
        <a href="{{ route('admin.bank-accounts.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-1"></i>Add New Bank Account
        </a>
    </div>
</div>

<div class="stats-card mb-4">
    <form method="GET" action="{{ route('admin.bank-accounts.index') }}">
        <div class="position-relative">
            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" name="search" class="form-control" placeholder="Search bank accounts..." value="{{ request('search') }}" style="padding-left: 45px;">
        </div>
    </form>
</div>

<div class="stats-card">
    @if($bankAccounts->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Account Holder</th>
                        <th>Bank Name</th>
                        <th>Account Number</th>
                        <th>IFSC Code</th>
                        <th>Default</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bankAccounts as $account)
                        <tr>
                            <td>{{ $account->id }}</td>
                            <td>{{ $account->user->name ?? 'N/A' }}</td>
                            <td>{{ $account->account_holder_name }}</td>
                            <td>{{ $account->bank_name }}</td>
                            <td>{{ substr($account->account_number, -4) }}****</td>
                            <td>{{ $account->ifsc_code }}</td>
                            <td>
                                @if($account->is_default)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                @if($account->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('admin.bank-accounts.show', $account) }}" class="btn btn-sm btn-outline-info rounded-1" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.bank-accounts.edit', $account) }}" class="btn btn-sm btn-outline-primary rounded-1" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.bank-accounts.destroy', $account) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
        @if($bankAccounts->hasPages())
            <div class="mt-3">{{ $bankAccounts->links() }}</div>
        @endif
    @else
        <div class="text-center py-5">
            <i class="fas fa-university fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Bank Accounts Found</h5>
            <a href="{{ route('admin.bank-accounts.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Create First Bank Account</a>
        </div>
    @endif
</div>
@endsection
