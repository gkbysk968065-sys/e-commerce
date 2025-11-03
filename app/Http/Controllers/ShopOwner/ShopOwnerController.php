<?php

namespace App\Http\Controllers\ShopOwner;

use App\Http\Controllers\Controller;

class ShopOwnerController extends Controller
{
    public function dashboard()
    {
        return view('shopOwner.dashboard');
    }
    
    public function menu()
    {
        return view('shopOwner.menu');
    }
    
    public function analytics()
    {
        return view('shopOwner.analytics');
    }
    
    public function withdraw()
    {
        return view('shopOwner.withdraw');
    }
    
    public function profile()
    {
        return view('shopOwner.profile');
    }



    
}