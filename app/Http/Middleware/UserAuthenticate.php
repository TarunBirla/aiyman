<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('user')->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                    'redirect' => route('user.home'),
                ], 401);
            }

            flash()->error('Please login to continue.');
            return redirect()->route('user.home');
        }

        // Check if user is active
        $user = Auth::guard('user')->user();
        if (!$user->is_active) {
            Auth::guard('user')->logout();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account has been deactivated.',
                ], 403);
            }

            flash()->error('Your account has been deactivated. Please contact support.');
            return redirect()->route('user.home');
        }

        return $next($request);
    }
}
