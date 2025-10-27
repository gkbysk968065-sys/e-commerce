<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;

class DeliveryController extends Controller 
{
    public function dashboard()
    {
        return view('Delivery.delivery');
    }
    
    
    public function withdraw()
    {
        return view('Delivery.withdraw');
    }
    
    public function profile()
    {
        return view('Delivery.profile');
    }
}

