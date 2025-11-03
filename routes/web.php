<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\ShopOwner\ShopOwnerController;
use App\Http\Controllers\Delivery\DeliveryController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Authentication Routes
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// Debug route to test CSRF
Route::get('/admin/debug', function() {
    return response()->json([
        'csrf_token' => csrf_token(),
        'session_id' => session()->getId(),
        'session_data' => session()->all()
    ]);
})->name('admin.debug');

// Dashboard Routes
Route::get('/customer-dashboard', [CustomerController::class, 'dashboard'])->middleware('auth')->name('customer.dashboard');

Route::get('/shop-dashboard', [ShopOwnerController::class, 'dashboard'])->middleware('auth')->name('shop.dashboard');
Route::get('/shop-menu', [ShopOwnerController::class, 'menu'])->middleware('auth')->name('shop.menu');
Route::get('/shop-analytics', [ShopOwnerController::class, 'analytics'])->middleware('auth')->name('shop.analytics');
Route::get('/shop-withdraw', [ShopOwnerController::class, 'withdraw'])->middleware('auth')->name('shop.withdraw');
Route::get('/shop-profile', [ShopOwnerController::class, 'profile'])->middleware('auth')->name('shop.profile');

Route::get('/delivery-dashboard', [DeliveryController::class, 'dashboard'])->middleware('auth')->name('delivery.dashboard');
Route::get('/delivery-withdraw', [DeliveryController::class, 'withdraw'])->middleware('auth')->name('delivery.withdraw');
Route::get('/delivery-profile', [DeliveryController::class, 'profile'])->middleware('auth')->name('delivery.profile');

// Protected Routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $user = Auth::user();
        if ($user->role) {
            switch ($user->role->name) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'customer':
                    return redirect()->route('customer.dashboard');
                case 'show-owner':
                    return redirect()->route('shop.dashboard');
                case 'delivery':
                    return redirect()->route('delivery.dashboard');
                default:
                    return redirect()->route('admin.dashboard');
            }
        }
        return redirect()->route('admin.dashboard');
    });
    
    // Customer Routes
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
        Route::get('/orders', function () {
            return view('customer.order');
        })->name('orders');
    Route::get('/track-order', function () {
        return view('customer.track-order');
    })->name('track-order');
    
    Route::get('/cart', function () {
        return view('customer.cart');
    })->name('cart');
    
    Route::get('/checkout', function () {
        return view('customer.checkout');
    })->name('checkout');
        Route::get('/settings', [CustomerController::class, 'settings'])->name('settings');
        Route::get('/restaurant/detail', function () {
            return view('customer.restaurant-detail');
        })->name('restaurant.detail');
    });
    
    // Admin User Management Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        
        Route::resource('users', UserController::class);
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
        Route::resource('shops', \App\Http\Controllers\Admin\ShopController::class);
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('menu-items', \App\Http\Controllers\Admin\MenuItemController::class);
        Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
        Route::resource('reviews', \App\Http\Controllers\Admin\ReviewController::class);
        Route::resource('addresses', \App\Http\Controllers\Admin\AddressController::class);
        Route::resource('bank-accounts', \App\Http\Controllers\Admin\BankAccountController::class);
        Route::resource('withdrawals', \App\Http\Controllers\Admin\WithdrawalController::class);
        Route::resource('wallets', \App\Http\Controllers\Admin\WalletController::class)->except(['create', 'store', 'destroy']);
    });
});
