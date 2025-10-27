<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Registration successful!');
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
