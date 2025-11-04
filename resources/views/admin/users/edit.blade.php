@extends('admin.layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="fas fa-user-edit me-2"></i>Edit User: <span class="text-primary">{{ $user->name }}</span></h2>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Users
    </a>
</div>

<form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors
        </div>
    @endif

    <!-- Basic Details -->
    <div class="stats-card mb-4">
        <div class="d-flex align-items-center mb-3">
            <div class="me-2 text-primary"><i class="fas fa-id-card fa-lg"></i></div>
            <h5 class="mb-0">Basic Details</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="role_id" class="form-label">Role</label>
                @php $isAdminUser = $user->role && $user->role->name === 'admin'; @endphp
                @if($isAdminUser)
                    <select class="form-control" id="role_id" disabled>
                        <option value="{{ $user->role_id }}" selected>Admin</option>
                    </select>
                    <input type="hidden" name="role_id" value="{{ $user->role_id }}">
                    <small class="text-muted">Admin role cannot be changed</small>
                @else
                    <select class="form-control @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" data-role-name="{{ $role->name }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @endif
            </div>
            <div class="col-md-3 d-flex align-items-center">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" id="is_verified" name="is_verified" value="1" {{ old('is_verified', $user->is_verified) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_verified">Admin Verified</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $user->address) }}" placeholder="House no, Street, City, Pincode">
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <!-- Shop Owner Section -->
    <div class="stats-card mb-4" id="shopOwnerGroup" style="display:none;">
        <div class="d-flex align-items-center mb-3">
            <div class="me-2 text-warning"><i class="fas fa-store fa-lg"></i></div>
            <h5 class="mb-0">Shop Owner Details</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Shop Name</label>
                <input type="text" class="form-control @error('shop_name') is-invalid @enderror" name="shop_name" value="{{ old('shop_name', $user->shop_name) }}">
                @error('shop_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Shop Logo</label>
                <input type="file" class="form-control @error('shop_logo') is-invalid @enderror" name="shop_logo" accept="image/*">
                @error('shop_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($user->shop_logo)
                    <small class="text-muted d-block mt-1">Current: {{ $user->shop_logo }}</small>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <input type="text" class="form-control @error('category') is-invalid @enderror" name="category" value="{{ old('category', $user->category) }}" placeholder="Food, Grocery, etc.">
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Aadhar Number</label>
                <input type="text" class="form-control @error('aadhar_number') is-invalid @enderror" name="aadhar_number" value="{{ old('aadhar_number', $user->aadhar_number) }}">
                @error('aadhar_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">GST</label>
                <input type="text" class="form-control @error('gst') is-invalid @enderror" name="gst" value="{{ old('gst', $user->gst) }}">
                @error('gst')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">FSSAI Licence</label>
                <input type="text" class="form-control @error('fssai_license') is-invalid @enderror" name="fssai_license" value="{{ old('fssai_license', $user->fssai_license) }}">
                @error('fssai_license')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <!-- Delivery Section -->
    <div class="stats-card mb-4" id="deliveryGroup" style="display:none;">
        <div class="d-flex align-items-center mb-3">
            <div class="me-2 text-success"><i class="fas fa-motorcycle fa-lg"></i></div>
            <h5 class="mb-0">Delivery Details</h5>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Pan Card</label>
                <input type="text" class="form-control @error('pan_card') is-invalid @enderror" name="pan_card" value="{{ old('pan_card', $user->pan_card) }}">
                @error('pan_card')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Ride Type</label>
                <select class="form-select @error('ride_type') is-invalid @enderror" name="ride_type" id="rideType">
                    <option value="">Select</option>
                    <option value="cycle" {{ old('ride_type', $user->ride_type)=='cycle'?'selected':'' }}>Cycle</option>
                    <option value="bike" {{ old('ride_type', $user->ride_type)=='bike'?'selected':'' }}>Bike</option>
                    <option value="scooty" {{ old('ride_type', $user->ride_type)=='scooty'?'selected':'' }}>Scooty</option>
                </select>
                @error('ride_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6" id="bikeRcCol" style="display:none;">
                <label class="form-label">Bike RC (image)</label>
                <input type="file" class="form-control @error('bike_rc') is-invalid @enderror" name="bike_rc" accept="image/*">
                @error('bike_rc')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6" id="dlCol" style="display:none;">
                <label class="form-label">Driving Licence (image)</label>
                <input type="file" class="form-control @error('driving_licence') is-invalid @enderror" name="driving_licence" accept="image/*">
                @error('driving_licence')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('admin.users.index') }}" class="btn btn-success"><i class="fas fa-times me-1"></i>Cancel</a>
        <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i>Update User</button>
    </div>
</form>

<script>
    function toggleGroups() {
        const sel = document.getElementById('role_id');
        if (!sel || sel.disabled) { return; }
        const option = sel.options[sel.selectedIndex];
        const roleName = option ? option.getAttribute('data-role-name') : '';
        document.getElementById('shopOwnerGroup').style.display = roleName === 'show-owner' ? 'block' : 'none';
        document.getElementById('deliveryGroup').style.display = roleName === 'delivery' ? 'block' : 'none';
        handleRideDocs();
    }
    function handleRideDocs(){
        const val = (document.getElementById('rideType')||{}).value || '';
        const show = (val === 'bike' || val === 'scooty');
        document.getElementById('bikeRcCol').style.display = show ? 'block' : 'none';
        document.getElementById('dlCol').style.display = show ? 'block' : 'none';
    }
    const roleEl = document.getElementById('role_id');
    if (roleEl) roleEl.addEventListener('change', toggleGroups);
    const rt = document.getElementById('rideType'); if (rt) rt.addEventListener('change', handleRideDocs);
    // init
    toggleGroups();
    handleRideDocs();
</script>
@endsection
