<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::with('role');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = Role::where('status', 'active')->where('name', '!=', 'admin')->get();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $phoneUniquePerRole = 'unique:users,phone,NULL,id,role_id,' . ($request->role_id ?? '');

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20|' . $phoneUniquePerRole,
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            // Common optional fields
            'address' => 'nullable|string|max:255',
            'is_verified' => 'nullable|boolean',
            // Shop owner
            'shop_name' => 'nullable|string|max:255',
            'shop_logo' => 'nullable|image|max:2048',
            'category' => 'nullable|string|max:255',
            'aadhar_number' => 'nullable|string|max:255',
            'gst' => 'nullable|string|max:255',
            'fssai_license' => 'nullable|string|max:255',
            // Delivery
            'pan_card' => 'nullable|string|max:255',
            'ride_type' => 'nullable|in:cycle,bike,scooty',
            'bike_rc' => 'nullable|image|max:2048',
            'driving_licence' => 'nullable|image|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'address' => $request->address,
            'is_verified' => (bool) $request->is_verified,
            'shop_name' => $request->shop_name,
            'category' => $request->category,
            'aadhar_number' => $request->aadhar_number,
            'gst' => $request->gst,
            'fssai_license' => $request->fssai_license,
            'pan_card' => $request->pan_card,
            'ride_type' => $request->ride_type,
        ];

        if ($request->hasFile('shop_logo')) {
            $data['shop_logo'] = $request->file('shop_logo')->store('uploads/shop_logos', 'public');
        }
        if ($request->hasFile('bike_rc')) {
            $data['bike_rc'] = $request->file('bike_rc')->store('uploads/rc', 'public');
        }
        if ($request->hasFile('driving_licence')) {
            $data['driving_licence'] = $request->file('driving_licence')->store('uploads/dl', 'public');
        }

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully!');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->load('role');
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the user.
     */
    public function edit(User $user)
    {
        $roles = Role::where('status', 'active')->where('name', '!=', 'admin')->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $phoneUniquePerRole = 'unique:users,phone,' . $user->id . ',id,role_id,' . ($request->role_id ?? '');

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20|' . $phoneUniquePerRole,
            'password' => 'nullable|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            // Common optional
            'address' => 'nullable|string|max:255',
            'is_verified' => 'nullable|boolean',
            // Shop owner
            'shop_name' => 'nullable|string|max:255',
            'shop_logo' => 'nullable|image|max:2048',
            'category' => 'nullable|string|max:255',
            'aadhar_number' => 'nullable|string|max:255',
            'gst' => 'nullable|string|max:255',
            'fssai_license' => 'nullable|string|max:255',
            // Delivery
            'pan_card' => 'nullable|string|max:255',
            'ride_type' => 'nullable|in:cycle,bike,scooty',
            'bike_rc' => 'nullable|image|max:2048',
            'driving_licence' => 'nullable|image|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role_id' => $request->role_id,
            'address' => $request->address,
            'is_verified' => (bool) $request->is_verified,
            'shop_name' => $request->shop_name,
            'category' => $request->category,
            'aadhar_number' => $request->aadhar_number,
            'gst' => $request->gst,
            'fssai_license' => $request->fssai_license,
            'pan_card' => $request->pan_card,
            'ride_type' => $request->ride_type,
        ];

        if ($request->password) {
            $updateData['password'] = Hash::make($request->password);
        }
        if ($request->hasFile('shop_logo')) {
            $updateData['shop_logo'] = $request->file('shop_logo')->store('uploads/shop_logos', 'public');
        }
        if ($request->hasFile('bike_rc')) {
            $updateData['bike_rc'] = $request->file('bike_rc')->store('uploads/rc', 'public');
        }
        if ($request->hasFile('driving_licence')) {
            $updateData['driving_licence'] = $request->file('driving_licence')->store('uploads/dl', 'public');
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }
}
