@extends('Delivery.layout.app')

@section('content')
<style>
    /* Minimal custom CSS for gradients and specific colors */
    .delivery-header {
        background: linear-gradient(90deg, #ff6b35, #c92a2a);
        border-radius: 0 0 20px 20px;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    
    .stat-icon.earning { background: #e8f5e9; color: #2e7d32; }
    .stat-icon.deliveries { background: #e3f2fd; color: #1976d2; }
    .stat-icon.rating { background: #f3e5f5; color: #7b1fa2; }
    
    .location-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }
    
    .location-icon.pickup { background: #e8f5e9; color: #2e7d32; }
    .location-icon.delivery { background: #ffebee; color: #c62828; }
    .location-icon.distance { background: #e3f2fd; color: #1976d2; }
    
    .accept-btn {
        background: #ff6b35;
        transition: all 0.3s ease;
    }
    
    .accept-btn:hover {
        background: #e55a2b;
        transform: translateY(-2px);
    }
    
    .tab-content { display: none; }
    .tab-content.active { display: block; }
    
    .orders-tabs {
        background: #e9ecef;
        border-radius: 12px;
        padding: 5px;
        display: flex;
    }
    
    .order-tab {
        flex: 1;
        text-align: center;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .order-tab.active {
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
</style>

<!-- Header Section -->
<div class="delivery-header text-white py-4 px-3">
    <h2 class="mb-2 fw-bold" style="font-size: 28px;">Welcome, Rahul!</h2>
    <p class="mb-0" style="opacity: 0.95;">Ready to deliver?</p>
</div>

<!-- Stats Section -->
<div class="container-fluid px-3 mt-3" style="position: relative; z-index: 10;">
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 15px;">
                <div class="stat-icon earning mx-auto mb-3">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="fw-bold mb-1" style="font-size: 28px; color: #2e7d32;">₹850</div>
                <div class="text-muted small">Today's Earning</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 15px;">
                <div class="stat-icon deliveries mx-auto mb-3">
                    <i class="fas fa-box"></i>
                </div>
                <div class="fw-bold mb-1" style="font-size: 28px; color: #1976d2;">12</div>
                <div class="text-muted small">Deliveries</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 15px;">
                <div class="stat-icon rating mx-auto mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="fw-bold mb-1" style="font-size: 28px; color: #7b1fa2;">4.8</div>
                <div class="text-muted small">Rating</div>
            </div>
        </div>
    </div>
</div>

<!-- Orders Section -->
<div class="container-fluid px-3 pb-5 mt-4">
    <!-- Tabs -->
    <div class="orders-tabs mt-4">
        <a href="#" class="order-tab p-3 rounded-pill active text-dark" onclick="switchTab(event, 'available')">Available Orders</a>
        <a href="#" class="order-tab p-3 rounded-pill text-secondary" onclick="switchTab(event, 'history')">History</a>
    </div>

    <!-- Available Orders Tab -->
    <div id="available-tab" class="tab-content active mt-3">
        <!-- Order 1 -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-4">
                <!-- Order Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-2">ORD001</h5>
                        <p class="text-dark mb-0">Burger King</p>
                    </div>
                    <span class="badge text-white px-3 py-2" style="background: #ff6b35; border-radius: 20px;">
                        <i class="fas fa-clock"></i> 5 min ago
                    </span>
                </div>
                
                <!-- Pickup Location -->
                <div class="d-flex align-items-start mb-3">
                    <div class="location-icon pickup me-2">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="flex-grow-1">
                        <small class="text-muted d-block">Pickup</small>
                        <span class="text-dark">Main Road, Sitamarhi</span>
                    </div>
                </div>
                
                <!-- Delivery Location -->
                <div class="d-flex align-items-start mb-3">
                    <div class="location-icon delivery me-2">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="flex-grow-1">
                        <small class="text-muted d-block">Delivery</small>
                        <span class="text-dark">Ward 5, House 123, Sitamarhi</span>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <div class="d-flex align-items-center text-muted">
                        <div class="location-icon distance me-2">
                            <i class="fas fa-route"></i>
                        </div>
                        <span>2.5 km</span>
                    </div>
                    <span class="fw-bold text-success">₹450 (COD)</span>
                </div>
                
                <!-- Accept Button -->
                <button class="accept-btn btn text-white fw-bold w-100 mt-3" style="border-radius: 12px; padding: 14px;">
                    Accept Order
                </button>
            </div>
        </div>

        <!-- Order 2 -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-body p-4">
                <!-- Order Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-2">ORD002</h5>
                        <p class="text-dark mb-0">Fresh Mart Grocery</p>
                    </div>
                    <span class="badge text-white px-3 py-2" style="background: #ff6b35; border-radius: 20px;">
                        <i class="fas fa-clock"></i> 2 min ago
                    </span>
                </div>
                
                <!-- Pickup Location -->
                <div class="d-flex align-items-start mb-3">
                    <div class="location-icon pickup me-2">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="flex-grow-1">
                        <small class="text-muted d-block">Pickup</small>
                        <span class="text-dark">Market Area, Sitamarhi</span>
                    </div>
                </div>
                
                <!-- Delivery Location -->
                <div class="d-flex align-items-start mb-3">
                    <div class="location-icon delivery me-2">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="flex-grow-1">
                        <small class="text-muted d-block">Delivery</small>
                        <span class="text-dark">Colony Road, Sitamarhi</span>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <div class="d-flex align-items-center text-muted">
                        <div class="location-icon distance me-2">
                            <i class="fas fa-route"></i>
                        </div>
                        <span>1.8 km</span>
                    </div>
                    <span class="fw-bold text-success">₹320 (COD)</span>
                </div>
                
                <!-- Accept Button -->
                <button class="accept-btn btn text-white fw-bold w-100 mt-3" style="border-radius: 12px; padding: 14px;">
                    Accept Order
                </button>
            </div>
        </div>
    </div>

    <!-- History Tab -->
    <div id="history-tab" class="tab-content mt-3">
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">ORD100</h5>
                        <p class="text-dark mb-1">Pizza Paradise</p>
                        <small class="text-muted">2025-10-14 • 2:30 PM</small>
                    </div>
                    <div class="text-end">
                        <span class="badge px-3 py-2 mb-2 d-inline-flex align-items-center gap-2" style="background: #e8f5e9; color: #2e7d32; border-radius: 20px;">
                            <i class="fas fa-check"></i> Delivered
                        </span>
                        <div class="fw-bold text-success">+₹50</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">ORD101</h5>
                        <p class="text-dark mb-1">Desi Dhaba</p>
                        <small class="text-muted">2025-10-14 • 12:15 PM</small>
                    </div>
                    <div class="text-end">
                        <span class="badge px-3 py-2 mb-2 d-inline-flex align-items-center gap-2" style="background: #e8f5e9; color: #2e7d32; border-radius: 20px;">
                            <i class="fas fa-check"></i> Delivered
                        </span>
                        <div class="fw-bold text-success">+₹40</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">ORD102</h5>
                        <p class="text-dark mb-1">Tech Store</p>
                        <small class="text-muted">2025-10-13 • 5:45 PM</small>
                    </div>
                    <div class="text-end">
                        <span class="badge px-3 py-2 mb-2 d-inline-flex align-items-center gap-2" style="background: #e8f5e9; color: #2e7d32; border-radius: 20px;">
                            <i class="fas fa-check"></i> Delivered
                        </span>
                        <div class="fw-bold text-success">+₹60</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(event, tabName) {
    event.preventDefault();
    
    // Remove active class from all tabs
    document.querySelectorAll('.order-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Add active class to clicked tab
    event.target.classList.add('active');
    
    // Show selected tab content
    document.getElementById(tabName + '-tab').classList.add('active');
}
</script>
@endsection

