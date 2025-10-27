<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - AYD Food Delivery</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        
        .profile-avatar {
            width: 60px;
            height: 60px;
            background-color: #155724;
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .menu-item {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .menu-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-decoration: none;
            color: inherit;
        }
        
        .menu-item.logout {
            background-color: #fff5f5;
            border: 1px solid #fed7d7;
            color: #e53e3e;
        }
        
        .menu-item.logout:hover {
            background-color: #fed7d7;
            color: #c53030;
        }
        
        .menu-icon {
            width: 24px;
            height: 24px;
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        .nav-link {
            color: #6c757d;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .nav-link.active {
            color: #28a745;
        }
        
        .cart-badge {
            position: relative;
        }
        
        .cart-badge::after {
            content: '3';
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .content-wrapper {
            padding-bottom: 80px;
        }
        
        @media (min-width: 768px) {
            .content-wrapper {
                padding-bottom: 0;
            }
        }
    </style>
</head>
<body class="">
    <div class="container-fluid p-0 m-0 content-wrapper">
        <!-- Profile Header -->
        <div class="profile-header text-white py-4 py-md-5 px-3 px-md-4 rounded-3">
            <div class="">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="profile-avatar rounded-circle d-flex align-items-center justify-content-center me-3">
                                AK
                            </div>
                            <div>
                                <h4 class="mb-1 fw-semibold fs-4 fs-md-3">Amit Kumar</h4>
                                <p class="mb-1 small opacity-75">amit.kumar@email.com</p>
                                <p class="mb-0 small opacity-75">+91 98765 43210</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="bg-light p-3 p-md-4">
            <div class="">
                <div class="row g-3">
                    <div class="col-12 ">
                        <a href="#" class="menu-item card border-0 bg-white p-3 p-md-4 d-flex align-items-center justify-content-between text-decoration-none text-dark">
                           <div class="d-flex justify-content-between w-100">
                        <div class="d-flex align-items-center">
                                <div class="menu-icon me-3">
                                    <i class="fas fa-map-marker-alt text-primary fs-5"></i>
                                </div>
                                <span class="fw-medium fs-6">Saved Addresses</span>
                            </div>
                            <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 ">
                        <a href="#" class="menu-item card border-0 bg-white p-3 p-md-4 d-flex align-items-center justify-content-between text-decoration-none text-dark">
                            <div class="d-flex justify-content-between w-100">
                            <div class="d-flex align-items-center">
                                <div class="menu-icon me-3">
                                    <i class="far fa-heart text-danger fs-5"></i>
                                </div>
                                <span class="fw-medium fs-6">Favorite Shops</span>
                            </div>
                            <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 ">
                        <a href="{{ route('customer.settings') }}" class="menu-item card border-0 bg-white p-3 p-md-4 d-flex align-items-center justify-content-between text-decoration-none text-dark">
                        <div class="d-flex justify-content-between w-100">
                        <div class="d-flex align-items-center">
                                <div class="menu-icon me-3">
                                    <i class="fas fa-cog text-secondary fs-5"></i>
                                </div>
                                <span class="fw-medium fs-6">Settings</span>
                            </div>
                            <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 ">
                        <a href="#" class="menu-item card border-0 bg-white p-3 p-md-4 d-flex align-items-center justify-content-between text-decoration-none text-dark">
                        <div class="d-flex justify-content-between w-100">
                            <div class="d-flex align-items-center">
                                <div class="menu-icon me-3">
                                    <i class="fas fa-question-circle text-purple fs-5"></i>
                                </div>
                                <span class="fw-medium fs-6">Help & Support</span>
                            </div>
                            <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 ">
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="menu-item logout card border-0 bg-white p-3 p-md-4 d-flex align-items-center justify-content-between text-decoration-none">
                            <div class="d-flex justify-content-between w-100">
                            <div class="d-flex align-items-center">
                                <div class="menu-icon me-3">
                                    <i class="fas fa-sign-out-alt fs-5"></i>
                                </div>
                                <span class="fw-medium fs-6">Logout</span>
                            </div>
                            <i class="fas fa-chevron-right small"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

<div class="mb-5 pb-5">
    <p class="text-center text-muted small">AYD - All Your Delivery <br> Version 1.0.0</p>
</div>

<!-- Bottom Navigation Footer -->




<!-- Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
@include('customer.include.footer')
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
