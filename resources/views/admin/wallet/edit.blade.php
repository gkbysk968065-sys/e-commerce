@extends('admin.layouts.app')

@section('title', 'Edit Wallet')
@section('page-title', 'Edit Wallet')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit me-2"></i>Edit Wallet</h2>
    <a href="{{ route('admin.wallets.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<div class="stats-card">
    <form action="{{ route('admin.wallets.update', $wallet) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="total_earnings" class="form-label">Total Earnings <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control @error('total_earnings') is-invalid @enderror" id="total_earnings" name="total_earnings" value="{{ old('total_earnings', $wallet->total_earnings) }}" required>
                    @error('total_earnings')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="available_balance" class="form-label">Available Balance <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control @error('available_balance') is-invalid @enderror" id="available_balance" name="available_balance" value="{{ old('available_balance', $wallet->available_balance) }}" required>
                    @error('available_balance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="pending_balance" class="form-label">Pending Balance <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control @error('pending_balance') is-invalid @enderror" id="pending_balance" name="pending_balance" value="{{ old('pending_balance', $wallet->pending_balance) }}" required>
                    @error('pending_balance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="withdrawn_amount" class="form-label">Withdrawn Amount <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control @error('withdrawn_amount') is-invalid @enderror" id="withdrawn_amount" name="withdrawn_amount" value="{{ old('withdrawn_amount', $wallet->withdrawn_amount) }}" required>
                    @error('withdrawn_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Wallet</button>
            <a href="{{ route('admin.wallets.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
        </div>
    </form>
</div>
@endsection
