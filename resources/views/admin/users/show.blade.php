<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - Admin Panel</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .admin-panel {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .user-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            margin: 0 auto 20px;
        }
        
        .user-info {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .user-name {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .user-email {
            color: #666;
            font-size: 16px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        
        .info-value {
            color: #333;
        }
        
        .role-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }
        
        .role-admin {
            background-color: #dc3545;
            color: white;
        }
        
        .role-customer {
            background-color: #007bff;
            color: white;
        }
        
        .role-show-owner {
            background-color: #fd7e14;
            color: white;
        }
        
        .role-delivery {
            background-color: #28a745;
            color: white;
        }
        
        .status-active {
            background-color: #28a745;
            color: white;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 500;
        }
        
        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 500;
        }
    </style>
</head>
<body class="admin-panel">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center py-3">
                    <h2 class="mb-0">
                        <i class="fas fa-user me-2"></i>User Details
                    </h2>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Users
                    </a>
                </div>

                <!-- User Card -->
                <div class="user-card">
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="user-name">{{ $user->name }}</div>
                        <div class="user-email">{{ $user->email }}</div>
                    </div>

                    <div class="user-details">
                        <div class="info-row">
                            <span class="info-label">User ID</span>
                            <span class="info-value">#{{ $user->id }}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Phone Number</span>
                            <span class="info-value">{{ $user->phone ?? 'N/A' }}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Role</span>
                            <span class="info-value">
                                @if($user->role)
                                    <span class="role-badge role-{{ str_replace('-', '_', $user->role->name) }}">
                                        {{ ucfirst(str_replace('-', ' ', $user->role->name)) }}
                                    </span>
                                @else
                                    <span class="role-badge role-customer">No Role</span>
                                @endif
                            </span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Status</span>
                            <span class="info-value">
                                <span class="role-badge status-active">Active</span>
                            </span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Member Since</span>
                            <span class="info-value">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Last Updated</span>
                            <span class="info-value">{{ $user->updated_at->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i>Edit User
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
