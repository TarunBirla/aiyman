<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorDeliveryTimeSlot;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VendorDeliveryTimeSlotController extends Controller
{
    protected function vendor()
    {
        return auth('vendor')->user();
    }

    public function index()
    {
        $vendor = $this->vendor();

        $slots = VendorDeliveryTimeSlot::forVendor($vendor->id)
            ->ordered()
            ->get();

        // Group slots by day
        $slotsByDay = [];
        foreach (VendorDeliveryTimeSlot::DAYS as $dayNum => $dayName) {
            $slotsByDay[$dayNum] = [
                'day' => $dayName,
                'day_short' => VendorDeliveryTimeSlot::DAYS_SHORT[$dayNum],
                'slots' => $slots->where('day_of_week', $dayNum)->values(),
            ];
        }

        // Stats
        $stats = [
            'total' => $slots->count(),
            'active' => $slots->where('is_active', true)->count(),
            'inactive' => $slots->where('is_active', false)->count(),
            'days_covered' => $slots->where('is_active', true)->pluck('day_of_week')->unique()->count(),
        ];

        return view('vendor.delivery-slots.index', compact('slotsByDay', 'stats'));
    }

    public function create()
    {
        $days = VendorDeliveryTimeSlot::DAYS;
        return view('vendor.delivery-slots.create', compact('days'));
    }

    public function store(Request $request)
    {
        $vendor = $this->vendor();

        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_orders' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        // Check for overlapping slots
        $slot = new VendorDeliveryTimeSlot([
            'vendor_id' => $vendor->id,
            ...$validated,
        ]);

        if ($slot->overlapsWithExisting()) {
            return back()
                ->withErrors(['time' => 'This time slot overlaps with an existing slot.'])
                ->withInput();
        }

        $slot->save();

        return redirect()
            ->route('vendor.delivery-slots.index')
            ->with('success', 'Delivery time slot created successfully.');
    }

    public function edit(VendorDeliveryTimeSlot $deliverySlot)
    {
        // Ensure vendor owns this slot
        if ($deliverySlot->vendor_id !== $this->vendor()->id) {
            abort(403);
        }

        $days = VendorDeliveryTimeSlot::DAYS;
        return view('vendor.delivery-slots.edit', compact('deliverySlot', 'days'));
    }

    public function update(Request $request, VendorDeliveryTimeSlot $deliverySlot)
    {
        $vendor = $this->vendor();

        if ($deliverySlot->vendor_id !== $vendor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_orders' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $deliverySlot->fill($validated);

        if ($deliverySlot->overlapsWithExisting()) {
            return back()
                ->withErrors(['time' => 'This time slot overlaps with an existing slot.'])
                ->withInput();
        }

        $deliverySlot->save();

        return redirect()
            ->route('vendor.delivery-slots.index')
            ->with('success', 'Delivery time slot updated successfully.');
    }

    public function destroy(VendorDeliveryTimeSlot $deliverySlot)
    {
        if ($deliverySlot->vendor_id !== $this->vendor()->id) {
            abort(403);
        }

        $deliverySlot->delete();

        return back()->with('success', 'Delivery time slot deleted successfully.');
    }

    public function toggleStatus(VendorDeliveryTimeSlot $deliverySlot)
    {
        if ($deliverySlot->vendor_id !== $this->vendor()->id) {
            abort(403);
        }

        $deliverySlot->update(['is_active' => !$deliverySlot->is_active]);

        $status = $deliverySlot->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Time slot {$status} successfully.");
    }

    // Bulk operations
    public function bulkStore(Request $request)
    {
        $vendor = $this->vendor();

        $validated = $request->validate([
            'slots' => 'required|array|min:1',
            'slots.*.day_of_week' => 'required|integer|between:0,6',
            'slots.*.start_time' => 'required|date_format:H:i',
            'slots.*.end_time' => 'required|date_format:H:i',
            'slots.*.max_orders' => 'nullable|integer|min:1',
        ]);

        $created = 0;
        $errors = [];

        foreach ($validated['slots'] as $index => $slotData) {
            // Validate end_time > start_time
            if ($slotData['end_time'] <= $slotData['start_time']) {
                $errors[] = "Slot " . ($index + 1) . ": End time must be after start time.";
                continue;
            }

            $slot = new VendorDeliveryTimeSlot([
                'vendor_id' => $vendor->id,
                'day_of_week' => $slotData['day_of_week'],
                'start_time' => $slotData['start_time'],
                'end_time' => $slotData['end_time'],
                'max_orders' => $slotData['max_orders'] ?? null,
                'is_active' => true,
            ]);

            if (!$slot->overlapsWithExisting()) {
                $slot->save();
                $created++;
            } else {
                $day = VendorDeliveryTimeSlot::DAYS[$slotData['day_of_week']];
                $errors[] = "{$day} {$slotData['start_time']}-{$slotData['end_time']} overlaps with existing slot.";
            }
        }

        if ($created > 0) {
            $message = "{$created} time slot(s) created successfully.";
            if (count($errors) > 0) {
                $message .= " Some slots were skipped due to conflicts.";
            }
            return back()->with('success', $message)->with('bulk_errors', $errors);
        }

        return back()->withErrors(['slots' => 'No slots were created. ' . implode(' ', $errors)]);
    }

    public function copyFromDay(Request $request)
    {
        $vendor = $this->vendor();

        $validated = $request->validate([
            'from_day' => 'required|integer|between:0,6',
            'to_days' => 'required|array|min:1',
            'to_days.*' => 'integer|between:0,6',
        ]);

        $sourceSlots = VendorDeliveryTimeSlot::forVendor($vendor->id)
            ->forDay($validated['from_day'])
            ->get();

        if ($sourceSlots->isEmpty()) {
            return back()->with('error', 'No slots found for the selected source day.');
        }

        $created = 0;
        foreach ($validated['to_days'] as $targetDay) {
            if ($targetDay == $validated['from_day']) {
                continue;
            }

            foreach ($sourceSlots as $sourceSlot) {
                $newSlot = new VendorDeliveryTimeSlot([
                    'vendor_id' => $vendor->id,
                    'day_of_week' => $targetDay,
                    'start_time' => $sourceSlot->start_time,
                    'end_time' => $sourceSlot->end_time,
                    'max_orders' => $sourceSlot->max_orders,
                    'is_active' => $sourceSlot->is_active,
                ]);

                if (!$newSlot->overlapsWithExisting()) {
                    $newSlot->save();
                    $created++;
                }
            }
        }

        return back()->with('success', "{$created} time slot(s) copied successfully.");
    }
}
