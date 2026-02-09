<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Send OTP to phone number
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'string', 'min:9', 'max:20'],
            'mode' => ['required', 'in:login,register'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $phone = $this->normalizePhone($request->phone);
        $mode = $request->mode;

        // Check if user exists
        $userExists = User::where('phone', $phone)->exists();

        if ($mode === 'login' && !$userExists) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this phone number. Please create an account first.',
                'user_exists' => false,
            ], 404);
        }

        if ($mode === 'register' && $userExists) {
            return response()->json([
                'success' => false,
                'message' => 'An account already exists with this phone number. Please login instead.',
                'user_exists' => true,
            ], 409);
        }

        // Generate OTP
        $otp = Otp::generate($phone, $mode);

        // TODO: Send SMS with OTP
        // SmsService::send($phone, "Your AIYMAN verification code is: {$otp->otp}");

        return response()->json([
            'success' => true,
            'message' => 'Verification code sent successfully.',
            'user_exists' => $userExists,
            // Remove this in production - only for development
            'debug_otp' => config('app.debug') ? $otp->otp : null,
        ]);
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'string', 'min:9', 'max:20'],
            'mode' => ['required', 'in:login,register'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $phone = $this->normalizePhone($request->phone);

        // Check rate limiting - max 3 OTPs per 10 minutes
        $recentOtps = Otp::where('phone', $phone)
            ->where('created_at', '>', now()->subMinutes(10))
            ->count();

        if ($recentOtps >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Too many requests. Please try again later.',
            ], 429);
        }

        // Generate new OTP
        $otp = Otp::generate($phone, $request->mode);

        // TODO: Send SMS with OTP

        return response()->json([
            'success' => true,
            'message' => 'Verification code resent successfully.',
            'debug_otp' => config('app.debug') ? $otp->otp : null,
        ]);
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'string', 'min:9', 'max:20'],
            'otp' => ['required', 'string', 'size:5'],
            'mode' => ['required', 'in:login,register'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $phone = $this->normalizePhone($request->phone);
        $otpRecord = Otp::verify($phone, $request->otp);

        if (!$otpRecord) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired verification code.',
            ], 422);
        }

        // Mark OTP as used
        $otpRecord->markAsUsed();

        // Check if this is a login attempt for existing user
        $user = User::where('phone', $phone)->first();

        if ($request->mode === 'login' && $user) {
            // Check if user is active
            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account has been deactivated. Please contact support.',
                ], 403);
            }

            // Login the user
            Auth::guard('user')->login($user, $request->boolean('remember', false));

            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => route('user.home'),
                'requires_profile' => false,
            ]);
        }

        // For registration, store verified phone in session
        session(['verified_phone' => $phone, 'phone_verified_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Phone verified successfully.',
            'requires_profile' => true,
        ]);
    }

    /**
     * Complete registration
     */
    public function register(Request $request): JsonResponse
    {
        // Check if phone was verified
        $verifiedPhone = session('verified_phone');
        $verifiedAt = session('phone_verified_at');

        if (!$verifiedPhone || !$verifiedAt || now()->diffInMinutes($verifiedAt) > 30) {
            return response()->json([
                'success' => false,
                'message' => 'Phone verification expired. Please start again.',
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'password_confirmation' => ['required', 'same:password'],
        ], [
            'full_name.required' => 'Please enter your full name.',
            'full_name.min' => 'Name must be at least 2 characters.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Please create a password.',
            'password.min' => 'Password must be at least 6 characters.',
            'password_confirmation.same' => 'Passwords do not match.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        // Check if user already exists (race condition prevention)
        if (User::where('phone', $verifiedPhone)->exists()) {
            session()->forget(['verified_phone', 'phone_verified_at']);
            return response()->json([
                'success' => false,
                'message' => 'An account with this phone number already exists.',
            ], 409);
        }

        // Create user
        $user = User::create([
            'full_name' => $request->full_name,
            'phone' => $verifiedPhone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        // Clear session
        session()->forget(['verified_phone', 'phone_verified_at']);

        // Login the user
        Auth::guard('user')->login($user, $request->boolean('remember', false));

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully!',
            'redirect' => route('user.home'),
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::guard('user')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // return response()->json([
        //     'success' => true,
        //     'message' => 'Logged out successfully.',
        //     'redirect' => route('user.home'),
        // ]);

        return redirect()->route('user.home')->with('success', 'Logged out successfully.');
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request): JsonResponse
    {
        $user = Auth::guard('user')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'authenticated' => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'first_name' => $user->first_name,
                'phone' => $user->phone,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Normalize phone number
     */
    private function normalizePhone(string $phone): string
    {
        // Remove all non-numeric characters except +
        $phone = preg_replace('/[^0-9+]/', '', $phone);

        // Ensure it starts with +998 for Uzbekistan
        if (!str_starts_with($phone, '+')) {
            if (str_starts_with($phone, '998')) {
                $phone = '+' . $phone;
            } else {
                $phone = '+998' . $phone;
            }
        }

        return $phone;
    }
}
