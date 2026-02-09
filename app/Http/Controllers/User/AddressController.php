<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DeliveryAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $user = Auth::guard('user')->user();
        $addresses = $user->deliveryAddresses()->orderByDesc('is_default')->orderByDesc('created_at')->get();

        return view('user.dashboard.addresses', compact('addresses'));
    }

    public function store(Request $request)
    {
        $user = Auth::guard('user')->user();

        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'nullable|string|max:255',
            'recipient_phone' => 'nullable|string|max:20',
            'address_line_1' => 'required|string|max:500',
            'address_line_2' => 'nullable|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'delivery_instructions' => 'nullable|string|max:500',
            'is_default' => 'boolean',
        ]);

        $validated['user_id'] = $user->id;
        $validated['is_default'] = $request->boolean('is_default');

        $address = DeliveryAddress::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Address added successfully',
                'address' => $address,
            ]);
        }

        return back()->with('success', 'Address added successfully');
    }

    public function update(Request $request, DeliveryAddress $address)
    {
        $user = Auth::guard('user')->user();

        if ($address->user_id !== $user->id) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'nullable|string|max:255',
            'recipient_phone' => 'nullable|string|max:20',
            'address_line_1' => 'required|string|max:500',
            'address_line_2' => 'nullable|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'delivery_instructions' => 'nullable|string|max:500',
            'is_default' => 'boolean',
        ]);

        $validated['is_default'] = $request->boolean('is_default');

        $address->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Address updated successfully',
                'address' => $address->fresh(),
            ]);
        }

        return back()->with('success', 'Address updated successfully');
    }

    public function destroy(DeliveryAddress $address)
    {
        $user = Auth::guard('user')->user();

        if ($address->user_id !== $user->id) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        // If deleted address was default, set another as default
        if ($wasDefault) {
            $newDefault = $user->deliveryAddresses()->first();
            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Address deleted successfully',
            ]);
        }

        return back()->with('success', 'Address deleted successfully');
    }

    public function setDefault(DeliveryAddress $address)
    {
        $user = Auth::guard('user')->user();

        if ($address->user_id !== $user->id) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $address->update(['is_default' => true]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Default address updated',
            ]);
        }

        return back()->with('success', 'Default address updated');
    }
}
