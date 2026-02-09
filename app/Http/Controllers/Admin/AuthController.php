<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $admin = Auth::guard('admin')->user();
            
            if (!$admin->is_active) {
                Auth::guard('admin')->logout();
                flash()->error('Your account has been deactivated.');
                return back();
            }

            $admin->update(['last_login_at' => now()]);
            
            flash()->success('Welcome back, ' . $admin->name . '!');
            return redirect()->route('admin.dashboard');
        }

        flash()->error('Invalid credentials. Please try again.');
        return back()->withInput($request->only('email', 'remember'));
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        flash()->success('You have been logged out successfully.');
        return redirect()->route('admin.login');
    }
}