       <div class="d-flex justify-content-around bg-white border-top shadow-sm py-2 position-fixed bottom-0 start-0 end-0" style="z-index: 1000; transition: none !important; animation: none !important;">
            <a href="{{ route('delivery.dashboard') }}" class="d-flex flex-column align-items-center text-decoration-none px-2 {{ request()->routeIs('delivery.dashboard') ? '' : 'text-muted' }}" style="transition: none;">
                <i class="bi bi-house-door-fill fs-6 mb-1 {{ request()->routeIs('delivery.dashboard') ? 'text-primary' : '' }}"></i>
                <span class="small {{ request()->routeIs('delivery.dashboard') ? 'text-primary' : '' }}">Dashboard</span>
            </a>
         
            <a href="{{ route('delivery.withdraw') }}" class="d-flex flex-column align-items-center text-decoration-none px-2 {{ request()->routeIs('delivery.withdraw') ? '' : 'text-muted' }}" style="transition: none;">
                <i class="bi bi-wallet fs-6 mb-1 {{ request()->routeIs('delivery.withdraw') ? 'text-primary' : '' }}"></i>
                <span class="small {{ request()->routeIs('delivery.withdraw') ? 'text-primary' : '' }}">Withdraw</span>
            </a>
            <a href="{{ route('delivery.profile') }}" class="d-flex flex-column align-items-center text-decoration-none px-2 {{ request()->routeIs('delivery.profile') ? '' : 'text-muted' }}" style="transition: none;">
                <i class="bi bi-person fs-6 mb-1 {{ request()->routeIs('delivery.profile') ? 'text-primary' : '' }}"></i>
                <span class="small {{ request()->routeIs('delivery.profile') ? 'text-primary' : '' }}">Profile</span>
            </a>
        </div>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>