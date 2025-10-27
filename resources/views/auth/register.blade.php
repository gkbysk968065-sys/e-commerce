<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Role Management System</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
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

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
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
                        <label class="form-label">Mobile Number</label>
                        <div class="input-group">
                            <i class="input-icon fas fa-phone"></i>
                            <input type="tel" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="+91 Enter mobile number"
                                   required>
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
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

                    <div class="form-group">
                        <label class="form-label">Password</label>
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

                    <!-- Hidden role_id field -->
                    <input type="hidden" name="role_id" id="selectedRoleId" value="1">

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
            });
        });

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
    </script>
</body>
</html>