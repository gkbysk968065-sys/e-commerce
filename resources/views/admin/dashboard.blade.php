@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Welcome back, {{ Auth::user()->name }}!</h2>
            <div class="text-muted">
                <i class="fas fa-calendar me-1"></i>
                {{ now()->format('l, F j, Y') }}
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4 g-3">
    <div class="col-xl-3 col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon users me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h3>{{ \App\Models\User::count() }}</h3>
                    <p>Total Users</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon roles me-3">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div>
                    <h3>{{ \App\Models\User::whereHas('role', function($q) { $q->where('name', 'admin'); })->count() }}</h3>
                    <p>Admin Users</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon active me-3">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div>
                    <h3>{{ \App\Models\User::whereHas('role', function($q) { $q->where('name', 'customer'); })->count() }}</h3>
                    <p>Customers</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon pending me-3">
                    <i class="fas fa-store"></i>
                </div>
                <div>
                    <h3>{{ \App\Models\User::whereHas('role', function($q) { $q->where('name', 'show-owner'); })->count() }}</h3>
                    <p>Shop Owners</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4 g-3">
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary w-100">
            <i class="fas fa-user-plus me-2"></i>Add New User
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary w-100">
            <i class="fas fa-users me-2"></i>Manage Users
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="#" class="btn btn-outline-success w-100">
            <i class="fas fa-chart-bar me-2"></i>View Reports
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="#" class="btn btn-outline-info w-100">
            <i class="fas fa-cog me-2"></i>System Settings
        </a>
    </div>
</div>

<!-- Recent Users -->
<div class="row">
    <div class="col-12">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4><i class="fas fa-clock me-2"></i>Recent Users</h4>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            
            @php
                $recentUsers = \App\Models\User::with('role')->latest()->take(5)->get();
            @endphp
            
            @if($recentUsers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-2" style="width: 30px; height: 30px; font-size: 12px;">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            {{ $user->name }}
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->role)
                                            <span class="badge bg-{{ $user->role->name === 'admin' ? 'danger' : ($user->role->name === 'customer' ? 'primary' : 'warning') }}">
                                                {{ ucfirst(str_replace('-', ' ', $user->role->name)) }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">No Role</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No users found</h5>
                    <p class="text-muted">Start by adding your first user.</p>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Add First User
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
