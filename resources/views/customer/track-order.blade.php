<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - AYD</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .tracking-section {
            background: linear-gradient(to bottom, #e8f5e8, #f0f8f0);
        }
        
        .status-timeline {
            position: relative;
            padding-left: 2rem;
        }
        
        .status-item {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .status-icon {
            position: absolute;
            left: -2rem;
            width: 2rem;
            height: 2rem;
            font-size: 12px;
        }
        
        .status-line {
            position: absolute;
            left: -1.5rem;
            top: 2rem;
            width: 2px;
            height: 1.5rem;
            background: var(--bs-success);
        }
        
        .status-line:last-child {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="bg-success p-4 w-100">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <button class="btn btn-light rounded-circle me-3" style="width: 40px; height: 40px;" onclick="goBack()">
                    <i class="fas fa-arrow-left text-dark"></i>
                </button>
                <div>
                    <h1 class="text-white fw-bold mb-1">Track Order</h1>
                    <p class="text-white mb-0 opacity-75">Order ID: ORD002</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Tracking Section -->
    <div class="tracking-section py-5 px-3 text-center w-100" style="min-height: 200px;">
        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 4rem; height: 4rem;">
            <i class="fas fa-map-marker-alt text-white fs-4"></i>
        </div>
        <h5 class="text-dark fw-bold mb-2">Live tracking map</h5>
        <p class="text-muted mb-0">Delivery partner on the way</p>
    </div>

    <!-- Delivery Partner Card -->
    <div class="card border-0 shadow-sm rounded-3 mx-3 mb-3 w-100">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 3rem; height: 3rem; font-size: 1.125rem;">RK</div>
                </div>
                <div class="col">
                    <h6 class="mb-1 fw-bold text-dark">Rahul Kumar</h6>
                    <p class="mb-1 text-muted small">Delivery Partner</p>
                    <p class="mb-0 text-success fw-medium">5 min away</p>
                </div>
                <div class="col-auto">
                    <button class="btn btn-success rounded-circle d-flex align-items-center justify-content-center" style="width: 2.5rem; height: 2.5rem;" onclick="callDeliveryPartner()">
                        <i class="fas fa-phone text-white"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Status Card -->
    <div class="card border-0 shadow-sm rounded-3 mx-3 mb-3 w-100">
        <div class="card-body p-3">
            <h6 class="fw-bold text-dark mb-3">Order Status</h6>
            <div class="status-timeline">
                <div class="status-item">
                    <div class="status-icon bg-success rounded-circle d-flex align-items-center justify-content-center text-white fw-bold">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="ms-4">
                        <div class="fw-semibold text-dark mb-1">Order Accepted</div>
                        <div class="small text-success">Completed</div>
                    </div>
                    <div class="status-line"></div>
                </div>
                
                <div class="status-item">
                    <div class="status-icon bg-success rounded-circle d-flex align-items-center justify-content-center text-white fw-bold">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="ms-4">
                        <div class="fw-semibold text-dark mb-1">Picked Up</div>
                        <div class="small text-success">Completed</div>
                    </div>
                    <div class="status-line"></div>
                </div>
                
                <div class="status-item">
                    <div class="status-icon bg-success rounded-circle d-flex align-items-center justify-content-center text-white fw-bold">
                        <i class="fas fa-bicycle"></i>
                    </div>
                    <div class="ms-4">
                        <div class="fw-semibold text-dark mb-1">Out for Delivery</div>
                        <div class="small text-success">Completed</div>
                    </div>
                    <div class="status-line"></div>
                </div>
                
                <div class="status-item">
                    <div class="status-icon bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white fw-bold">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="ms-4">
                        <div class="fw-semibold text-dark mb-1">Delivered</div>
                        <div class="small text-muted">Pending</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Card -->
    <div class="card border-0 shadow-sm rounded-3 mx-3 mb-3 w-100">
        <div class="card-body p-3">
            <h6 class="fw-bold text-dark mb-3">Order Details</h6>
            
            <div class="">
                <div class="row">
                    <div class="col">
                        <span class="fw-medium text-muted">Burger King</span>
                    </div>
                </div>
            </div>
            
            <div class="">
                <div class="row">
                    <div class="col">
                        <span class="fw-medium text-muted">Items</span>
                    </div>
                    <div class="col text-end">
                        <span class="fw-semibold text-dark">Fresh Mart Grocery</span>
                    </div>
                </div>
            </div>
            
            <div class=" border-bottom py-2">
                <div class="row">
                    <div class="col text-end">
                        <span class="fw-medium text-muted">Milk, Bread, Eggs, Butter</span>
                    </div>
                </div>
            </div>
            
            <div class="py-3">
                <div class="row">
                    <div class="col">
                        <span class="fw-medium text-muted">Total Amount</span>
                    </div>
                    <div class="col text-end">
                        <span class="fw-semibold text-success">₹320</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Support Link -->
    <div class="text-center py-4 px-3 w-100 ">
        <a href="#" class="btn btn-outline-success border-2 rounded-pill w-100 px-4 py-2 fw-semibold" onclick="contactSupport()">
            <i class="fas fa-headset me-2"></i>Contact Support
        </a>
    </div>

    @include('customer.include.footer')

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Go back functionality
        function goBack() {
            window.history.back();
        }

        // Call delivery partner
        function callDeliveryPartner() {
            alert('Calling Rahul Kumar...');
        }

        // Contact support
        function contactSupport() {
            alert('Contacting support team...');
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Add any initialization code here
        });
    </script>
</body>
</html>
