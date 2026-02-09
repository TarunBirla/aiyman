<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\VendorDeliveryTimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::query();

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('business_name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('city', 'like', '%' . $request->search . '%');
            });
        }

        $vendors = $query->latest()->paginate(10)->withQueryString();

        // Counts for tabs
        $counts = [
            'all' => Vendor::count(),
            'pending' => Vendor::pending()->count(),
            'approved' => Vendor::approved()->count(),
            'rejected' => Vendor::rejected()->count(),
        ];

        return view('admin.vendors.index', compact('vendors', 'counts'));
    }

    public function create()
    {
        return view('admin.vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);

        $validated['slug'] = Str::slug($validated['business_name']);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('vendors/logos', 'public');
        }

        if ($validated['status'] === 'approved') {
            $validated['approved_at'] = now();
        }

        Vendor::create($validated);

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    public function show(Vendor $vendor)
    {
        // Load delivery time slots grouped by day
        $deliverySlots = $vendor->deliveryTimeSlots()
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $slotsByDay = [];
        foreach (VendorDeliveryTimeSlot::DAYS as $dayNum => $dayName) {
            $slotsByDay[$dayNum] = [
                'day' => $dayName,
                'day_short' => VendorDeliveryTimeSlot::DAYS_SHORT[$dayNum],
                'slots' => $deliverySlots->where('day_of_week', $dayNum)->values(),
            ];
        }

        // Stats for delivery slots
        $deliverySlotStats = [
            'total' => $deliverySlots->count(),
            'active' => $deliverySlots->where('is_active', true)->count(),
            'days_covered' => $deliverySlots->where('is_active', true)->pluck('day_of_week')->unique()->count(),
        ];

        return view('admin.vendors.show', compact('vendor', 'slotsByDay', 'deliverySlotStats'));
    }

    public function edit(Vendor $vendor)
    {
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email,' . $vendor->id,
            'phone' => 'required|string|max:20',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:pending,approved,rejected,suspended',
            'rejection_reason' => 'nullable|required_if:status,rejected|string',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($vendor->logo) {
                Storage::disk('public')->delete($vendor->logo);
            }
            $validated['logo'] = $request->file('logo')->store('vendors/logos', 'public');
        }

        // Set approved_at if status changed to approved
        if ($validated['status'] === 'approved' && $vendor->status !== 'approved') {
            $validated['approved_at'] = now();
        }

        $vendor->update($validated);

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        if ($vendor->logo) {
            Storage::disk('public')->delete($vendor->logo);
        }

        $vendor->delete();

        return redirect()->route('admin.vendors.index')
            ->with('success', 'Vendor deleted successfully.');
    }

    // Quick status update
    public function updateStatus(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended',
            'rejection_reason' => 'nullable|required_if:status,rejected|string',
        ]);

        if ($validated['status'] === 'approved') {
            $validated['approved_at'] = now();
            $validated['rejection_reason'] = null;
        }

        $vendor->update($validated);

        return redirect()->back()->with('success', 'Vendor status updated successfully.');
    }
}
