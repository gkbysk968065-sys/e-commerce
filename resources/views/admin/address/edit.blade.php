@extends('admin.layouts.app')

@section('title', 'Edit Address')
@section('page-title', 'Edit Address')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit me-2"></i>Edit Address</h2>
    <a href="{{ route('admin.addresses.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>

<div class="stats-card">
    <form action="{{ route('admin.addresses.update', $address) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                        <option value="home" {{ old('type', $address->type) == 'home' ? 'selected' : '' }}>Home</option>
                        <option value="work" {{ old('type', $address->type) == 'work' ? 'selected' : '' }}>Work</option>
                        <option value="other" {{ old('type', $address->type) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="label" class="form-label">Label</label>
                    <input type="text" class="form-control @error('label') is-invalid @enderror" id="label" name="label" value="{{ old('label', $address->label) }}">
                    @error('label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="address_line1" class="form-label">Address Line 1 <span class="text-danger">*</span></label>
            <textarea class="form-control @error('address_line1') is-invalid @enderror" id="address_line1" name="address_line1" rows="2" required>{{ old('address_line1', $address->address_line1) }}</textarea>
            @error('address_line1')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="address_line2" class="form-label">Address Line 2</label>
            <textarea class="form-control @error('address_line2') is-invalid @enderror" id="address_line2" name="address_line2" rows="2">{{ old('address_line2', $address->address_line2) }}</textarea>
            @error('address_line2')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $address->city) }}" required>
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state', $address->state) }}" required>
                    @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="pincode" class="form-label">Pincode <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('pincode') is-invalid @enderror" id="pincode" name="pincode" value="{{ old('pincode', $address->pincode) }}" required>
                    @error('pincode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Address</button>
            <a href="{{ route('admin.addresses.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
        </div>
    </form>
</div>
@endsection
