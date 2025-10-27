@extends('shopOwner.layout.app')

@section('content')
    <!-- Profile Header with Blue Gradient -->
    <div class="bg-primary bg-gradient text-white position-relative mb-5" style="border-radius: 0 0 40px 40px; padding: 40px 20px 80px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <!-- Profile Picture -->
                    <div class="mb-3">
                        <img src="https://via.placeholder.com/120x120/4ECDC4/FFFFFF?text=BK" class="rounded-circle border border-4 border-white shadow" alt="Profile" style="width: 120px; height: 120px; object-fit: cover;">
                    </div>
                    
                    <!-- Restaurant Name -->
                    <h2 class="fw-bold mb-2 text-white">Burger King</h2>
                    <p class="text-white-50 mb-3">Fast Food Restaurant</p>
                    
                    <!-- Contact Information -->
                    <div class="mb-3">
                        <p class="mb-1 text-white-50">
                            <i class="bi bi-envelope me-2"></i>burgerking@email.com
                        </p>
                        <p class="mb-0 text-white-50">
                            <i class="bi bi-telephone me-2"></i>+91 98765 00000
                        </p>
                    </div>
                    
                    <!-- Edit Profile Button -->
                    <button class="btn btn-outline-light rounded-pill px-4">
                        <i class="bi bi-pencil me-2"></i>Edit Profile
                    </button>
                </div>
            </div>
        </div>
        
      
    </div>

    <!-- Summary Cards -->
    <div class="container mb-4">
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body text-center p-4">
                        <h2 class="text-primary fw-bold mb-2">1,245</h2>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body text-center p-4">
                        <h2 class="text-success fw-bold mb-2">₹85,420</h2>
                        <p class="text-muted mb-0">Total Revenue</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body text-center p-4">
                        <h2 class="text-dark fw-bold mb-2">
                            4.5 <i class="bi bi-star-fill text-warning"></i>
                        </h2>
                        <p class="text-muted mb-0">Rating</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shop Information Section -->
    <div class="container mb-5 pb-5">
        <h4 class="fw-bold mb-4">Shop Information</h4>
        
        <!-- Address -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-start">
                    <i class="bi bi-geo-alt-fill text-primary fs-4 me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-2">Address</h6>
                        <p class="text-muted mb-0">Main Road, Near Bus Stand, Sitamarhi, Bihar - 843301</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Operating Hours -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-start">
                    <i class="bi bi-clock-fill text-success fs-4 me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-2">Operating Hours</h6>
                        <p class="text-muted mb-0">10:00 AM - 10:00 PM (All days)</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Options -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock-fill text-success fs-5 me-3"></i>
                        <h6 class="fw-bold mb-0">Operating Hours</h6>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-geo-alt-fill text-primary fs-5 me-3"></i>
                        <h6 class="fw-bold mb-0">Shop Address</h6>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-gear-fill text-secondary fs-5 me-3"></i>
                        <h6 class="fw-bold mb-0">Settings</h6>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-question-circle-fill text-info fs-5 me-3"></i>
                        <h6 class="fw-bold mb-0">Help & Support</h6>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm" style="border-radius: 15px; border: 1px solid #ffcccc !important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-box-arrow-right text-danger fs-5 me-3"></i>
                        <h6 class="fw-bold mb-0 text-danger">Logout</h6>
                    </div>
                    <i class="bi bi-chevron-right text-danger"></i>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-4 mb-3">
            <p class="text-muted small mb-1">AYD Business Portal</p>
            <p class="text-muted small mb-0">Version 1.0.0</p>
        </div>
    </div>
@endsection

