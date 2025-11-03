<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Role Management System</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .req-star{ color:#dc3545; margin-left:4px; }
        .d-none{ display:none !important; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <i class="fas fa-box"></i>
        </div>
        <h1 class="brand-title">Welcome to AYD</h1>
        <p class="brand-subtitle">Role Management System - Fast. Secure. Reliable.</p>
    </div>

    <div class="auth-card">
        <div class="auth-tabs">
            <button class="auth-tab" onclick="showLogin()">Login</button>
            <button class="auth-tab active" onclick="showRegister()">Sign Up</button>
        </div>
        
        <div class="auth-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Register Form -->
            <div id="registerForm">
                <div class="role-section">
                    <h3 class="role-title">Choose your role</h3>
                    <div class="role-options">
                        <div class="role-card selected" data-role="customer">
                            <div class="role-icon customer">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div class="role-info">
                                <h4 class="role-name">Customer</h4>
                                <p class="role-description">Order from nearby shops</p>
                            </div>
                            <div class="role-check">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                        
                        <div class="role-card" data-role="show-owner">
                            <div class="role-icon show-owner">
                                <i class="fas fa-store"></i>
                            </div>
                            <div class="role-info">
                                <h4 class="role-name">Shop Owner</h4>
                                <p class="role-description">Manage your business</p>
                            </div>
                            <div class="role-check">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                        
                        <div class="role-card" data-role="delivery">
                            <div class="role-icon delivery">
                                <i class="fas fa-motorcycle"></i>
                            </div>
                            <div class="role-info">
                                <h4 class="role-name">Delivery Partner</h4>
                                <p class="role-description">Earn on your schedule</p>
                            </div>
                            <div class="role-check">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">Full Name<span class="req-star">*</span></label>
                        <div class="input-group">
                            <i class="input-icon fas fa-user"></i>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   placeholder="Enter your full name"
                                   required>
                        </div>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mobile Number<span class="req-star">*</span></label>
                        <div class="input-group">
                            <i class="input-icon fas fa-phone"></i>
                            <input type="tel" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   placeholder="+91 Enter mobile number"
                                   required>
                        </div>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address<span class="req-star">*</span></label>
                        <div class="input-group">
                            <i class="input-icon fas fa-envelope"></i>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="Enter your email"
                                   required>
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Shop Owner fields -->
                    <div id="shopOwnerFields" style="display:none;">
                        <hr>
                        <h5 class="mb-3">Restaurant Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Shop Name<span id="star_shop_name" class="req-star d-none">*</span></label>
                                    <input type="text" class="form-control @error('shop_name') is-invalid @enderror" name="shop_name" value="{{ old('shop_name') }}" placeholder="Restaurant/Shop name">
                                    @error('shop_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Shop Logo</label>
                                    <input type="file" class="form-control @error('shop_logo') is-invalid @enderror" name="shop_logo" accept="image/*">
                                    @error('shop_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Address<span id="star_owner_address" class="req-star d-none">*</span></label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address') }}" placeholder="Full address">
                                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Category<span id="star_category" class="req-star d-none">*</span></label>
                                    <input type="text" class="form-control @error('category') is-invalid @enderror" name="category" value="{{ old('category') }}" placeholder="Food, Grocery, etc.">
                                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Aadhar Number<span id="star_aadhar_owner" class="req-star d-none">*</span></label>
                                    <input type="text" class="form-control @error('aadhar_number') is-invalid @enderror" name="aadhar_number" value="{{ old('aadhar_number') }}">
                                    @error('aadhar_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">GST (optional)</label>
                                    <input type="text" class="form-control @error('gst') is-invalid @enderror" name="gst" value="{{ old('gst') }}">
                                    @error('gst')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">FSSAI Licence (optional)</label>
                            <input type="text" class="form-control @error('fssai_license') is-invalid @enderror" name="fssai_license" value="{{ old('fssai_license') }}">
                            @error('fssai_license')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Delivery fields -->
                    <div id="deliveryFields" style="display:none;">
                        <hr>
                        <h5 class="mb-3">Delivery Partner Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Address<span id="star_delivery_address" class="req-star d-none">*</span></label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address') }}" placeholder="Full address">
                                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Aadhar Number<span id="star_aadhar_delivery" class="req-star d-none">*</span></label>
                                    <input type="text" class="form-control @error('aadhar_number') is-invalid @enderror" name="aadhar_number" value="{{ old('aadhar_number') }}">
                                    @error('aadhar_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Pan Card (optional)</label>
                                    <input type="text" class="form-control @error('pan_card') is-invalid @enderror" name="pan_card" value="{{ old('pan_card') }}">
                                    @error('pan_card')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Select Ride<span id="star_ride_type" class="req-star d-none">*</span></label>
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
                                <div class="form-group">
                                    <label class="form-label">Bike RC (image)<span id="star_bike_rc" class="req-star d-none">*</span></label>
                                    <input type="file" class="form-control @error('bike_rc') is-invalid @enderror" name="bike_rc" accept="image/*">
                                    @error('bike_rc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Driving Licence (image)<span id="star_driving_licence" class="req-star d-none">*</span></label>
                                    <input type="file" class="form-control @error('driving_licence') is-invalid @enderror" name="driving_licence" accept="image/*">
                                    @error('driving_licence')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Password<span class="req-star">*</span></label>
                                <div class="input-group">
                                    <i class="input-icon fas fa-lock"></i>
                                    <input type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           name="password" 
                                           placeholder="Enter your password"
                                           required>
                                    <button type="button" class="password-toggle" onclick="togglePassword()">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Re-enter Password<span class="req-star">*</span></label>
                                <div class="input-group">
                                    <i class="input-icon fas fa-lock"></i>
                                    <input type="password" class="form-control" name="password_confirmation" placeholder="Re-enter password" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden role_id field -->
                    <input type="hidden" name="role_id" id="selectedRoleId" value="2">

                    <button type="submit" class="btn btn-primary">
                        Create Account
                    </button>
                </form>

                <div class="terms-text">
                    <p>By signing up, you agree to our Terms & Conditions</p>
                    <p>You'll receive an OTP for verification</p>
                </div>

                <div class="auth-footer">
                    <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Role selection
        document.querySelectorAll('.role-card').forEach(card => {
            card.addEventListener('click', function() {
                document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                
                // Update hidden field with selected role
                const roleName = this.getAttribute('data-role');
                const roleMapping = {
                    'customer': 2,
                    'show-owner': 3,
                    'delivery': 4
                };
                document.getElementById('selectedRoleId').value = roleMapping[roleName] || 2;

                // Toggle field groups
                document.getElementById('shopOwnerFields').style.display = roleName === 'show-owner' ? 'block' : 'none';
                document.getElementById('deliveryFields').style.display = roleName === 'delivery' ? 'block' : 'none';
                
                // Required toggles
                toggleRequired(roleName);
            });
        });

        function toggleRequired(roleName) {
            // Reset required
            ['shop_name','address','category','aadhar_number','ride_type'].forEach(n => {
                const el = document.querySelector(`[name="${n}"]`);
                if (el) el.required = false;
            });
            ['shop_logo','bike_rc','driving_licence'].forEach(n => {
                const el = document.querySelector(`[name="${n}"]`);
                if (el) el.required = false;
            });
            // Reset stars
            ['star_shop_name','star_owner_address','star_category','star_aadhar_owner','star_delivery_address','star_aadhar_delivery','star_ride_type','star_bike_rc','star_driving_licence']
                .forEach(id => { const s=document.getElementById(id); if(s) s.classList.add('d-none'); });
            
            if (roleName === 'show-owner') {
                req('shop_name','star_shop_name');
                req('address','star_owner_address');
                req('category','star_category');
                req('aadhar_number','star_aadhar_owner');
            } else if (roleName === 'delivery') {
                req('address','star_delivery_address');
                req('aadhar_number','star_aadhar_delivery');
                req('ride_type','star_ride_type');
                handleRideDocs();
            }
        }

        function req(name, starId){ 
            const el=document.querySelector(`[name="${name}"]`); if(el) el.required=true; 
            const s=document.getElementById(starId); if(s) s.classList.remove('d-none');
        }

        // Ride docs toggle
        const rideTypeEl = document.getElementById('rideType');
        if (rideTypeEl) {
            rideTypeEl.addEventListener('change', handleRideDocs);
        }
        function handleRideDocs(){
            const val = (document.getElementById('rideType')||{}).value || '';
            const show = (val === 'bike' || val === 'scooty');
            const box = document.getElementById('bikeDocs');
            if (box) box.style.display = show ? 'flex' : 'none';
            const rc = document.querySelector('[name="bike_rc"]');
            const dl = document.querySelector('[name="driving_licence"]');
            const src = document.getElementById('star_bike_rc');
            const sdl = document.getElementById('star_driving_licence');
            if (rc) rc.required = show; if (src) src.classList.toggle('d-none', !show);
            if (dl) dl.required = show; if (sdl) sdl.classList.toggle('d-none', !show);
        }

        // Password toggle
        function togglePassword() {
            const passwordInput = document.querySelector('input[name="password"]');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Tab switching
        function showLogin() {
            window.location.href = '{{ route("login") }}';
        }

        function showRegister() {
            window.location.href = '{{ route("register") }}';
        }

        // Init defaults
        handleRideDocs();
    </script>
</body>
</html>