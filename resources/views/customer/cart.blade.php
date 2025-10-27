<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - AYD</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: var(--bs-light);
        }
        
        .cart-header {
            background: var(--bs-success);
            border-radius: 0 0 20px 20px;
        }
        
        .item-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s ease;
        }
        
        .item-card:hover {
            transform: translateY(-2px);
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
        }
        
        .quantity-control {
            background: var(--bs-light);
            border-radius: 20px;
            padding: 5px 10px;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .quantity-btn.minus {
            background: var(--bs-gray-300);
            color: var(--bs-gray-600);
        }
        
        .quantity-btn.plus {
            background: var(--bs-success);
            color: var(--bs-white);
        }
        
        .bill-summary {
            background: var(--bs-white);
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .checkout-btn {
            background: var(--bs-success);
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .bottom-nav {
            background: var(--bs-white);
            border-radius: 20px 20px 0 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.08);
        }
        
        .nav-item {
            text-align: center;
            padding: 10px 5px;
        }
        
        .nav-item.active {
            color: var(--bs-success);
        }
        
        .nav-icon {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--bs-danger);
            color: var(--bs-white);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="cart-header p-4 text-white w-100">
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="fw-bold mb-1">My Cart</h1>
                    <p class="mb-0 opacity-75">3 items</p>
                </div>
                <button class="btn btn-light rounded-circle" style="width: 40px; height: 40px;" onclick="goBack()">
                    <i class="fas fa-arrow-left text-dark"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Cart Items Section -->
    <div class="container-fluid px-3 py-4">
        <!-- Chicken Burger Card -->
        <div class="card item-card mb-3">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="Chicken Burger" class="item-image">
                    </div>
                    <div class="col">
                        <h6 class="fw-bold text-dark mb-1">Chicken Burger</h6>
                        <p class="text-success fw-semibold mb-0">₹150</p>
                        <div class=" d-flex align-items-center mt-1">
                            <button class="quantity-btn minus me-2" onclick="decreaseQuantity('chicken-burger')">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="fw-bold mx-2" id="chicken-burger-qty">2</span>
                            <button class="quantity-btn plus ms-2" onclick="increaseQuantity('chicken-burger')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-auto">
                        <button class="btn btn-link text-danger p-0" onclick="removeItem('chicken-burger')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- French Fries Card -->
        <div class="card item-card mb-3">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="French Fries" class="item-image">
                    </div>
                    <div class="col">
                        <h6 class="fw-bold text-dark mb-1">French Fries</h6>
                        <p class="text-success fw-semibold mb-0">₹80</p>
                        <div class=" d-flex align-items-center mt-1">
                            <button class="quantity-btn minus me-2" onclick="decreaseQuantity('french-fries')">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="fw-bold mx-2" id="french-fries-qty">1</span>
                            <button class="quantity-btn plus ms-2" onclick="increaseQuantity('french-fries')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-auto">
                        <button class="btn btn-link text-danger p-0" onclick="removeItem('french-fries')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coke Card -->
        <div class="card item-card mb-3">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="https://images.unsplash.com/photo-1629203851122-3726ecdf080e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="Coke" class="item-image">
                    </div>
                    <div class="col">
                        <h6 class="fw-bold text-dark mb-1">Coke</h6>
                        <p class="text-success fw-semibold mb-0">₹70</p>
                        <div class=" mt-1 d-flex align-items-center">
                            <button class="quantity-btn minus me-2" onclick="decreaseQuantity('coke')">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="fw-bold mx-2" id="coke-qty">2</span>
                            <button class="quantity-btn plus ms-2" onclick="increaseQuantity('coke')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                 
                    <div class="col-auto">
                        <button class="btn btn-link text-danger p-0" onclick="removeItem('coke')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bill Summary Section -->
    <div class="container-fluid px-3 mb-4">
        <div class="bill-summary p-4">
            <h6 class="fw-bold text-dark mb-3">Bill Summary</h6>
            
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Subtotal</span>
                <span class="fw-semibold">₹520</span>
            </div>
            
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Delivery Fee</span>
                <span class="fw-semibold">₹30</span>
            </div>
            
            <hr class="my-3">
            
            <div class="d-flex justify-content-between">
                <span class="fw-bold text-dark">Total</span>
                <span class="fw-bold text-success">₹550</span>
            </div>
        </div>
    </div>

    <!-- Checkout Button -->
    <div class="container-fluid px-3 mb-5 pb-5">
        <button class="btn checkout-btn text-white w-100" onclick="proceedToCheckout()">
            Proceed to Checkout (₹550)
        </button>
    </div>

    @include('customer.include.footer')

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Go back functionality
        function goBack() {
            window.history.back();
        }

        // Quantity control functions
        function increaseQuantity(itemId) {
            const qtyElement = document.getElementById(itemId + '-qty');
            let currentQty = parseInt(qtyElement.textContent);
            qtyElement.textContent = currentQty + 1;
            updateCartTotal();
        }

        function decreaseQuantity(itemId) {
            const qtyElement = document.getElementById(itemId + '-qty');
            let currentQty = parseInt(qtyElement.textContent);
            if (currentQty > 1) {
                qtyElement.textContent = currentQty - 1;
                updateCartTotal();
            }
        }

        // Remove item function
        function removeItem(itemId) {
            if (confirm('Are you sure you want to remove this item?')) {
                const itemCard = document.querySelector(`[onclick*="${itemId}"]`).closest('.item-card');
                itemCard.remove();
                updateCartTotal();
                updateItemCount();
            }
        }

        // Update cart total
        function updateCartTotal() {
            // This would typically calculate based on current quantities
            // For demo purposes, keeping static values
            console.log('Cart total updated');
        }

        // Update item count
        function updateItemCount() {
            const itemCards = document.querySelectorAll('.item-card');
            const itemCount = itemCards.length;
            document.querySelector('.cart-header p').textContent = itemCount + ' items';
            document.querySelector('.cart-badge').textContent = itemCount;
        }

        // Proceed to checkout
        function proceedToCheckout() {
            // Redirect to checkout page
            window.location.href = '{{ route("customer.checkout") }}';
        }

    </script>
</body>
</html>
