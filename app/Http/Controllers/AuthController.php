<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    // Show Admin Login Form
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    // Handle Admin Login
    public function adminLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Check if user is admin
            if ($user->role && $user->role->name === 'admin') {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Admin login successful!');
            } else {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Access denied. Admin privileges required.'])
                    ->withInput($request->except('password'));
            }
        }

        return redirect()->back()
            ->withErrors(['email' => 'Invalid admin credentials'])
            ->withInput($request->except('password'));
    }

    // Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Show Register Form
    public function showRegister()
    {
        $roles = Role::where('status', 'active')
                    ->where('name', '!=', 'admin')
                    ->get();
        return view('auth.register', compact('roles'));
    }

    // Handle Login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $request->session()->regenerate();
            
            // Redirect based on user role
            if ($user->role) {
                switch ($user->role->name) {
                    case 'customer':
                        return redirect()->intended('/customer-dashboard')
                            ->with('success', 'Welcome back, ' . $user->name . '!');
                    case 'show-owner':
                        return redirect()->intended('/shop-dashboard')
                            ->with('success', 'Welcome to your shop dashboard!');
                    case 'delivery':
                        return redirect()->intended('/delivery-dashboard')
                            ->with('success', 'Welcome to delivery portal!');
                    default:
                        return redirect()->intended('/')
                            ->with('success', 'Login successful!');
                }
            }
            
            return redirect()->intended('/')
                ->with('success', 'Login successful!');
        }

        return redirect()->back()
            ->withErrors(['email' => 'Invalid credentials'])
            ->withInput($request->except('password'));
    }

    // Handle Register
    public function register(Request $request)
    {
        $role = Role::find($request->role_id);
        $roleName = $role?->name;

        // Phone unique per role
        $phoneUniquePerRole = 'unique:users,phone,NULL,id,role_id,' . ($request->role_id ?? '');

        $baseRules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|' . $phoneUniquePerRole,
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
        ];

        // Role-specific validation
        if ($roleName === 'show-owner') {
            $baseRules = array_merge($baseRules, [
                'shop_name' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'category' => 'required|string|max:255',
                'aadhar_number' => 'required|string|max:255',
                'gst' => 'nullable|string|max:255',
                'fssai_license' => 'nullable|string|max:255',
                'shop_logo' => 'nullable|image|max:2048',
            ]);
        } elseif ($roleName === 'delivery') {
            $baseRules = array_merge($baseRules, [
                'address' => 'required|string|max:255',
                'aadhar_number' => 'required|string|max:255',
                'pan_card' => 'nullable|string|max:255',
                'ride_type' => 'required|in:cycle,bike,scooty',
                'bike_rc' => 'nullable|image|max:2048',
                'driving_licence' => 'nullable|image|max:2048',
            ]);
        }

        $validator = Validator::make($request->all(), $baseRules);

        // Conditional: If delivery with bike/scooty, require files
        $validator->sometimes('bike_rc', 'required', function() use ($roleName, $request) {
            return $roleName === 'delivery' && in_array($request->ride_type, ['bike','scooty']);
        });
        $validator->sometimes('driving_licence', 'required', function() use ($roleName, $request) {
            return $roleName === 'delivery' && in_array($request->ride_type, ['bike','scooty']);
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        // Prepare data
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ];

        if ($roleName === 'show-owner') {
            $data = array_merge($data, [
                'shop_name' => $request->shop_name,
                'address' => $request->address,
                'category' => $request->category,
                'aadhar_number' => $request->aadhar_number,
                'gst' => $request->gst,
                'fssai_license' => $request->fssai_license,
            ]);
            if ($request->hasFile('shop_logo')) {
                $data['shop_logo'] = $request->file('shop_logo')->store('uploads/shop_logos', 'public');
            }
        } elseif ($roleName === 'delivery') {
            $data = array_merge($data, [
                'address' => $request->address,
                'aadhar_number' => $request->aadhar_number,
                'pan_card' => $request->pan_card,
                'ride_type' => $request->ride_type,
            ]);
            if ($request->hasFile('bike_rc')) {
                $data['bike_rc'] = $request->file('bike_rc')->store('uploads/rc', 'public');
            }
            if ($request->hasFile('driving_licence')) {
                $data['driving_licence'] = $request->file('driving_licence')->store('uploads/dl', 'public');
            }
        }

        $user = User::create($data);

        Auth::login($user);

        // Redirect to appropriate dashboard
        if ($roleName === 'show-owner') {
            return redirect()->route('shop.dashboard')->with('success', 'Registration successful!');
        }
        if ($roleName === 'delivery') {
            return redirect()->route('delivery.dashboard')->with('success', 'Registration successful!');
        }
        return redirect()->route('customer.dashboard')->with('success', 'Registration successful!');
    }

    // Handle Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Logged out successfully!');
    }
}
