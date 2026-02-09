<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DeliveryAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->withCount('deliveryAddresses');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'nullable|string|min:6',
            'is_active' => 'boolean',
            'address_label' => 'nullable|string|max:50',
            'address_line_1' => 'nullable|required_with:address_label|string',
            'city' => 'nullable|required_with:address_label|string|max:100',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|string|in:Man,Woman',
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password'] ?? 'password123'),
            'is_active' => $request->boolean('is_active', true),
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
        ]);

        if ($request->filled('address_line_1')) {
            $user->deliveryAddresses()->create([
                'label' => $validated['address_label'] ?? 'Home',
                'address_line_1' => $validated['address_line_1'],
                'city' => $validated['city'],
                'country' => $request->input('country', 'Ethiopia'),
                'is_default' => true,
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Customer created successfully!');
    }

    public function show(User $user)
    {
        $user->load('deliveryAddresses');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $user->load('deliveryAddresses');
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
            'email' => ['nullable', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'is_active' => 'boolean',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|string|in:Man,Woman',
        ]);

        $user->update([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'is_active' => $request->boolean('is_active', true),
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Customer updated successfully!');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Customer deleted successfully!');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Customer {$status} successfully!");
    }

    /**
     * Address Management
     */
    public function storeAddress(Request $request, User $user)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'nullable|string|max:255',
            'recipient_phone' => 'nullable|string|max:20',
            'address_line_1' => 'required|string',
            'address_line_2' => 'nullable|string',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'delivery_instructions' => 'nullable|string',
            'is_default' => 'boolean',
        ]);

        $user->deliveryAddresses()->create($validated);

        return redirect()->back()
            ->with('success', 'Delivery address added successfully!');
    }

    public function updateAddress(Request $request, User $user, DeliveryAddress $address)
    {
        if ($address->user_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'nullable|string|max:255',
            'recipient_phone' => 'nullable|string|max:20',
            'address_line_1' => 'required|string',
            'address_line_2' => 'nullable|string',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'delivery_instructions' => 'nullable|string',
            'is_default' => 'boolean',
        ]);

        $address->update($validated);

        return redirect()->back()
            ->with('success', 'Delivery address updated successfully!');
    }

    public function destroyAddress(User $user, DeliveryAddress $address)
    {
        if ($address->user_id !== $user->id) {
            abort(403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault && $user->deliveryAddresses()->exists()) {
            $user->deliveryAddresses()->first()->update(['is_default' => true]);
        }

        return redirect()->back()
            ->with('success', 'Delivery address deleted successfully!');
    }

    public function setDefaultAddress(User $user, DeliveryAddress $address)
    {
        if ($address->user_id !== $user->id) {
            abort(403);
        }

        $address->update(['is_default' => true]);

        return redirect()->back()
            ->with('success', 'Default address updated!');
    }
}
