<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery - AYD</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .shop-card {
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        
        .shop-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        
        .shop-card * {
            pointer-events: none;
        }
        
        .bottom-nav {
            z-index: 1000;
        }
    </style>
</head>
<body>
    <!-- Top Header with Green Background -->
    <div class="app-header  rounded-3">
        <div class="container-fluid px-3">
            <div class="row align-items-center mb-2">
                <div class="col-12">
                    <div class="location-info d-flex align-items-center">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <span class="delivering-to me-1">Delivering to</span>
                        <span class="location-name">Sitamarhi, Bihar</span>
                    </div>
                </div>
            </div>
            
            <div class="row py-4">
                <div class="col-12">
                    <div class="search-container position-relative">
                        <i class="fas fa-search search-icon position-absolute"></i>
                        <input type="text" class="form-control search-input" placeholder="Search nearby shops or restaurants...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid px-3 py-3 mb-4">
        <!-- Categories Section -->
        <div class="categories-section mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold">Categories</h5>
                <span class="clear-filter text-success small fw-medium">X Clear Filter</span>
            </div>
            
            <div class="row g-3">
                <div class="col-3 col-sm-3">
                    <div class="category-card active">
                        <i class="fas fa-utensils"></i>
                        <span>Food</span>
                    </div>
                </div>
                <div class="col-3 col-sm-3">
                    <div class="category-card">
                        <i class="fas fa-shopping-basket"></i>
                        <span>Groceries</span>
                    </div>
                </div>
                <div class="col-3 col-sm-3">
                    <div class="category-card">
                        <i class="fas fa-star"></i>
                        <span>Essentials</span>
                    </div>
                </div>
                <div class="col-3 col-sm-3">
                    <div class="category-card">
                        <i class="fas fa-laptop"></i>
                        <span>Electronics</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shops Section -->
        <div class="shops-section mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold section-title">Food Shops</h5>
                <span class="results-count text-muted small">4 results</span>
            </div>
            
            <div class="shops-list d-flex flex-column gap-3">
                <!-- Shops will be dynamically loaded here -->
                        </div>
                    </div>
                </div>

    @include('customer.include.footer')

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Shop data for different categories
        const shopData = {
            food: [
                {
                    name: "Burger King",
                    category: "Fast Food",
                    image: "https://via.placeholder.com/70x70/ff6b35/ffffff?text=BK",
                    rating: 4.5,
                    distance: "0.8 km",
                    deliveryTime: "15-20 min"
                },
                {
                    name: "Pizza Paradise",
                    category: "Italian",
                    image: "https://via.placeholder.com/70x70/e74c3c/ffffff?text=PP",
                    rating: 4.6,
                    distance: "2.1 km",
                    deliveryTime: "25-30 min"
                },
                {
                    name: "McDonald's",
                    category: "Fast Food",
                    image: "https://via.placeholder.com/70x70/ffc107/ffffff?text=MC",
                    rating: 4.3,
                    distance: "1.2 km",
                    deliveryTime: "20-25 min"
                },
                {
                    name: "Subway",
                    category: "Sandwiches",
                    image: "https://via.placeholder.com/70x70/28a745/ffffff?text=SW",
                    rating: 4.4,
                    distance: "0.5 km",
                    deliveryTime: "10-15 min"
                }
            ],
            groceries: [
                {
                    name: "Fresh Mart Grocery",
                    category: "Grocery",
                    image: "https://via.placeholder.com/70x70/2ecc71/ffffff?text=FM",
                    rating: 4.7,
                    distance: "1.2 km",
                    deliveryTime: "20-25 min"
                },
                {
                    name: "Bihar Kirana Store",
                    category: "Kirana",
                    image: "https://via.placeholder.com/70x70/8e44ad/ffffff?text=BK",
                    rating: 4.3,
                    distance: "0.5 km",
                    deliveryTime: "12-15 min"
                },
                {
                    name: "Daily Fresh Vegetables",
                    category: "Vegetables & Fruits",
                    image: "https://via.placeholder.com/70x70/27ae60/ffffff?text=DF",
                    rating: 4.5,
                    distance: "0.9 km",
                    deliveryTime: "15-18 min"
                }
            ],
            essentials: [
                {
                    name: "MedPlus Pharmacy",
                    category: "Pharmacy",
                    image: "https://via.placeholder.com/70x70/e74c3c/ffffff?text=MP",
                    rating: 4.6,
                    distance: "0.3 km",
                    deliveryTime: "8-12 min"
                },
                {
                    name: "Daily Needs Store",
                    category: "General Store",
                    image: "https://via.placeholder.com/70x70/3498db/ffffff?text=DN",
                    rating: 4.2,
                    distance: "1.5 km",
                    deliveryTime: "18-22 min"
                },
                {
                    name: "Health Care Plus",
                    category: "Medical",
                    image: "https://via.placeholder.com/70x70/9b59b6/ffffff?text=HC",
                    rating: 4.8,
                    distance: "0.7 km",
                    deliveryTime: "10-15 min"
                },
                {
                    name: "Quick Essentials",
                    category: "Convenience",
                    image: "https://via.placeholder.com/70x70/f39c12/ffffff?text=QE",
                    rating: 4.1,
                    distance: "1.0 km",
                    deliveryTime: "12-18 min"
                }
            ],
            electronics: [
                {
                    name: "Tech Hub Electronics",
                    category: "Electronics",
                    image: "https://via.placeholder.com/70x70/34495e/ffffff?text=TH",
                    rating: 4.8,
                    distance: "0.5 km",
                    deliveryTime: "15-20 min"
                },
                {
                    name: "Mobile & Gadgets",
                    category: "Mobile & Accessories",
                    image: "https://via.placeholder.com/70x70/2c3e50/ffffff?text=MG",
                    rating: 4.5,
                    distance: "1.8 km",
                    deliveryTime: "22-25 min"
                }
            ]
        };

        // Function to render shops
        function renderShops(category) {
            const shopsList = document.querySelector('.shops-list');
            const sectionTitle = document.querySelector('.section-title');
            const resultsCount = document.querySelector('.results-count');
            
            const shops = shopData[category] || [];
            const categoryName = category.charAt(0).toUpperCase() + category.slice(1);
            
            // Update section title and results count
            sectionTitle.textContent = `${categoryName} Shops`;
            resultsCount.textContent = `${shops.length} results`;
            
            // Clear existing shops
            shopsList.innerHTML = '';
            
            // Render shops
            shops.forEach(shop => {
                const shopCard = document.createElement('div');
                shopCard.className = 'shop-card card border-0 shadow-sm rounded-2';
                shopCard.style.cursor = 'pointer';
                shopCard.setAttribute('data-shop-name', shop.name);
                shopCard.innerHTML = `
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="shop-image">
                                    <img src="${shop.image}" alt="${shop.name}" class="rounded">
                                </div>
                            </div>
                            <div class="col">
                                <div class="shop-info">
                                    <h6 class="mb-1 fw-bold">${shop.name}</h6>
                                    <p class="shop-category mb-2 small text-muted">${shop.category}</p>
                                    <div class="shop-details d-flex gap-3 flex-wrap">
                                        <span class="rating small text-muted">
                                            <i class="fas fa-star text-warning"></i> ${shop.rating}
                                        </span>
                                        <span class="distance small text-muted">
                                            <i class="fas fa-map-marker-alt"></i> ${shop.distance}
                                        </span>
                                        <span class="delivery-time small text-muted">
                                            <i class="fas fa-clock"></i> ${shop.deliveryTime}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Add click event to navigate to restaurant detail page
                shopCard.addEventListener('click', function(e) {
                    console.log('Shop card clicked:', shop.name);
                    e.preventDefault();
                    e.stopPropagation();
                    const url = `{{ route('customer.restaurant.detail') }}?restaurant=${encodeURIComponent(shop.name)}`;
                    console.log('Navigating to:', url);
                    window.location.href = url;
                });
                
                shopsList.appendChild(shopCard);
            });
        }

        // Bottom navigation functionality
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.nav-item');
            const categoryCards = document.querySelectorAll('.category-card');
            
            // Load initial food shops
            renderShops('food');

            // Category selection functionality
            categoryCards.forEach(card => {
                card.addEventListener('click', function() {
                    categoryCards.forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Get category from the span text
                    const categoryText = this.querySelector('span').textContent.toLowerCase();
                    renderShops(categoryText);
                });
            });
        });
    </script>
</body>
</html>