       <div class="d-flex justify-content-around bg-white border-top shadow-sm py-2 position-fixed bottom-0 start-0 end-0" style="z-index: 1000; transition: none !important; animation: none !important;">
            <a href="{{ route('shop.dashboard') }}" class="d-flex flex-column align-items-center text-decoration-none px-2 {{ request()->routeIs('shop.dashboard') ? '' : 'text-muted' }}" style="transition: none;">
                <i class="bi bi-house-door-fill fs-6 mb-1 {{ request()->routeIs('shop.dashboard') ? 'text-primary' : '' }}"></i>
                <span class="small {{ request()->routeIs('shop.dashboard') ? 'text-primary' : '' }}">Dashboard</span>
            </a>
            <a href="{{ route('shop.menu') }}" class="d-flex flex-column align-items-center text-decoration-none px-2 {{ request()->routeIs('shop.menu') ? '' : 'text-muted' }}" style="transition: none;">
                <i class="bi bi-cup-hot fs-6 mb-1 {{ request()->routeIs('shop.menu') ? 'text-primary' : '' }}"></i>
                <span class="small {{ request()->routeIs('shop.menu') ? 'text-primary' : '' }}">Menu</span>
            </a>
            <a href="{{ route('shop.analytics') }}" class="d-flex flex-column align-items-center text-decoration-none px-2 {{ request()->routeIs('shop.analytics') ? '' : 'text-muted' }}" style="transition: none;">
                <i class="bi bi-graph-up fs-6 mb-1 {{ request()->routeIs('shop.analytics') ? 'text-primary' : '' }}"></i>
                <span class="small {{ request()->routeIs('shop.analytics') ? 'text-primary' : '' }}">Analytics</span>
            </a>
            <a href="{{ route('shop.withdraw') }}" class="d-flex flex-column align-items-center text-decoration-none px-2 {{ request()->routeIs('shop.withdraw') ? '' : 'text-muted' }}" style="transition: none;">
                <i class="bi bi-wallet fs-6 mb-1 {{ request()->routeIs('shop.withdraw') ? 'text-primary' : '' }}"></i>
                <span class="small {{ request()->routeIs('shop.withdraw') ? 'text-primary' : '' }}">Withdraw</span>
            </a>
            <a href="{{ route('shop.profile') }}" class="d-flex flex-column align-items-center text-decoration-none px-2 {{ request()->routeIs('shop.profile') ? '' : 'text-muted' }}" style="transition: none;">
                <i class="bi bi-person fs-6 mb-1 {{ request()->routeIs('shop.profile') ? 'text-primary' : '' }}"></i>
                <span class="small {{ request()->routeIs('shop.profile') ? 'text-primary' : '' }}">Profile</span>
            </a>
        </div>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>