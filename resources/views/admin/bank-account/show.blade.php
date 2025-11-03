@extends('admin.layouts.app')

@section('title', 'Bank Account Details')
@section('page-title', 'Bank Account Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Bank Account Details</h2>
    <div>
        <a href="{{ route('admin.bank-accounts.edit', $bankAccount) }}" class="btn btn-warning me-2"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">User:</label>
                <p class="form-control-plaintext">{{ $bankAccount->user->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Account Holder Name:</label>
                <p class="form-control-plaintext"><strong>{{ $bankAccount->account_holder_name }}</strong></p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Bank Name:</label>
                <p class="form-control-plaintext">{{ $bankAccount->bank_name }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Account Number:</label>
                <p class="form-control-plaintext">****{{ substr($bankAccount->account_number, -4) }}</p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">IFSC Code:</label>
                <p class="form-control-plaintext">{{ $bankAccount->ifsc_code }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Branch Name:</label>
                <p class="form-control-plaintext">{{ $bankAccount->branch_name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <p class="form-control-plaintext">
                    @if($bankAccount->status === 'active')
                        <span class="badge bg-success fs-6">Active</span>
                    @else
                        <span class="badge bg-secondary fs-6">Inactive</span>
                    @endif
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Default:</label>
                <p class="form-control-plaintext">
                    @if($bankAccount->is_default)
                        <span class="badge bg-success fs-6">Yes</span>
                    @else
                        <span class="badge bg-secondary fs-6">No</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
