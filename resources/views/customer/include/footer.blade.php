<!-- Bottom Navigation Footer -->
<div class="bottom-nav fixed-bottom bg-white border-top shadow">
    <div class="container-fluid">
        <div class="row">
            <div class="col nav-item text-center py-2 {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home d-block mb-1"></i>
                <span class="small">Home</span>
            </div>
            <div class="col nav-item text-center py-2 {{ request()->routeIs('customer.orders') ? 'active' : '' }}">
                <i class="fas fa-box d-block mb-1"></i>
                <span class="small">Orders</span>
            </div>
            <div class="col nav-item text-center py-2 {{ request()->routeIs('customer.cart') ? 'active' : '' }}">
                <i class="fas fa-box d-block mb-1"></i>
                <span class="small">Cart</span>
            </div>
            <!-- <div class="col nav-item text-center py-2 position-relative " href="" >
                
                <i class="fas fa-shopping-cart d-block mb-1 position-relative">
                    <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                </i>
                <span class="small">Cart</span>
            </div> -->
            <div class="col nav-item text-center py-2 {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
                <i class="fas fa-user d-block mb-1"></i>
                <span class="small">Profile</span>
            </div>
        </div>
    </div>
</div>

<script>
// Bottom navigation functionality
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.bottom-nav .nav-item');
    
    navItems.forEach(item => {
        item.addEventListener('click', function() {
            navItems.forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');
            
            const pageName = this.querySelector('span').textContent.toLowerCase();
            
            switch(pageName) {
                case 'home':
                    window.location.href = '/customer-dashboard';
                    break;
                case 'orders':
                    window.location.href = '/customer/orders';
                    break;
                case 'cart':
                    window.location.href = '/customer/cart';
                    break;
                case 'profile':
                    window.location.href = '/customer/profile';
                    break;
            }
        });
    });
});
</script>
