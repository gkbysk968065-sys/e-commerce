@extends('admin.layouts.app')

@section('title', 'Edit Withdrawal')
@section('page-title', 'Edit Withdrawal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit me-2"></i>Edit Withdrawal: {{ $withdrawal->withdrawal_number }}</h2>
    <a href="{{ route('admin.withdrawals.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<div class="stats-card">
    <form action="{{ route('admin.withdrawals.update', $withdrawal) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="pending" {{ old('status', $withdrawal->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ old('status', $withdrawal->status) == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ old('status', $withdrawal->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="failed" {{ old('status', $withdrawal->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="cancelled" {{ old('status', $withdrawal->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="transaction_id" class="form-label">Transaction ID</label>
                    <input type="text" class="form-control @error('transaction_id') is-invalid @enderror" id="transaction_id" name="transaction_id" value="{{ old('transaction_id', $withdrawal->transaction_id) }}">
                    @error('transaction_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="remarks" class="form-label">Remarks</label>
            <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3">{{ old('remarks', $withdrawal->remarks) }}</textarea>
            @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Withdrawal</button>
            <a href="{{ route('admin.withdrawals.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
        </div>
    </form>
</div>
@endsection
