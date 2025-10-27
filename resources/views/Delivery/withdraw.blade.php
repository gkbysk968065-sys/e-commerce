@extends('Delivery.layout.app')

@section('content')
<style>
    /* Minimal custom CSS */
    .earnings-header {
        background: linear-gradient(90deg, #ff6b35, #c92a2a);
        border-radius: 0 0 20px 20px;
    }
    
    .earnings-card {
        min-height: 150px;
        border-radius: 15px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 25px 20px;
    }
    
    .earnings-card.green { background: #2e7d32; }
    .earnings-card.orange { background: #ff6b35; }
    
    .section-card {
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    
    .withdrawal-input {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        font-size: 20px;
        font-weight: 600;
    }
    
    .withdrawal-input:focus {
        border-color: #ff6b35;
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
    }
    
    .request-btn {
        background: linear-gradient(90deg, #ff6b35, #c92a2a);
        transition: all 0.3s ease;
    }
    
    .request-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.4);
    }
    
    .status-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f5e9;
        color: #2e7d32;
    }
</style>

<!-- Header Section -->
<div class="earnings-header text-white py-4 px-3 position-relative">
    <a href="{{ url()->previous() }}" class="text-white text-decoration-none" style="font-size: 20px;">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div class="text-center mt-2">
        <i class="fas fa-wallet" style="font-size: 40px; margin-bottom: 10px;"></i>
        <h2 class="mb-1 fw-bold" style="font-size: 24px;">My Earnings</h2>
        <p class="mb-0 small" style="opacity: 0.9;">Manage your earnings and withdrawals</p>
    </div>
</div>

<div class="container-fluid px-3 pb-5">
    <!-- Earnings Summary Cards -->
    <div class="row g-3 mt-3">
        <div class="col-12 col-md-6">
            <div class="earnings-card green text-white">
                <div class=" mb-1">
                    <i class="fas fa-rupee-sig" style="font-size: 25px;">$</i>
                </div>
                <h1 class=" mb-1">₹12,450</h1>
                <p class=" mb-0">Total Earnings</p>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="earnings-card orange text-white">
                <div class=" mb-1">
                    <i class="fas fa-wallet" style="font-size: 25px;"></i>
                </div>
                <h1 class=" mb-1">₹3,850</h1>
                <p class=" mb-0">Available Balance</p>
            </div>
        </div>
    </div>

    <!-- Bank Account Section -->
    <div class="card border-0 shadow-sm mt-4 section-card">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
                <div class="me-3">
                    <div style="width: 40px; height: 40px; background: #e3f2fd; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-university text-primary" style="font-size: 20px;"></i>
                    </div>
                </div>
                <h5 class="mb-0 fw-bold">Bank Account</h5>
            </div>
            <p class="text-muted mb-3 small">HDFC Bank ••••• 4567</p>
            <button class="btn btn-outline-secondary w-100">Change Bank Details</button>
        </div>
    </div>

    <!-- Request Withdrawal Section -->
    <div class="card border-0 shadow-sm mt-3 section-card">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Request Withdrawal</h5>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Enter Amount</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0" style="border-radius: 10px 0 0 10px;">
                        <i class="fas fa-rupee-sign"></i>
                    </span>
                    <input type="number" class="form-control withdrawal-input" placeholder="0" min="1" max="3850" value="0">
                </div>
                <small class="text-muted mt-2 d-block">Maximum: ₹3,850</small>
            </div>
            
            <button class="btn request-btn text-white fw-bold w-100 py-3" style="border-radius: 10px;">
                Request Withdrawal
            </button>
        </div>
    </div>

    <!-- Withdrawal History Section -->
    <div class="card border-0 shadow-sm mt-3 section-card">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Withdrawal History</h5>
            
            <!-- History Item 1 -->
            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                <div class="status-icon me-3">
                    <i class="fas fa-check"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold">WD001</h6>
                    <small class="text-muted d-block">2025-10-10</small>
                </div>
                <div class="text-end">
                    <h6 class="mb-1 fw-bold text-success">₹2,500</h6>
                    <small class="text-muted">Completed</small>
                </div>
            </div>

            <!-- History Item 2 -->
            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                <div class="status-icon me-3">
                    <i class="fas fa-check"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold">WD002</h6>
                    <small class="text-muted d-block">2025-10-05</small>
                </div>
                <div class="text-end">
                    <h6 class="mb-1 fw-bold text-success">₹1,800</h6>
                    <small class="text-muted">Completed</small>
                </div>
            </div>

            <!-- History Item 3 -->
            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                <div class="status-icon me-3">
                    <i class="fas fa-check"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold">WD003</h6>
                    <small class="text-muted d-block">2025-10-01</small>
                </div>
                <div class="text-end">
                    <h6 class="mb-1 fw-bold text-success">₹3,200</h6>
                    <small class="text-muted">Completed</small>
                </div>
            </div>

            <!-- History Item 4 -->
            <div class="d-flex align-items-center">
                <div class="status-icon me-3">
                    <i class="fas fa-check"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold">WD004</h6>
                    <small class="text-muted d-block">2025-09-25</small>
                </div>
                <div class="text-end">
                    <h6 class="mb-1 fw-bold text-success">₹2,100</h6>
                    <small class="text-muted">Completed</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

