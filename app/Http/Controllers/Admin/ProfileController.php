<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $admin = auth('admin')->user();
        return view('admin.profile.show', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = auth('admin')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins')->ignore($admin->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($admin->avatar) {
                Storage::disk('public')->delete($admin->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars/admins', 'public');
        }

        $admin->update($validated);

        flash()->success('Profile updated successfully!');

        return redirect()->route('admin.profile.show');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password:admin'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $admin = auth('admin')->user();
        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        flash()->success('Password changed successfully!');

        return redirect()->route('admin.profile.show');
    }

    public function removeAvatar()
    {
        $admin = auth('admin')->user();

        if ($admin->avatar) {
            Storage::disk('public')->delete($admin->avatar);
            $admin->update(['avatar' => null]);
            flash()->success('Avatar removed successfully!');
        }

        return redirect()->route('admin.profile.show');
    }
}
