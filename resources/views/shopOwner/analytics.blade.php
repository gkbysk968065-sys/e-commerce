@extends('shopOwner.layout.app')

@section('content')
    <!-- Summary Cards - 2x2 Grid -->
    <div class="row g-3 g-md-4 mb-4">
        <!-- Total Orders -->
        <div class="col-12 col-sm-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="rounded bg-success bg-opacity-10 p-2 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-box-seam text-success fs-4"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">Total Orders</p>
                                <h3 class="fw-bold mb-0">1,245</h3>
                            </div>
                        </div>
                        <span class="badge bg-success text-white px-3 py-2">
                            <i class="bi bi-arrow-up"></i> +12%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-12 col-sm-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="rounded bg-success bg-opacity-10 p-2 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-currency-rupee text-success fs-4"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">Total Revenue</p>
                                <h3 class="fw-bold mb-0">₹85,420</h3>
                            </div>
                        </div>
                        <span class="badge bg-success text-white px-3 py-2">
                            <i class="bi bi-arrow-up"></i> +18%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-12 col-sm-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="rounded bg-success bg-opacity-10 p-2 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-people text-success fs-4"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">Total Customers</p>
                                <h3 class="fw-bold mb-0">892</h3>
                            </div>
                        </div>
                        <span class="badge bg-success text-white px-3 py-2">
                            <i class="bi bi-arrow-up"></i> +8%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Avg Order Value -->
        <div class="col-12 col-sm-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="rounded bg-danger bg-opacity-10 p-2 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-graph-up-arrow text-danger fs-4"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">Avg Order Value</p>
                                <h3 class="fw-bold mb-0">₹345</h3>
                            </div>
                        </div>
                        <span class="badge bg-danger text-white px-3 py-2">
                            <i class="bi bi-arrow-down"></i> -3%
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Selling Items Section -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-3 p-md-4">
                    <h4 class="fw-bold mb-3">Top Selling Items</h4>
                    
                    <!-- Item 1 -->
                    <div class="bg-light rounded-pill p-3 mb-2" style="background-color: #f8f9fa;">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-info text-white rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1rem;">1</span>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0">Chicken Burger</h6>
                                <p class="text-muted small mb-0">156 orders</p>
                            </div>
                            <div>
                                <span class="text-info fw-bold fs-5">₹23,400</span>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="bg-light rounded-pill p-3 mb-2" style="background-color: #f8f9fa;">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-info text-white rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1rem;">2</span>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0">Cheese Burger</h6>
                                <p class="text-muted small mb-0">142 orders</p>
                            </div>
                            <div>
                                <span class="text-info fw-bold fs-5">₹25,560</span>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="bg-light rounded-pill p-3 mb-2" style="background-color: #f8f9fa;">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-info text-white rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1rem;">3</span>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0">French Fries</h6>
                                <p class="text-muted small mb-0">128 orders</p>
                            </div>
                            <div>
                                <span class="text-info fw-bold fs-5">₹10,240</span>
                            </div>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div class="bg-light rounded-pill p-3 mb-2" style="background-color: #f8f9fa;">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-info text-white rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1rem;">4</span>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0">Veggie Burger</h6>
                                <p class="text-muted small mb-0">95 orders</p>
                            </div>
                            <div>
                                <span class="text-info fw-bold fs-5">₹11,400</span>
                            </div>
                        </div>
                    </div>

                    <!-- Item 5 -->
                    <div class="bg-light rounded-pill p-3 mb-2" style="background-color: #f8f9fa;">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-info text-white rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1rem;">5</span>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0">Coke</h6>
                                <p class="text-muted small mb-0">89 orders</p>
                            </div>
                            <div>
                                <span class="text-info fw-bold fs-5">₹6,230</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Performance Section -->
    <div class="row g-3 g-md-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-3 p-md-4">
                    <h4 class="fw-bold mb-3">Recent Performance</h4>
                    
                    <!-- Day 1 -->
                    <div class="border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">Oct 15</h6>
                                <p class="text-muted small mb-0">24 orders</p>
                            </div>
                            <div>
                                <span class="text-success fw-bold">₹4,850</span>
                            </div>
                        </div>
                    </div>

                    <!-- Day 2 -->
                    <div class="border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">Oct 14</h6>
                                <p class="text-muted small mb-0">31 orders</p>
                            </div>
                            <div>
                                <span class="text-success fw-bold">₹6,200</span>
                            </div>
                        </div>
                    </div>

                    <!-- Day 3 -->
                    <div class="border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">Oct 13</h6>
                                <p class="text-muted small mb-0">28 orders</p>
                            </div>
                            <div>
                                <span class="text-success fw-bold">₹5,450</span>
                            </div>
                        </div>
                    </div>

                    <!-- Day 4 -->
                    <div class="border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">Oct 12</h6>
                                <p class="text-muted small mb-0">22 orders</p>
                            </div>
                            <div>
                                <span class="text-success fw-bold">₹4,100</span>
                            </div>
                        </div>
                    </div>

                    <!-- Day 5 -->
                    <div class="py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">Oct 11</h6>
                                <p class="text-muted small mb-0">26 orders</p>
                            </div>
                            <div>
                                <span class="text-success fw-bold">₹5,020</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
