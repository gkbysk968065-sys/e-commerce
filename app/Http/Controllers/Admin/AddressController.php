<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $query = Address::with('user');
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('address_line1', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('pincode', 'like', "%{$search}%");
            });
        }
        
        $addresses = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.address.index', compact('addresses'));
    }

    public function show(Address $address)
    {
        $address->load('user');
        return view('admin.address.show', compact('address'));
    }

    public function edit(Address $address)
    {
        return view('admin.address.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:home,work,other',
            'label' => 'nullable|string|max:255',
            'address_line1' => 'required|string',
            'address_line2' => 'nullable|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'pincode' => 'required|string|max:10',
            'country' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_default' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $address->update($request->all());

        return redirect()->route('admin.addresses.index')
            ->with('success', 'Address updated successfully!');
    }

    public function destroy(Address $address)
    {
        if ($address->orders()->count() > 0) {
            return redirect()->route('admin.addresses.index')
                ->with('error', 'Cannot delete address. It has associated orders.');
        }

        $address->delete();

        return redirect()->route('admin.addresses.index')
            ->with('success', 'Address deleted successfully!');
    }
}
