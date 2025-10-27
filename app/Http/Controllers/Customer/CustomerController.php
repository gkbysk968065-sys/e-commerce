<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display customer dashboard
     */
    public function dashboard()
    {
        return view('customer.customer-dashboard');
    }

    /**
     * Display customer profile
     */
    public function profile()
    {
        return view('customer.profile');
    }

    /**
     * Display customer orders
     */
    public function orders()
    {
        return view('customer.orders');
    }

    /**
     * Display customer settings
     */
    public function settings()
    {
        return view('customer.settings');
    }
}
