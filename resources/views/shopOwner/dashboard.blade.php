@extends('shopOwner.layout.app')

@section('content')
    <!-- Header Section - Full Width -->
    <div class="bg-primary bg-gradient text-white p-3 p-md-4 p-lg-5 mb-3 mb-md-4 mb-lg-5 mx-n3 mx-md-n4 px-3 px-md-4">
        <div class="row">
            <div class="col-12">
                <h1 class="m-0 mb-1 mb-md-2 fs-2 fs-md-1 fs-lg-3 fw-bold"><strong>Burger King</strong></h1>
                <p class="m-0 fs-6 fs-md-5">Manage your orders and menu</p>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 g-md-4 g-lg-5 mb-3 mb-md-4 mb-lg-5">
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card shadow-sm h-100 border-0" style="border-radius: 20px;">
                <div class="card-body text-center p-3 p-md-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light p-2 p-md-3 mb-2 mb-md-3">
                        <i class="fas fa-box fs-4 fs-md-3 text-primary"></i>
                    </div>
                    <h2 class="text-primary mb-1 fs-3 fs-md-2">24</h2>
                    <p class="text-muted mb-0 fw-semibold small">Today's Orders</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card shadow-sm h-100 border-0" style="border-radius: 20px;">
                <div class="card-body text-center p-3 p-md-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light p-2 p-md-3 mb-2 mb-md-3">
                        <i class="fas fa-rupee-sign fs-4 fs-md-3 text-success"></i>
                    </div>
                    <h2 class="text-success mb-1 fs-3 fs-md-2">₹4,850</h2>
                    <p class="text-muted mb-0 fw-semibold small">Today's Revenue</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card shadow-sm h-100 border-0" style="border-radius: 20px;">
                <div class="card-body text-center p-3 p-md-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light p-2 p-md-3 mb-2 mb-md-3">
                        <i class="fas fa-clock fs-4 fs-md-3 text-warning"></i>
                    </div>
                    <h2 class="text-warning mb-1 fs-3 fs-md-2">3</h2>
                    <p class="text-muted mb-0 fw-semibold small">Pending</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="bg-light rounded-pill p-1 p-md-2 mb-3 mb-md-4">
        <ul class="nav nav-pills justify-content-center" role="tablist">
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link active text-dark rounded-pill px-2 px-md-4 py-1 py-md-2 w-100" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                    <span class="small">Pending</span>
                </button>
            </li>
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link text-dark rounded-pill px-2 px-md-4 py-1 py-md-2 w-100" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">
                    <span class="small">Active</span>
                </button>
            </li>
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link text-dark rounded-pill px-2 px-md-4 py-1 py-md-2 w-100" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">
                    <span class="small">Completed</span>
                </button>
            </li>
        </ul>
    </div>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Pending Tab -->
        <div class="tab-pane fade show active" id="pending" role="tabpanel">
            <div class="row g-3 g-md-4">
                <!-- Order Card 1 -->
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="card-title mb-1">ORD001</h5>
                                    <p class="text-muted mb-0">Amit Kumar</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i>2 min ago
                                    </span>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-3">
                                <li><i class="fas fa-circle " style="font-size: 0.5rem;"></i> Chicken Burger x2</li>
                                <li><i class="fas fa-circle " style="font-size: 0.5rem;"></i> Fries x1</li>
                                <li><i class="fas fa-circle " style="font-size: 0.5rem;"></i> Coke x2</li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Total</span>
                                <span class="text-success fw-bold">₹450</span>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-outline-danger flex-fill w-50 h-100  " style="border-radius: 10px; min-height: 50px;">
                                    <i class="fas fa-times me-1"></i>Reject
                                </button>
                                <button class="btn btn-primary flex-fill w-50 h-100 hover:bg-muted-primary hover:text-white" style="border-radius: 10px; min-height: 50px;">
                                    <i class="fas fa-check me-1"></i>Accept
                                </button>
                            </div>

                        

                        </div>
                    </div>
                </div>
                <!-- Order Card 2 -->
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="card-title mb-1">ORD002</h5>
                                    <p class="text-muted mb-0">Priya Singh</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i>5 min ago
                                    </span>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-3">
                                <li><i class="fas fa-circle text-primary" style="font-size: 0.5rem;"></i> Veggie Burger x1</li>
                                <li><i class="fas fa-circle text-primary" style="font-size: 0.5rem;"></i> Coke x1</li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Total</span>
                                <span class="text-success fw-bold">₹190</span>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-outline-danger flex-fill w-50 " style="border-radius: 10px; min-height: 50px;">
                                    <i class="fas fa-times me-1"></i>Reject
                                </button>
                                <button class="btn btn-primary flex-fill w-50 h-100" style="border-radius: 10px; min-height: 50px;">
                                    <i class="fas fa-check me-1"></i>Accept
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Tab -->
        <div class="tab-pane fade" id="active" role="tabpanel">
            <div class="row g-3 g-md-4">
                <!-- Order Card 1 -->
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="card-title mb-1">ORD003</h5>
                                    <p class="text-muted mb-0">Rajesh Kumar</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-info text-white">Preparing</span>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-3">
                                <li><i class="fas fa-circle text-primary" style="font-size: 0.5rem;"></i> Cheese Burger x1</li>
                                <li><i class="fas fa-circle text-primary" style="font-size: 0.5rem;"></i> Fries x2</li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Total</span>
                                <span class="text-primary fw-bold">₹260</span>
                            </div>
                            <button class="btn btn-success w-100 mt-3" style="border-radius: 10px; min-height: 50px;">
                                <i class="fas fa-check-circle me-1"></i>Mark as Ready
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Order Card 2 -->
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="card-title mb-1">ORD004</h5>
                                    <p class="text-muted mb-0">Neha Sharma</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success text-white">Ready</span>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-3">
                                <li><i class="fas fa-circle text-primary" style="font-size: 0.5rem;"></i> Chicken Burger x3</li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Total</span>
                                <span class="text-primary fw-bold">₹450</span>
                            </div>
                            <button class="btn btn-primary w-100 mt-3" style="border-radius: 10px; min-height: 50px;">
                                <i class="fas fa-bell me-1"></i>Notify Delivery Partner
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Completed Tab -->
        <div class="tab-pane fade" id="completed" role="tabpanel">
            <div class="row g-3 g-md-4">
                <!-- Order Card 1 -->
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="card-title mb-1">ORD100</h5>
                                    <p class="text-muted mb-0">Suresh Yadav</p>
                                    <small class="text-muted">10:30 AM</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success text-white">
                                        <i class="fas fa-check me-1"></i>Delivered
                                    </span>
                                    <p class="text-dark fw-bold mt-2 mb-0">₹320</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Order Card 2 -->
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="card-title mb-1">ORD101</h5>
                                    <p class="text-muted mb-0">Ritu Singh</p>
                                    <small class="text-muted">11:15 AM</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success text-white">
                                        <i class="fas fa-check me-1"></i>Delivered
                                    </span>
                                    <p class="text-dark fw-bold mt-2 mb-0">₹180</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection