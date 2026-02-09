<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Requests\User\UpdatePasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::guard('user')->user();

        return view('user.dashboard.profile', compact('user'));
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = Auth::guard('user')->user();

        $validated = $request->validated();

        // Combine first and last name into full_name
        $fullName = trim($validated['first_name'] . ' ' . $validated['last_name']);

        $user->update([
            'full_name' => $fullName,
            'email' => $validated['email'] ?? $user->email,
            'phone' => $validated['phone'] ?? $user->phone,
            'date_of_birth' => $validated['date_of_birth'] ?? $user->date_of_birth,
            'gender' => $validated['gender'] ?? $user->gender,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'user' => [
                    'full_name' => $user->full_name,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                ]
            ]);
        }

        return back()->with('success', 'Profile updated successfully');
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $user = Auth::guard('user')->user();

        $validated = $request->validated();

        // Check current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect',
                    'errors' => ['current_password' => ['Current password is incorrect']]
                ], 422);
            }

            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->update([
            'password' => $validated['new_password']
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);
        }

        return back()->with('success', 'Password changed successfully');
    }
}
