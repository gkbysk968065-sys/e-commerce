<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AYD</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: var(--bs-light);
        }
        
        .checkout-header {
            background: var(--bs-success);
            border-radius: 0 0 20px 20px;
        }
        
        .section-title {
            font-weight: bold;
            color: var(--bs-dark);
            margin-bottom: 1rem;
        }
        
        .address-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .address-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }
        
        .address-card.selected {
            background: #e8f5e8;
            border: 2px solid var(--bs-success);
        }
        
        .address-card:not(.selected) {
            background: var(--bs-white);
            border: 1px solid var(--bs-gray-200);
        }
        
        .payment-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .payment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }
        
        .payment-card.selected {
            background: #e8f5e8;
            border: 2px solid var(--bs-success);
        }
        
        .payment-card:not(.selected) {
            background: var(--bs-white);
            border: 1px solid var(--bs-gray-200);
        }
        
        .payment-card.disabled {
            background: var(--bs-gray-100);
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .order-summary-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            background: var(--bs-white);
        }
        
        .place-order-btn {
            background: var(--bs-success);
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-weight: bold;
            font-size: 1.1rem;
            color: var(--bs-white);
        }
        
        .place-order-btn:hover {
            background: var(--bs-success-emphasis);
            color: var(--bs-white);
        }
        
        .radio-btn {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid var(--bs-gray-300);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .radio-btn.selected {
            border-color: var(--bs-success);
            background: var(--bs-success);
        }
        
        .radio-btn.selected::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--bs-white);
        }
        
        .add-new-btn {
            background: var(--bs-white);
            border: 1px solid var(--bs-success);
            border-radius: 20px;
            padding: 5px 15px;
            color: var(--bs-success);
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .add-new-btn:hover {
            background: var(--bs-success);
            color: var(--bs-white);
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="checkout-header p-4 text-white">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <button class="btn btn-light rounded-circle me-3" style="width: 40px; height: 40px;" onclick="goBack()">
                    <i class="fas fa-arrow-left text-dark"></i>
                </button>
                <div class="text-center flex-grow-1">
                    <h1 class="fw-bold mb-0">Checkout</h1>
                </div>
                <div style="width: 40px;"></div> <!-- Spacer for centering -->
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid px-3 py-4">
        <!-- Delivery Address Section -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="section-title mb-0">Delivery Address</h5>
                <button class="btn add-new-btn" onclick="addNewAddress()">
                    <i class="fas fa-plus me-1"></i>Add New
                </button>
            </div>
            
            <!-- Home Address Card -->
            <div class="address-card selected mb-3 p-3" onclick="selectAddress('home')">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="radio-btn selected me-3"></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-map-marker-alt text-success fs-5"></i>
                    </div>
                    <div class="col">
                        <div class="fw-bold text-dark mb-1">Home</div>
                        <div class="text-muted small">House No. 123, Ward 5, Sitamarhi, Bihar - 843302</div>
                    </div>
                </div>
            </div>
            
            <!-- Office Address Card -->
            <div class="address-card mb-3 p-3" onclick="selectAddress('office')">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="radio-btn me-3"></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-map-marker-alt text-muted fs-5"></i>
                    </div>
                    <div class="col">
                        <div class="fw-bold text-dark mb-1">Office</div>
                        <div class="text-muted small">Main Road, Near Bus Stand, Sitamarhi, Bihar - 843301</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Method Section -->
        <div class="mb-4">
            <h5 class="section-title">Payment Method</h5>
            
            <!-- Cash on Delivery Card -->
            <div class="payment-card selected mb-3 p-3" onclick="selectPayment('cod')">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="radio-btn selected me-3"></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave text-success fs-5"></i>
                    </div>
                    <div class="col">
                        <div class="fw-bold text-dark">Cash on Delivery</div>
                    </div>
                </div>
            </div>
            
            <!-- UPI/Cards Card -->
            <div class="payment-card disabled mb-3 p-3" onclick="selectPayment('upi')">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="radio-btn me-3"></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-credit-card text-muted fs-5"></i>
                    </div>
                    <div class="col">
                        <div class="fw-bold text-muted">UPI / Cards</div>
                        <div class="text-muted small">Coming Soon</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary Section -->
        <div class="mb-4">
            <h5 class="section-title">Order Summary</h5>
            
            <div class="order-summary-card p-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Item Total</span>
                    <span class="fw-semibold">₹450</span>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Delivery Fee</span>
                    <span class="fw-semibold">₹30</span>
                </div>
                
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Taxes</span>
                    <span class="fw-semibold">₹20</span>
                </div>
                
                <hr class="my-3">
                
                <div class="d-flex justify-content-between">
                    <span class="fw-bold text-dark">Total Amount</span>
                    <span class="fw-bold text-success fs-5">₹500</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Place Order Button -->
    <div class="container-fluid px-3 pb-5">
        <button class="btn place-order-btn w-100" onclick="placeOrder()">
            Place Order (₹500)
        </button>
    </div>

    @include('customer.include.footer')

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Go back functionality
        function goBack() {
            window.history.back();
        }

        // Address selection
        function selectAddress(addressType) {
            // Remove selected class from all address cards
            document.querySelectorAll('.address-card').forEach(card => {
                card.classList.remove('selected');
                const radioBtn = card.querySelector('.radio-btn');
                radioBtn.classList.remove('selected');
                const icon = card.querySelector('.fas');
                icon.classList.remove('text-success');
                icon.classList.add('text-muted');
            });
            
            // Add selected class to clicked card
            const selectedCard = event.currentTarget;
            selectedCard.classList.add('selected');
            const radioBtn = selectedCard.querySelector('.radio-btn');
            radioBtn.classList.add('selected');
            const icon = selectedCard.querySelector('.fas');
            icon.classList.remove('text-muted');
            icon.classList.add('text-success');
            
            console.log('Selected address:', addressType);
        }

        // Payment method selection
        function selectPayment(paymentType) {
            if (paymentType === 'upi') {
                alert('UPI / Cards payment coming soon!');
                return;
            }
            
            // Remove selected class from all payment cards
            document.querySelectorAll('.payment-card').forEach(card => {
                card.classList.remove('selected');
                const radioBtn = card.querySelector('.radio-btn');
                radioBtn.classList.remove('selected');
                const icon = card.querySelector('.fas');
                icon.classList.remove('text-success');
                icon.classList.add('text-muted');
            });
            
            // Add selected class to clicked card
            const selectedCard = event.currentTarget;
            selectedCard.classList.add('selected');
            const radioBtn = selectedCard.querySelector('.radio-btn');
            radioBtn.classList.add('selected');
            const icon = selectedCard.querySelector('.fas');
            icon.classList.remove('text-muted');
            icon.classList.add('text-success');
            
            console.log('Selected payment:', paymentType);
        }

        // Add new address
        function addNewAddress() {
            alert('Add new address functionality will be implemented here!');
        }

        // Place order
        function placeOrder() {
            if (confirm('Confirm your order for ₹500?')) {
                alert('Order placed successfully! Redirecting to orders...');
                
                // Redirect to orders page
                setTimeout(() => {
                    window.location.href = '{{ route("customer.orders") }}';
                }, 1500);
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial selections
            console.log('Checkout page loaded');
        });
    </script>
</body>
</html>
