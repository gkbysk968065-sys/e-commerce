<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - AYD</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .orders-header {
            background: var(--bs-success);
            padding: 2rem 1rem;
        }
        
        .order-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 1rem;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .status-delivered {
            background: var(--bs-success);
            color: var(--bs-white);
        }
        
        .status-progress {
            background: var(--bs-primary);
            color: var(--bs-white);
        }
        
        .status-cancelled {
            background: var(--bs-danger);
            color: var(--bs-white);
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--bs-white);
            border-top: 1px solid var(--bs-gray-200);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .nav-item {
            padding: 12px;
            text-align: center;
            color: var(--bs-gray-600);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .nav-item.active {
            color: var(--bs-success);
        }
        
        .nav-item i {
            font-size: 20px;
            margin-bottom: 4px;
            display: block;
        }
        
        .nav-item span {
            font-size: 12px;
            font-weight: 500;
        }
        
        .cart-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: var(--bs-danger);
            color: var(--bs-white);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .track-link {
            color: var(--bs-success);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        
        .track-link:hover {
            color: var(--bs-success-emphasis);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="orders-header w-100 rounded-3">
        <div class="container-fluid">
            <h1 class="text-white fw-bold mb-2">My Orders</h1>
            <p class="text-white mb-0 opacity-75">Track and manage your orders</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid px-3 py-4 mb-5 pb-5">
        <!-- Order Cards -->
        
        <!-- Order 1 - Delivered -->
        <div class="card order-card">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-box text-success me-2"></i>
                            <span class="fw-bold text-dark">ORD001</span>
                        </div>
                        <h6 class="mb-1 fw-bold text-dark">Burger King</h6>
                        <p class="mb-1 text-muted small">Chicken Burger, Fries, Coke</p>
                        <p class="mb-0 text-muted small">2025-10-14 • 2:30 PM</p>
                    </div>
                    <div class="col-auto text-end">
                        <div class="status-badge status-delivered mb-2">
                            <i class="fas fa-check"></i>
                            <span>Delivered</span>
                        </div>
                        <div class="text-success fw-bold">₹450</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order 2 - In Progress -->
        <div class="card order-card">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-box text-success me-2"></i>
                            <span class="fw-bold text-dark">ORD002</span>
                        </div>
                        <h6 class="mb-1 fw-bold text-dark">Pizza Paradise</h6>
                        <p class="mb-1 text-muted small">Margherita Pizza, Garlic Bread</p>
                        <p class="mb-0 text-muted small">2025-10-14 • 1:45 PM</p>
                    </div>
                    <div class="col-auto text-end">
                        <div class="status-badge status-progress mb-2">
                            <i class="fas fa-clock"></i>
                            <span>In Progress</span>
                        </div>
                        <div class="text-success fw-bold">₹320</div>
                    </div>
                </div>
                <div class="text-end mt-2">
                    <a href="#" class="track-link">Tap to track order →</a>
                </div>
            </div>
        </div>

        <!-- Order 3 - Cancelled -->
        <div class="card order-card">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-box text-success me-2"></i>
                            <span class="fw-bold text-dark">ORD003</span>
                        </div>
                        <h6 class="mb-1 fw-bold text-dark">McDonald's</h6>
                        <p class="mb-1 text-muted small">Big Mac, Nuggets, Milkshake</p>
                        <p class="mb-0 text-muted small">2025-10-13 • 6:20 PM</p>
                    </div>
                    <div class="col-auto text-end">
                        <div class="status-badge status-cancelled mb-2">
                            <i class="fas fa-times"></i>
                            <span>Cancelled</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order 4 - Delivered -->
        <div class="card order-card">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-box text-success me-2"></i>
                            <span class="fw-bold text-dark">ORD004</span>
                        </div>
                        <h6 class="mb-1 fw-bold text-dark">Subway</h6>
                        <p class="mb-1 text-muted small">Veggie Sub, Cookies</p>
                        <p class="mb-0 text-muted small">2025-10-12 • 12:15 PM</p>
                    </div>
                    <div class="col-auto text-end">
                        <div class="status-badge status-delivered mb-2">
                            <i class="fas fa-check"></i>
                            <span>Delivered</span>
                        </div>
                        <div class="text-success fw-bold">₹280</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order 5 - In Progress -->
        <div class="card order-card">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-box text-success me-2"></i>
                            <span class="fw-bold text-dark">ORD005</span>
                        </div>
                        <h6 class="mb-1 fw-bold text-dark">Fresh Mart Grocery</h6>
                        <p class="mb-1 text-muted small">Milk, Bread, Eggs, Vegetables</p>
                        <p class="mb-0 text-muted small">2025-10-14 • 3:00 PM</p>
                    </div>
                    <div class="col-auto text-end">
                        <div class="status-badge status-progress mb-2">
                            <i class="fas fa-clock"></i>
                            <span>In Progress</span>
                        </div>
                        <div class="text-success fw-bold">₹180</div>
                    </div>
                </div>
                <div class="text-end mt-2">
                    <a href="#" class="track-link">Tap to track order →</a>
                </div>
            </div>
        </div>
    </div>

    @include('customer.include.footer')

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Navigation functionality
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.nav-item');
            
            navItems.forEach(item => {
                item.addEventListener('click', function() {
                    navItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                    
                    const pageName = this.querySelector('span').textContent.toLowerCase();
                    
                    switch(pageName) {
                        case 'home':
                            window.location.href = '{{ route("customer.dashboard") }}';
                            break;
                        case 'orders':
                            // Already on orders page
                            break;
                        case 'cart':
                            window.location.href = '{{ route("customer.cart") }}';
                            break;
                        case 'profile':
                            window.location.href = '{{ route("customer.profile") }}';
                            break;
                    }
                });
            });

            // Track order functionality
            const trackLinks = document.querySelectorAll('.track-link');
            trackLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = '{{ route("customer.track-order") }}';
                });
            });
        });
    </script>
</body>
</html>
