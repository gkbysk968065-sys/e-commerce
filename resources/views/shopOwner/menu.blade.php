@extends('shopOwner.layout.app')

@section('content')
    <!-- Header Section -->
    <div class="bg-primary bg-gradient text-white p-3 p-md-4 p-lg-5 mb-3 mb-md-4 mb-lg-5 mx-n3 mx-md-n4 px-3 px-md-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-8">
                <h1 class="m-0 mb-1 mb-md-2 fs-2 fs-md-1 fs-lg-3 fw-bold">Menu Management</h1>
                <p class="m-0 fs-6 fs-md-5">Manage your items</p>
            </div>
            <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                <button class="btn btn-outline-light btn-lg rounded-pill px-4">
                    <i class="bi bi-plus-circle me-2"></i>Add Item</button>
            </div>
        </div>
    </div>

    <!-- Burgers Category -->
    <h3 class="fw-bold mb-3 mb-md-4">Burgers</h3>
    <div class="mb-4">
        <!-- Cheese Burger -->
        <div class="card shadow-sm border-0 mb-2" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center">
                    <img src="https://via.placeholder.com/80x80/FF6B35/FFFFFF?text=Burger" class="rounded me-3" alt="Burger" style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1">Cheese Burger</h5>
                        <p class="text-primary mb-0 fs-5 fw-bold">₹180</p>
                        <div class="form-check form-switch d-inline-flex align-items-center mt-1">
                            <input class="form-check-input" type="checkbox" id="available1" checked style="background-color: black;">
                            <label class="form-check-label ms-2 mb-0" for="available1">Available</label>
                        </div>
                    </div>
                    <div class="d-flex flex-column align-items-end">
                        <span class="badge bg-danger rounded-pill mb-2 px-3 py-1">Non-Veg</span>
                        <div class="d-flex gap-1">
                            <button class="btn btn-outline-dark btn-sm rounded" style="width: 35px; height: 35px; padding: 0;">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm rounded" style="width: 35px; height: 35px; padding: 0;">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sides Category -->
    <h3 class="fw-bold mb-3 mb-md-4 mt-4">Sides</h3>
    <div class="mb-4">
        <!-- French Fries -->
        <div class="card shadow-sm border-0 mb-2" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center">
                    <img src="https://via.placeholder.com/80x80/FFE66D/000000?text=Fries" class="rounded me-3" alt="Fries" style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1">French Fries</h5>
                        <p class="text-primary mb-0 fs-5 fw-bold">₹80</p>
                        <div class="form-check form-switch d-inline-flex align-items-center mt-1">
                            <input class="form-check-input" type="checkbox" id="available2" style="background-color: #d3d3d3;">
                            <label class="form-check-label ms-2 mb-0 text-muted" for="available2">Out of Stock</label>
                        </div>
                    </div>
                    <div class="d-flex flex-column align-items-end">
                        <span class="badge bg-success rounded-pill mb-2 px-3 py-1">Veg</span>
                        <div class="d-flex gap-1">
                            <button class="btn btn-outline-dark btn-sm rounded" style="width: 35px; height: 35px; padding: 0;">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm rounded" style="width: 35px; height: 35px; padding: 0;">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Beverages Category -->
    <h3 class="fw-bold mb-3 mb-md-4 mt-4">Beverages</h3>
    <div class="mb-4">
        <!-- Coke -->
        <div class="card shadow-sm border-0 mb-2" style="border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center">
                    <img src="https://via.placeholder.com/80x80/C44569/FFFFFF?text=Coke" class="rounded me-3" alt="Coke" style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1">Coke</h5>
                        <p class="text-primary mb-0 fs-5 fw-bold">₹70</p>
                        <div class="form-check form-switch d-inline-flex align-items-center mt-1">
                            <input class="form-check-input" type="checkbox" id="available3" style="background-color: #d3d3d3;">
                            <label class="form-check-label ms-2 mb-0 text-muted" for="available3">Out of Stock</label>
                        </div>
                    </div>
                    <div class="d-flex flex-column align-items-end">
                        <span class="badge bg-success rounded-pill mb-2 px-3 py-1">Veg</span>
                        <div class="d-flex gap-1">
                            <button class="btn btn-outline-dark btn-sm rounded" style="width: 35px; height: 35px; padding: 0;">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm rounded" style="width: 35px; height: 35px; padding: 0;">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
