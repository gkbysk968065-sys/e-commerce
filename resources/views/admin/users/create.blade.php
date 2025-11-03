@extends('admin.layouts.app')

@section('title', 'Add New User')
@section('page-title', 'Add New User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user-plus me-2"></i>Add New User</h2>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Users
    </a>
</div>

<div class="stats-card">
    <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" 
                           class="form-control @error('phone') is-invalid @enderror" 
                           id="phone" 
                           name="phone" 
                           value="{{ old('phone') }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="mb-3">
                    <label for="role_id" class="form-label">Role</label>
                    <select class="form-control @error('role_id') is-invalid @enderror" 
                            id="role_id" 
                            name="role_id" 
                            required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" 
                                    data-role-name="{{ $role->name }}"
                                    {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" id="is_verified" name="is_verified" value="1" {{ old('is_verified') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_verified">Admin Verified</label>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}" placeholder="Full address">
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <hr>
        <h5 class="mb-3">Shop Owner (Optional)</h5>
        <div id="shopOwnerGroup" style="display:none;">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Shop Name</label>
                        <input type="text" class="form-control @error('shop_name') is-invalid @enderror" name="shop_name" value="{{ old('shop_name') }}">
                        @error('shop_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Shop Logo</label>
                        <input type="file" class="form-control @error('shop_logo') is-invalid @enderror" name="shop_logo" accept="image/*">
                        @error('shop_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" class="form-control @error('category') is-invalid @enderror" name="category" value="{{ old('category') }}">
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Aadhar Number</label>
                        <input type="text" class="form-control @error('aadhar_number') is-invalid @enderror" name="aadhar_number" value="{{ old('aadhar_number') }}">
                        @error('aadhar_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">GST</label>
                        <input type="text" class="form-control @error('gst') is-invalid @enderror" name="gst" value="{{ old('gst') }}">
                        @error('gst')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">FSSAI Licence</label>
                        <input type="text" class="form-control @error('fssai_license') is-invalid @enderror" name="fssai_license" value="{{ old('fssai_license') }}">
                        @error('fssai_license')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <h5 class="mb-3">Delivery (Optional)</h5>
        <div id="deliveryGroup" style="display:none;">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Pan Card</label>
                        <input type="text" class="form-control @error('pan_card') is-invalid @enderror" name="pan_card" value="{{ old('pan_card') }}">
                        @error('pan_card')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Ride Type</label>
                        <select class="form-select @error('ride_type') is-invalid @enderror" name="ride_type" id="rideType">
                            <option value="">Select</option>
                            <option value="cycle" {{ old('ride_type')=='cycle'?'selected':'' }}>Cycle</option>
                            <option value="bike" {{ old('ride_type')=='bike'?'selected':'' }}>Bike</option>
                            <option value="scooty" {{ old('ride_type')=='scooty'?'selected':'' }}>Scooty</option>
                        </select>
                        @error('ride_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="row" id="bikeDocs" style="display:none;">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Bike RC (image)</label>
                        <input type="file" class="form-control @error('bike_rc') is-invalid @enderror" name="bike_rc" accept="image/*">
                        @error('bike_rc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Driving Licence (image)</label>
                        <input type="file" class="form-control @error('driving_licence') is-invalid @enderror" name="driving_licence" accept="image/*">
                        @error('driving_licence')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end col-md-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>Create User
            </button>
        </div>
    </form>
</div>

<script>
    function toggleGroups() {
        const sel = document.getElementById('role_id');
        const option = sel.options[sel.selectedIndex];
        const roleName = option ? option.getAttribute('data-role-name') : '';
        document.getElementById('shopOwnerGroup').style.display = roleName === 'show-owner' ? 'block' : 'none';
        document.getElementById('deliveryGroup').style.display = roleName === 'delivery' ? 'block' : 'none';
        handleRideDocs();
    }
    function handleRideDocs(){
        const val = (document.getElementById('rideType')||{}).value || '';
        const show = (val === 'bike' || val === 'scooty');
        const box = document.getElementById('bikeDocs');
        if (box) box.style.display = show ? 'flex' : 'none';
    }
    document.getElementById('role_id').addEventListener('change', toggleGroups);
    const rt = document.getElementById('rideType'); if (rt) rt.addEventListener('change', handleRideDocs);
    // init
    toggleGroups();
</script>
@endsection
