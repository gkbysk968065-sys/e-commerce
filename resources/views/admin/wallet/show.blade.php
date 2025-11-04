@extends('admin.layouts.app')

@section('title', 'Wallet Details')
@section('page-title', 'Wallet Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Wallet Details</h2>
    <div>
        <a href="{{ route('admin.wallets.edit', $wallet) }}" class="btn btn-warning me-2"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.wallets.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">User:</label>
                <p class="form-control-plaintext">{{ $wallet->user->name ?? 'N/A' }}</p>
            </div> 
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Total Earnings:</label>
                <p class="form-control-plaintext"><span class="badge bg-info fs-6">₹{{ number_format($wallet->total_earnings, 2) }}</span></p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Available Balance:</label>
                <p class="form-control-plaintext"><span class="badge bg-success fs-6">₹{{ number_format($wallet->available_balance, 2) }}</span></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Pending Balance:</label>
                <p class="form-control-plaintext"><span class="badge bg-warning fs-6">₹{{ number_format($wallet->pending_balance, 2) }}</span></p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Withdrawn Amount:</label>
                <p class="form-control-plaintext">₹{{ number_format($wallet->withdrawn_amount, 2) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
