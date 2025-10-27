<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Dashboard - AYD</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <div class="header">
        <div class="logo">
            <i class="fas fa-store"></i>
        </div>
        <h1 class="brand-title">Shop Dashboard</h1>
        <p class="brand-subtitle">Welcome, {{ $user->name }}!</p>
    </div>

    <div class="auth-card">
        <div class="dashboard-content">
            <div class="dashboard-header">
                <h2><i class="fas fa-store me-2"></i>Shop Owner Portal</h2>
                <p>Manage your business and orders</p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3>0</h3>
                        <p>Pending Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3>₹0</h3>
                        <p>Today's Revenue</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>0</h3>
                        <p>Active Customers</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-actions">
                <a href="#" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New Product
                </a>
                <a href="#" class="btn btn-outline-primary">
                    <i class="fas fa-list me-2"></i>Manage Orders
                </a>
                <a href="#" class="btn btn-outline-secondary">
                    <i class="fas fa-chart-bar me-2"></i>View Analytics
                </a>
                <a href="#" class="btn btn-outline-info">
                    <i class="fas fa-cog me-2"></i>Shop Settings
                </a>
            </div>

            <div class="dashboard-footer">
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
