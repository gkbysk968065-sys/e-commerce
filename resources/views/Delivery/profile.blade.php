@extends('Delivery.layout.app')

@section('content')
<style>
    /* Minimal custom CSS */
    .profile-header {
        background: linear-gradient(90deg, #ff6b35, #c92a2a);
        border-radius: 0 0 20px 20px;
    }
    
    .user-avatar {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        border: 3px solid #ff6b35;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-right: 15px;
    }
    
    .stat-card {
        min-height: 100px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    
    .menu-item {
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .menu-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    }
    
    .menu-item.logout {
        background: #fff5f5;
        border: 1px solid #ffcccc;
    }
    
    .menu-item.logout .text-danger {
        color: #dc3545 !important;
    }
    
    .icon-circle {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
</style>

<!-- Header Section -->
<div class="profile-header text-white py-4 px-3">
    <div class="d-flex align-items-center">
        <div class="user-avatar">
            RK
        </div>
        <div>
            <h4 class="mb-1 fw-bold">Rahul Kumar</h4>
            <p class="mb-1 small" style="opacity: 0.9;">rahul.kumar@email.com</p>
            <p class="mb-0 small" style="opacity: 0.9;">+91 98765 12345</p>
        </div>
    </div>
</div>

<div class="container-fluid px-3 pb-5">
    <!-- Statistics Cards -->
    <div class="row g-3 mt-3">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body text-center p-4">
                    <h2 class="fw-bold mb-2" style="color: #2e7d32;">245</h2>
                    <p class="text-muted mb-0 small">Total Deliveries</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body text-center p-4">
                    <h2 class="fw-bold mb-2" style="color: #ff6b35;">₹12,450</h2>
                    <p class="text-muted mb-0 small">Total Earned</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body text-center p-4">
                    <h2 class="fw-bold mb-2 d-flex align-items-center justify-content-center" style="color: #ffa726;">
                        4.8 <i class="fas fa-star ms-1"></i>
                    </h2>
                    <p class="text-muted mb-0 small">Rating</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Items -->
    <div class="mt-4">
        <!-- Earnings & Wallet -->
        <div class="card border-0 shadow-sm menu-item mb-3">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3" style="background: #e8f5e9;">
                            <i class="fas fa-wallet text-success"></i>
                        </div>
                        <span class="fw-bold">Earnings & Wallet</span>
                    </div>
                    <i class="fas fa-chevron-right text-muted"></i>
                </div>
            </div>
        </div>

        <!-- My Ratings -->
        <div class="card border-0 shadow-sm menu-item mb-3">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3" style="background: #fff3e0;">
                            <i class="fas fa-star" style="color: #ffa726;"></i>
                        </div>
                        <span class="fw-bold">My Ratings</span>
                    </div>
                    <i class="fas fa-chevron-right text-muted"></i>
                </div>
            </div>
        </div>

        <!-- Settings -->
        <div class="card border-0 shadow-sm menu-item mb-3">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3" style="background: #f5f5f5;">
                            <i class="fas fa-cog text-secondary"></i>
                        </div>
                        <span class="fw-bold">Settings</span>
                    </div>
                    <i class="fas fa-chevron-right text-muted"></i>
                </div>
            </div>
        </div>

        <!-- Help & Support -->
        <div class="card border-0 shadow-sm menu-item mb-3">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3" style="background: #f3e5f5;">
                            <i class="fas fa-question-circle" style="color: #9c27b0;"></i>
                        </div>
                        <span class="fw-bold">Help & Support</span>
                    </div>
                    <i class="fas fa-chevron-right text-muted"></i>
                </div>
            </div>
        </div>

        <!-- Logout -->
        <div class="card border-0 shadow-sm menu-item logout mb-3">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3" style="background: #ffebee;">
                            <i class="fas fa-sign-out-alt text-danger"></i>
                        </div>
                        <span class="fw-bold text-danger">Logout</span>
                    </div>
                    <i class="fas fa-chevron-right text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- App Version -->
    <div class="text-center mt-4 mb-3">
        <p class="text-muted small mb-1">AYD Delivery Partner</p>
        <p class="text-muted small">Version 1.0.0</p>
    </div>
</div>
@endsection

