
<nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('admin.users.index') }}" class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>User Management</span>
                </a>
                
                <a href="{{ route('admin.roles.index') }}" class="menu-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <i class="fas fa-user-tag"></i>
                    <span>Role Management</span>
                </a>
                
                <a href="{{ route('admin.shops.index') }}" class="menu-item {{ request()->routeIs('admin.shops.*') ? 'active' : '' }}">
                    <i class="fas fa-store"></i>
                    <span>Shop Management</span>
                </a>
                
                <a href="{{ route('admin.categories.index') }}" class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>
                    <span>Category Management</span>
                </a>
                
                <a href="{{ route('admin.menu-items.index') }}" class="menu-item {{ request()->routeIs('admin.menu-items.*') ? 'active' : '' }}">
                    <i class="fas fa-utensils"></i>
                    <span>Menu Items</span>
                </a>
                
                <a href="{{ route('admin.orders.index') }}" class="menu-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Order Management</span>
                </a>
                
                <a href="{{ route('admin.reviews.index') }}" class="menu-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <i class="fas fa-star"></i>
                    <span>Reviews</span>
                </a>
                
                <a href="{{ route('admin.addresses.index') }}" class="menu-item {{ request()->routeIs('admin.addresses.*') ? 'active' : '' }}">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Addresses</span>
                </a>
                
                <a href="{{ route('admin.bank-accounts.index') }}" class="menu-item {{ request()->routeIs('admin.bank-accounts.*') ? 'active' : '' }}">
                    <i class="fas fa-university"></i>
                    <span>Bank Accounts</span>
                </a>
                
                <a href="{{ route('admin.withdrawals.index') }}" class="menu-item {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Withdrawals</span>
                </a>
                
                <a href="{{ route('admin.wallets.index') }}" class="menu-item {{ request()->routeIs('admin.wallets.*') ? 'active' : '' }}">
                    <i class="fas fa-wallet"></i>
                    <span>Wallets</span>
                </a>
                
                <div style="margin-top: 30px;">
                    <a href="{{ route('logout') }}" class="menu-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </nav>