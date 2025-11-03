@extends('admin.layouts.app')

@section('title', 'Withdrawal Details')
@section('page-title', 'Withdrawal Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Withdrawal: {{ $withdrawal->withdrawal_number }}</h2>
    <div>
        <a href="{{ route('admin.withdrawals.edit', $withdrawal) }}" class="btn btn-warning me-2"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.withdrawals.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Withdrawal Number:</label>
                <p class="form-control-plaintext"><strong>{{ $withdrawal->withdrawal_number }}</strong></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <p class="form-control-plaintext">
                    <span class="badge bg-primary fs-6">{{ ucfirst($withdrawal->status) }}</span>
                </p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">User:</label>
                <p class="form-control-plaintext">{{ $withdrawal->user->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Amount:</label>
                <p class="form-control-plaintext"><span class="badge bg-success fs-6">₹{{ number_format($withdrawal->amount, 2) }}</span></p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Bank Account:</label>
                <p class="form-control-plaintext">{{ $withdrawal->bankAccount->bank_name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Transaction ID:</label>
                <p class="form-control-plaintext">{{ $withdrawal->transaction_id ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    @if($withdrawal->remarks)
    <div class="mb-3">
        <label class="form-label fw-bold">Remarks:</label>
        <p class="form-control-plaintext">{{ $withdrawal->remarks }}</p>
    </div>
    @endif
</div>
@endsection
