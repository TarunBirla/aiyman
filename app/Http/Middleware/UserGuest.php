<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('user')->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Already authenticated.',
                    'redirect' => route('user.home'),
                ], 200);
            }

            return redirect()->route('user.home');
        }

        return $next($request);
    }
}
