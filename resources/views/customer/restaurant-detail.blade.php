<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Details - AYD</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .restaurant-header {
            height: 250px;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
        }
        
        .nav-tabs {
            border: none;
            background: var(--bs-gray-200);
            border-radius: 12px;
            padding: 4px;
            margin: 20px 0;
            width: 100%;
        }
        
        .nav-tabs .nav-item {
            flex: 1;
        }
        
        .nav-tabs .nav-link {
            border: none;
            border-radius: 8px;
            color: var(--bs-gray-600);
            font-weight: 500;
            padding: 12px 24px;
            margin: 0;
            background: transparent;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
        }
        
        .nav-tabs .nav-link.active {
            background: var(--bs-white);
            color: var(--bs-gray-700);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            font-weight: 600;
        }
        
        .nav-tabs .nav-link:hover {
            color: var(--bs-gray-700);
        }
    </style>
</head>
<body>
    <!-- Restaurant Header -->
    <div class="restaurant-header " >
        <button class="btn btn-light rounded-circle position-absolute top-0 start-0 m-3 shadow" style="width: 40px; height: 40px;" onclick="goBack()">
            <i class="fas fa-arrow-left text-dark"></i>
        </button>
    </div>
        <div class="w-100  p-4 position-relative">
            <h1 class="display-5 fw-bold mb-2 " id="restaurantName">Burger King</h1>
            <p class="mb-3 fs-5 -50" id="restaurantCategory">Fast Food</p>
            <div class="d-flex gap-4 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-star text-warning fs-5"></i>
                    <span class="fw-medium fs-6 " id="restaurantRating">4.5</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-map-marker-alt fs-5 "></i>
                    <span class="fw-medium fs-6 " id="restaurantDistance">0.8 km</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-clock fs-5 "></i>
                    <span class="fw-medium fs-6 " id="restaurantDeliveryTime">15-20 min</span>
                </div>
            </div>
        </div>

    <!-- Main Content -->
    <div class="container-fluid px-3 py-3 mb-5 pb-5">
        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs d-flex" id="restaurantTabs" role="tablist">
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link active" id="menu-tab" data-bs-toggle="tab" data-bs-target="#menu" type="button" role="tab">
                    Menu
                </button>
            </li>
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                    Info
                </button>
            </li>
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
                    Reviews
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="restaurantTabContent">
            <!-- Menu Tab -->
            <div class="tab-pane fade show active" id="menu" role="tabpanel">
                <div id="menuItems">
                    <!-- Menu items will be loaded dynamically -->
                </div>
            </div>

            <!-- Info Tab -->
            <div class="tab-pane fade" id="info" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-2 mb-3">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-light rounded-2 p-2 me-3">
                                    <i class="fas fa-info-circle text-muted"></i>
                                </div>
                                <h6 class="mb-0 fw-bold text-dark">About</h6>
                            </div>
                            <p class="text-muted mb-0" id="aboutText">Best burgers in town with premium ingredients and fastest delivery.</p>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-light rounded-2 p-2 me-3">
                                    <i class="fas fa-map-marker-alt text-muted"></i>
                                </div>
                                <h6 class="mb-0 fw-bold text-dark">Location</h6>
                            </div>
                            <p class="text-muted mb-0" id="locationText">Sitamarhi, Bihar - 0.8 km away</p>
                        </div>
                        
                        <div class="mb-0">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-light rounded-2 p-2 me-3">
                                    <i class="fas fa-clock text-muted"></i>
                                </div>
                                <h6 class="mb-0 fw-bold text-dark">Delivery Time</h6>
                            </div>
                            <p class="text-muted mb-0" id="deliveryTimeText">15-20 min</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Tab -->
            <div class="tab-pane fade" id="reviews" role="tabpanel">
                <div id="reviewsList">
                    <!-- Reviews will be loaded dynamically -->
                </div>
            </div>
        </div>
    </div>

    @include('customer.include.footer')

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Restaurant data
        const restaurantData = {
            'Burger King': {
                name: 'Burger King',
                category: 'Fast Food',
                rating: 4.5,
                distance: '0.8 km',
                deliveryTime: '15-20 min',
                about: 'Best burgers in town with premium ingredients and fastest delivery.',
                location: 'Sitamarhi, Bihar - 0.8 km away',
                menu: [
                    {
                        name: 'Chicken Burger',
                        price: 150,
                        image: 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                        dietary: 'non-veg'
                    },
                    {
                        name: 'Veggie Burger',
                        price: 120,
                        image: 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                        dietary: 'veg'
                    },
                    {
                        name: 'Cheese Burger',
                        price: 180,
                        image: 'https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                        dietary: 'non-veg'
                    },
                    {
                        name: 'French Fries',
                        price: 80,
                        image: 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                        dietary: 'veg'
                    },
                    {
                        name: 'Coke',
                        price: 70,
                        image: 'https://images.unsplash.com/photo-1581636625402-29b2a704ef13?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                        dietary: 'veg'
                    }
                ],
                reviews: [
                    {
                        name: 'Rajesh Kumar',
                        rating: 5,
                        text: 'Amazing burgers! Fast delivery too.',
                        time: '2 days ago'
                    },
                    {
                        name: 'Priya Singh',
                        rating: 4,
                        text: 'Good quality food. Slightly expensive.',
                        time: '1 week ago'
                    },
                    {
                        name: 'Amit Sharma',
                        rating: 5,
                        text: 'Best burger joint in town. Highly recommended!',
                        time: '3 days ago'
                    }
                ]
            },
            'Pizza Paradise': {
                name: 'Pizza Paradise',
                category: 'Italian',
                rating: 4.6,
                distance: '2.1 km',
                deliveryTime: '25-30 min',
                about: 'Authentic Italian pizzas with fresh ingredients and traditional recipes.',
                location: 'Sitamarhi, Bihar - 2.1 km away',
                menu: [
                    {
                        name: 'Margherita Pizza',
                        price: 200,
                        image: 'https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                        dietary: 'veg'
                    },
                    {
                        name: 'Pepperoni Pizza',
                        price: 250,
                        image: 'https://images.unsplash.com/photo-1628840042765-356cda07504e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                        dietary: 'non-veg'
                    },
                    {
                        name: 'Chicken Pizza',
                        price: 280,
                        image: 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
                        dietary: 'non-veg'
                    }
                ],
                reviews: [
                    {
                        name: 'Suresh Kumar',
                        rating: 5,
                        text: 'Delicious pizza with authentic taste!',
                        time: '1 day ago'
                    },
                    {
                        name: 'Meera Patel',
                        rating: 4,
                        text: 'Good pizza but delivery takes time.',
                        time: '5 days ago'
                    }
                ]
            }
        };

        // Get restaurant name from URL parameter
        function getRestaurantName() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('restaurant') || 'Burger King';
        }

        // Load restaurant data
        function loadRestaurantData() {
            const restaurantName = getRestaurantName();
            const restaurant = restaurantData[restaurantName];
            
            if (!restaurant) {
                console.error('Restaurant not found:', restaurantName);
                return;
            }

            // Update header information
            document.getElementById('restaurantName').textContent = restaurant.name;
            document.getElementById('restaurantCategory').textContent = restaurant.category;
            document.getElementById('restaurantRating').textContent = restaurant.rating;
            document.getElementById('restaurantDistance').textContent = restaurant.distance;
            document.getElementById('restaurantDeliveryTime').textContent = restaurant.deliveryTime;

            // Update info section
            document.getElementById('aboutText').textContent = restaurant.about;
            document.getElementById('locationText').textContent = restaurant.location;
            document.getElementById('deliveryTimeText').textContent = restaurant.deliveryTime;

            // Load menu items
            loadMenuItems(restaurant.menu);
            
            // Load reviews
            loadReviews(restaurant.reviews);
        }

        // Load menu items
        function loadMenuItems(menuItems) {
            const menuContainer = document.getElementById('menuItems');
            menuContainer.innerHTML = '';

            menuItems.forEach(item => {
                const menuCard = document.createElement('div');
                menuCard.className = 'card border-0 shadow-sm rounded-2 mb-3';
                menuCard.innerHTML = `
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <img src="${item.image}" alt="${item.name}" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            <div class="col">
                                <h6 class="mb-1 fw-bold text-dark">${item.name}</h6>
                                <div class="text-success fw-bold mb-2">₹${item.price}</div>
                                <button class="btn btn-success btn-sm d-flex align-items-center gap-1" onclick="addToCart('${item.name}', ${item.price})">
                                    <i class="fas fa-plus"></i>
                                    Add
                                </button>
                            </div>
                            <div class="col-auto">
                                <span class="badge ${item.dietary === 'veg' ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis'}">
                                    ${item.dietary === 'veg' ? 'Veg' : 'Non-Veg'}
                                </span>
                            </div>
                        </div>
                    </div>
                `;
                menuContainer.appendChild(menuCard);
            });
        }

        // Load reviews
        function loadReviews(reviews) {
            const reviewsContainer = document.getElementById('reviewsList');
            reviewsContainer.innerHTML = '';

            reviews.forEach(review => {
                const reviewCard = document.createElement('div');
                reviewCard.className = 'card border-0 shadow-sm rounded-2 mb-3';
                reviewCard.innerHTML = `
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold text-dark">${review.name}</h6>
                            <div class="d-flex align-items-center gap-1 text-warning">
                                <i class="fas fa-star"></i>
                                <span class="fw-medium">${review.rating}</span>
                            </div>
                        </div>
                        <p class="text-muted mb-2">${review.text}</p>
                        <small class="text-muted">${review.time}</small>
                    </div>
                `;
                reviewsContainer.appendChild(reviewCard);
            });
        }

        // Add to cart functionality
        function addToCart(itemName, price) {
            // Add item to cart (you can implement localStorage or API call here)
            alert(`Added ${itemName} (₹${price}) to cart!`);
            
            // Optional: Redirect to cart page after adding
            setTimeout(() => {
                if (confirm('View your cart?')) {
                    window.location.href = '{{ route("customer.cart") }}';
                }
            }, 1000);
        }

        // Go back functionality
        function goBack() {
            window.history.back();
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadRestaurantData();
        });
    </script>
</body>
</html>
