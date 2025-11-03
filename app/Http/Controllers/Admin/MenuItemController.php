<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Shop;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuItem::with('shop', 'category');
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }
        
        $menuItems = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.menu-item.index', compact('menuItems'));
    }

    public function create()
    {
        $shops = Shop::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();
        return view('admin.menu-item.create', compact('shops', 'categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shop_id' => 'required|exists:shops,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:veg,non-veg',
            'is_available' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['sort_order'] = !empty($request->sort_order) ? (int)$request->sort_order : 0;

        MenuItem::create($data);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item created successfully!');
    }

    public function show(MenuItem $menuItem)
    {
        $menuItem->load('shop', 'category');
        return view('admin.menu-item.show', compact('menuItem'));
    }

    public function edit(MenuItem $menuItem)
    {
        $shops = Shop::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();
        return view('admin.menu-item.edit', compact('menuItem', 'shops', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $validator = Validator::make($request->all(), [
            'shop_id' => 'required|exists:shops,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:veg,non-veg',
            'is_available' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['sort_order'] = !empty($request->sort_order) ? (int)$request->sort_order : ($menuItem->sort_order ?? 0);

        $menuItem->update($data);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item updated successfully!');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->cartItems()->count() > 0 || $menuItem->orderItems()->count() > 0) {
            return redirect()->route('admin.menu-items.index')
                ->with('error', 'Cannot delete menu item. It has associated cart or order items.');
        }

        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item deleted successfully!');
    }
}
