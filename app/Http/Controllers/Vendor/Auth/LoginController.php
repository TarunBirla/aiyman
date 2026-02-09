<?php

namespace App\Http\Controllers\Vendor\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('vendor.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('vendor')->attempt($credentials, $remember)) {
            $vendor = Auth::guard('vendor')->user();

            // Check status
            if ($vendor->status === 'suspended') {
                Auth::guard('vendor')->logout();
                return back()->with('error', 'Your account has been suspended. Please contact support.');
            }

            if ($vendor->status === 'rejected') {
                Auth::guard('vendor')->logout();
                return back()->with('error', 'Your application has been rejected. Reason: ' . $vendor->rejection_reason);
            }

            // Update last login
            $vendor->update(['last_login_at' => now()]);

            $request->session()->regenerate();

            return redirect()->intended(route('vendor.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('vendor')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('vendor.login');
    }
}