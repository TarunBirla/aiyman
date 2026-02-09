<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVendorGroup;
use App\Models\Refund;
use App\Models\RefundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorOrderController extends Controller
{
    /**
     * Get current vendor
     */
    protected function vendor()
    {
        return auth('vendor')->user();
    }

    /**
     * Display a listing of orders for vendor
     */
    public function index(Request $request)
    {
        $vendor = $this->vendor();

        $query = OrderVendorGroup::with(['order.user', 'order.deliveryAddress'])
            ->where('vendor_id', $vendor->id)
            ->latest();

        // Search
        if ($search = $request->get('search')) {
            $query->whereHas('order', function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('full_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        // Status filter
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        // Pickup status filter
        if ($pickupStatus = $request->get('pickup_status')) {
            $query->where('pickup_status', $pickupStatus);
        }

        // Order type filter
        if ($type = $request->get('type')) {
            $query->whereHas('order', fn($q) => $q->where('type', $type));
        }

        // Date range
        if ($from = $request->get('from_date')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->get('to_date')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $vendorGroups = $query->paginate(15)->withQueryString();

        return view('vendor.orders.index', compact('vendorGroups'));
    }

    /**
     * Display order details (vendor's portion only)
     */
    public function show(Order $order)
    {
        $vendor = $this->vendor();

        // Get vendor's group for this order
        $vendorGroup = OrderVendorGroup::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        // Load relationships
        $order->load(['user', 'deliveryAddress']);

        // Get only vendor's items
        $vendorItems = OrderItem::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->with('product')
            ->get();

        // Get refunds related to vendor's items
        $refunds = Refund::whereHas('items.orderItem', fn($q) => $q->where('vendor_id', $vendor->id))
            ->where('order_id', $order->id)
            ->with('items.orderItem')
            ->get();

        return view('vendor.orders.show', compact('order', 'vendorGroup', 'vendorItems', 'refunds'));
    }

    /**
     * Update vendor group status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $vendor = $this->vendor();

        $vendorGroup = OrderVendorGroup::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        $validated = $request->validate([
            'status' => 'required|in:processing,ready,shipped,delivered',
        ]);

        $updateData = ['status' => $validated['status']];

        // Set timestamps based on status
        switch ($validated['status']) {
            case 'shipped':
                $updateData['shipped_at'] = now();
                break;
            case 'delivered':
                $updateData['delivered_at'] = now();
                // Also update items
                OrderItem::where('order_id', $order->id)
                    ->where('vendor_id', $vendor->id)
                    ->update(['status' => 'delivered']);
                break;
        }

        $vendorGroup->update($updateData);

        // Check if all vendor groups have same status to update main order
        $this->syncOrderStatus($order);

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Update pickup status
     */
    public function updatePickupStatus(Request $request, Order $order)
    {
        $vendor = $this->vendor();

        $vendorGroup = OrderVendorGroup::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        $validated = $request->validate([
            'pickup_status' => 'required|in:ready_for_pickup,picked_up',
        ]);

        if ($validated['pickup_status'] === 'ready_for_pickup') {
            $vendorGroup->markReadyForPickup();
        } elseif ($validated['pickup_status'] === 'picked_up') {
            $vendorGroup->markPickedUp();
        }

        return back()->with('success', 'Pickup status updated successfully.');
    }

    /**
     * Update tracking number
     */
    public function updateTracking(Request $request, Order $order)
    {
        $vendor = $this->vendor();

        $vendorGroup = OrderVendorGroup::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        $validated = $request->validate([
            'tracking_number' => 'required|string|max:100',
        ]);

        $vendorGroup->update([
            'tracking_number' => $validated['tracking_number'],
        ]);

        return back()->with('success', 'Tracking number updated successfully.');
    }

    /**
     * Update vendor notes
     */
    public function updateNotes(Request $request, Order $order)
    {
        $vendor = $this->vendor();

        $vendorGroup = OrderVendorGroup::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        $validated = $request->validate([
            'vendor_notes' => 'nullable|string|max:1000',
        ]);

        $vendorGroup->update([
            'vendor_notes' => $validated['vendor_notes'],
        ]);

        return back()->with('success', 'Notes updated successfully.');
    }

    /**
     * Cancel vendor's portion of order
     */
    public function cancel(Request $request, Order $order)
    {
        $vendor = $this->vendor();

        $vendorGroup = OrderVendorGroup::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        // Can only cancel if in pending or confirmed status
        if (!in_array($vendorGroup->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This order cannot be cancelled at this stage.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            // Update vendor group status
            $vendorGroup->update([
                'status' => 'cancelled',
                'vendor_notes' => 'Cancelled: ' . $validated['cancellation_reason'],
            ]);

            // Update vendor's items status
            $vendorItems = OrderItem::where('order_id', $order->id)
                ->where('vendor_id', $vendor->id)
                ->get();

            foreach ($vendorItems as $item) {
                $item->update(['status' => 'cancelled']);
                // Restore stock
                if ($item->product) {
                    $item->product->increment('quantity', $item->quantity);
                }
            }

            // Check if all vendor groups are cancelled
            $this->syncOrderStatus($order);

            DB::commit();

            return back()->with('success', 'Your portion of the order has been cancelled.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to cancel order: ' . $e->getMessage());
        }
    }

    /**
     * Sync main order status based on all vendor groups
     */
    protected function syncOrderStatus(Order $order): void
    {
        $order->load('vendorGroups');
        $groups = $order->vendorGroups;

        if ($groups->isEmpty()) {
            return;
        }

        // If all cancelled, cancel the order
        if ($groups->every(fn($g) => $g->status === 'cancelled')) {
            $order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => 'All vendor portions cancelled',
            ]);
            return;
        }

        // If all delivered
        if ($groups->where('status', '!=', 'cancelled')->every(fn($g) => $g->status === 'delivered')) {
            $order->markDelivered();
            return;
        }

        // If all ready (for non-cancelled)
        if ($groups->where('status', '!=', 'cancelled')->every(fn($g) => in_array($g->status, ['ready', 'shipped', 'delivered']))) {
            if ($order->status !== 'ready' && !in_array($order->status, ['out_for_delivery', 'delivered', 'completed'])) {
                $order->markReady();
            }
            return;
        }

        // If any processing
        if ($groups->where('status', 'processing')->count() > 0) {
            if ($order->status === 'confirmed' || $order->status === 'pending') {
                $order->markProcessing();
            }
        }
    }

    // ==================== REFUND MANAGEMENT ====================

    /**
     * List refunds for vendor
     */
    public function refunds(Request $request)
    {
        $vendor = $this->vendor();

        $query = Refund::whereHas('items.orderItem', fn($q) => $q->where('vendor_id', $vendor->id))
            ->with(['order', 'user', 'items.orderItem'])
            ->latest();

        // Search
        if ($search = $request->get('search')) {
            $query->search($search);
        }

        // Status filter
        if ($status = $request->get('status')) {
            $query->ofStatus($status);
        }

        $refunds = $query->paginate(15)->withQueryString();

        // Add vendor amount to each refund
        $refunds->getCollection()->transform(function ($refund) use ($vendor) {
            $refund->vendor_amount = $refund->getVendorAmount($vendor->id);
            return $refund;
        });

        return view('vendor.orders.refunds.index', compact('refunds'));
    }

    /**
     * Create refund form
     */
    public function createRefund(Order $order)
    {
        $vendor = $this->vendor();

        // Verify vendor has items in this order
        $vendorGroup = OrderVendorGroup::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        // Get vendor's refundable items
        $vendorItems = OrderItem::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->with('product')
            ->get();

        // Check if any items can be refunded
        $refundableItems = $vendorItems->filter(fn($item) => $item->refundable_quantity > 0);

        if ($refundableItems->isEmpty()) {
            return redirect()
                ->route('vendor.orders.show', $order)
                ->with('error', 'No refundable items available.');
        }

        $order->load('user');

        return view('vendor.orders.refunds.create', compact('order', 'vendorGroup', 'vendorItems'));
    }

    /**
     * Store refund
     */
    public function storeRefund(Request $request, Order $order)
    {
        $vendor = $this->vendor();

        // Verify vendor has items in this order
        $vendorGroup = OrderVendorGroup::where('order_id', $order->id)
            ->where('vendor_id', $vendor->id)
            ->firstOrFail();

        // Base validation
        $rules = [
            'type' => 'required|in:full,partial',
            'reason' => 'required|in:' . implode(',', array_keys(Refund::REASONS)),
            'reason_details' => 'nullable|string|max:500',
            'vendor_notes' => 'nullable|string|max:500',
        ];

        // Only validate items if type is partial
        if ($request->input('type') === 'partial') {
            $rules['items'] = 'required|array|min:1';
            $rules['items.*.order_item_id'] = 'required|exists:order_items,id';
            $rules['items.*.quantity'] = 'required|integer|min:1';
            $rules['items.*.amount'] = 'required|numeric|min:0';
            $rules['items.*.selected'] = 'sometimes';
        }

        $validated = $request->validate($rules);

        DB::beginTransaction();

        try {
            // Get vendor's items
            $vendorItemIds = OrderItem::where('order_id', $order->id)
                ->where('vendor_id', $vendor->id)
                ->pluck('id')
                ->toArray();

            $totalAmount = 0;

            if ($validated['type'] === 'full') {
                // Full refund of vendor's portion
                $vendorItems = OrderItem::whereIn('id', $vendorItemIds)->get();
                foreach ($vendorItems as $item) {
                    if ($item->refundable_quantity > 0) {
                        $totalAmount += $item->unit_price * $item->refundable_quantity;
                    }
                }
            } else {
                // Partial refund - filter selected items
                $selectedItems = collect($validated['items'] ?? [])->filter(function ($item) {
                    return isset($item['selected']) && $item['selected'] == '1';
                });

                if ($selectedItems->isEmpty()) {
                    throw new \Exception('Please select at least one item to refund.');
                }

                // Verify all selected items belong to this vendor
                foreach ($selectedItems as $item) {
                    if (!in_array($item['order_item_id'], $vendorItemIds)) {
                        throw new \Exception('Invalid item selected.');
                    }
                    $totalAmount += $item['amount'];
                }

                $validated['items'] = $selectedItems->toArray();
            }

            if ($totalAmount <= 0) {
                throw new \Exception('Refund amount must be greater than zero.');
            }

            // Create refund
            $refund = Refund::create([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'vendor_id' => $vendor->id,
                'type' => $validated['type'],
                'amount' => $totalAmount,
                'status' => 'pending',
                'reason' => $validated['reason'],
                'reason_details' => $validated['reason_details'],
                'vendor_notes' => $validated['vendor_notes'],
            ]);

            if ($validated['type'] === 'full') {
                // Create refund items for all vendor's items
                $vendorItems = OrderItem::whereIn('id', $vendorItemIds)->get();
                foreach ($vendorItems as $orderItem) {
                    if ($orderItem->refundable_quantity > 0) {
                        RefundItem::create([
                            'refund_id' => $refund->id,
                            'order_item_id' => $orderItem->id,
                            'quantity' => $orderItem->refundable_quantity,
                            'amount' => $orderItem->unit_price * $orderItem->refundable_quantity,
                        ]);
                    }
                }
            } else {
                foreach ($validated['items'] as $item) {
                    $orderItem = OrderItem::findOrFail($item['order_item_id']);

                    if ($item['quantity'] > $orderItem->refundable_quantity) {
                        throw new \Exception("Cannot refund more than available quantity for {$orderItem->product_name}");
                    }

                    RefundItem::create([
                        'refund_id' => $refund->id,
                        'order_item_id' => $item['order_item_id'],
                        'quantity' => $item['quantity'],
                        'amount' => $item['amount'],
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('vendor.orders.refunds.show', $refund)
                ->with('success', 'Refund request created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Show refund details
     */
    public function showRefund(Refund $refund)
    {
        $vendor = $this->vendor();

        // Verify vendor has items in this refund
        if (!$refund->belongsToVendor($vendor->id)) {
            abort(403, 'Unauthorized access.');
        }

        $refund->load(['order.user', 'items.orderItem.product', 'user']);

        // Get only vendor's items in this refund
        $vendorItems = $refund->getVendorItems($vendor->id);
        $vendorAmount = $refund->getVendorAmount($vendor->id);

        return view('vendor.orders.refunds.show', compact('refund', 'vendorItems', 'vendorAmount'));
    }

    /**
     * Approve refund
     */
    public function approveRefund(Refund $refund)
    {
        $vendor = $this->vendor();

        // Verify this is vendor's refund
        if ($refund->vendor_id !== $vendor->id && !$refund->belongsToVendor($vendor->id)) {
            abort(403, 'Unauthorized access.');
        }

        if (!$refund->isPending()) {
            return back()->with('error', 'This refund cannot be approved.');
        }

        $refund->approveByVendor($vendor->id);

        return back()->with('success', 'Refund approved successfully.');
    }

    /**
     * Reject refund
     */
    public function rejectRefund(Request $request, Refund $refund)
    {
        $vendor = $this->vendor();

        // Verify this is vendor's refund
        if ($refund->vendor_id !== $vendor->id && !$refund->belongsToVendor($vendor->id)) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:255',
        ]);

        if (!$refund->isPending()) {
            return back()->with('error', 'This refund cannot be rejected.');
        }

        $refund->rejectByVendor($vendor->id, $validated['rejection_reason']);

        return back()->with('success', 'Refund rejected.');
    }

    /**
     * Complete refund (mark as processed)
     */
    public function completeRefund(Request $request, Refund $refund)
    {
        $vendor = $this->vendor();

        // Verify this is vendor's refund
        if ($refund->vendor_id !== $vendor->id && !$refund->belongsToVendor($vendor->id)) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'refund_method' => 'required|in:' . implode(',', array_keys(Refund::REFUND_METHODS)),
            'refund_reference' => 'nullable|string|max:100',
        ]);

        if (!in_array($refund->status, ['approved', 'processing'])) {
            return back()->with('error', 'This refund cannot be completed.');
        }

        $refund->complete($validated['refund_method'], $validated['refund_reference']);

        return back()->with('success', 'Refund completed successfully.');
    }

    /**
     * Get vendor stats for dashboard
     */
    public function getStats()
    {
        $vendor = $this->vendor();

        return [
            'total_orders' => OrderVendorGroup::where('vendor_id', $vendor->id)->count(),
            'pending_orders' => OrderVendorGroup::where('vendor_id', $vendor->id)->where('status', 'pending')->count(),
            'processing_orders' => OrderVendorGroup::where('vendor_id', $vendor->id)->where('status', 'processing')->count(),
            'ready_for_pickup' => OrderVendorGroup::where('vendor_id', $vendor->id)->where('pickup_status', 'ready_for_pickup')->count(),
            'pending_refunds' => Refund::forVendor($vendor->id)->pending()->count(),
        ];
    }
}
