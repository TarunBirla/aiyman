<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VendorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('vendor')->check()) {
            return redirect()->route('vendor.login');
        }

        $vendor = Auth::guard('vendor')->user();

        // Check if vendor is suspended or rejected
        if ($vendor->status === 'suspended') {
            Auth::guard('vendor')->logout();
            return redirect()->route('vendor.login')
                ->with('error', 'Your account has been suspended. Please contact support.');
        }

        if ($vendor->status === 'rejected') {
            Auth::guard('vendor')->logout();
            return redirect()->route('vendor.login')
                ->with('error', 'Your application has been rejected. Reason: ' . $vendor->rejection_reason);
        }

        return $next($request);
    }
}
