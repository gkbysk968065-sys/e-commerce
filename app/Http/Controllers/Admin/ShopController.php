<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Shop::with('user');
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $shops = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.shop.index', compact('shops'));
    }

    public function create()
    {
        $users = User::whereHas('role', function($q) {
            $q->where('name', 'show-owner');
        })->get();
        return view('admin.shop.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'opening_time' => 'nullable|string|max:20',
            'closing_time' => 'nullable|string|max:20',
            'delivery_time' => 'nullable|string|max:20',
            'min_order_amount' => 'nullable|numeric|min:0',
            'delivery_fee' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,suspended',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Shop::create($request->all());

        return redirect()->route('admin.shops.index')
            ->with('success', 'Shop created successfully!');
    }

    public function show(Shop $shop)
    {
        $shop->load('user', 'menuItems', 'orders', 'reviews');
        return view('admin.shop.show', compact('shop'));
    }

    public function edit(Shop $shop)
    {
        $users = User::whereHas('role', function($q) {
            $q->where('name', 'show-owner');
        })->get();
        return view('admin.shop.edit', compact('shop', 'users'));
    }

    public function update(Request $request, Shop $shop)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'opening_time' => 'nullable|string|max:20',
            'closing_time' => 'nullable|string|max:20',
            'delivery_time' => 'nullable|string|max:20',
            'min_order_amount' => 'nullable|numeric|min:0',
            'delivery_fee' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,suspended',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $shop->update($request->all());

        return redirect()->route('admin.shops.index')
            ->with('success', 'Shop updated successfully!');
    }

    public function destroy(Shop $shop)
    {
        if ($shop->orders()->count() > 0) {
            return redirect()->route('admin.shops.index')
                ->with('error', 'Cannot delete shop. It has associated orders.');
        }

        $shop->delete();

        return redirect()->route('admin.shops.index')
            ->with('success', 'Shop deleted successfully!');
    }
}
