<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVendorGroup;
use App\Models\User;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\PaymentMethod;
use App\Models\Refund;
use App\Models\RefundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items', 'vendorGroups.vendor'])
            ->latest();

        // Search
        if ($search = $request->get('search')) {
            $query->search($search);
        }

        // Status filter
        if ($status = $request->get('status')) {
            $query->ofStatus($status);
        }

        // Payment status filter
        if ($paymentStatus = $request->get('payment_status')) {
            $query->ofPaymentStatus($paymentStatus);
        }

        // Type filter
        if ($type = $request->get('type')) {
            $query->ofType($type);
        }

        // Date range
        $query->dateRange($request->get('from_date'), $request->get('to_date'));

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $users = User::active()->orderBy('full_name')->get();
        $products = Product::where('status', 'active')
            ->where('quantity', '>', 0)
            ->with('vendor')
            ->get();
        $paymentMethods = PaymentMethod::active()->get();
        $coupons = Coupon::active()->get();

        return view('admin.orders.create', compact('users', 'products', 'paymentMethods', 'coupons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'delivery_address_id' => 'nullable|exists:delivery_addresses,id',
            'type' => 'required|in:delivery,pickup',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'coupon_code' => 'nullable|string',
            'customer_notes' => 'nullable|string|max:500',
            'admin_notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Validate delivery address for delivery orders
        if ($validated['type'] === 'delivery' && empty($validated['delivery_address_id'])) {
            return back()->withErrors(['delivery_address_id' => 'Delivery address is required for delivery orders.'])->withInput();
        }

        DB::beginTransaction();

        try {
            $user = User::findOrFail($validated['user_id']);
            $paymentMethod = PaymentMethod::findOrFail($validated['payment_method_id']);

            // Calculate totals
            $subtotal = 0;
            $itemsData = [];
            $vendorSubtotals = [];

            foreach ($validated['items'] as $item) {
                $product = Product::with('vendor')->findOrFail($item['product_id']);

                // Check stock - using 'quantity' field from Product model
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}. Available: {$product->quantity}");
                }

                // Use current_price which handles sale pricing
                $unitPrice = $product->current_price;
                $itemTotal = $unitPrice * $item['quantity'];
                $subtotal += $itemTotal;

                $itemsData[] = [
                    'product' => $product,
                    'unit_price' => $unitPrice,
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal,
                ];

                // Track vendor subtotals
                $vendorId = $product->vendor_id;
                if (!isset($vendorSubtotals[$vendorId])) {
                    $vendorSubtotals[$vendorId] = 0;
                }
                $vendorSubtotals[$vendorId] += $itemTotal;
            }

            // Apply coupon
            $discountAmount = 0;
            $coupon = null;

            if (!empty($validated['coupon_code'])) {
                $coupon = Coupon::where('code', strtoupper($validated['coupon_code']))->first();

                if ($coupon && $coupon->canBeUsedByUser($user)) {
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                }
            }

            // Calculate delivery fee (you can customize this logic)
            $deliveryFee = $validated['type'] === 'delivery' ? 15000 : 0;

            // Calculate total
            $totalAmount = $subtotal - $discountAmount + $deliveryFee;

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'delivery_address_id' => $validated['delivery_address_id'],
                'type' => $validated['type'],
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $totalAmount,
                'payment_method_id' => $paymentMethod->id,
                'payment_method_code' => $paymentMethod->code,
                'payment_status' => 'pending',
                'status' => 'pending',
                'customer_notes' => $validated['customer_notes'],
                'admin_notes' => $validated['admin_notes'],
                'created_by' => auth('admin')->id(),
            ]);

            // Create order items and reduce stock
            foreach ($itemsData as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product']->id,
                    'vendor_id' => $itemData['product']->vendor_id,
                    'product_name' => $itemData['product']->name,
                    'product_sku' => $itemData['product']->sku,
                    'product_image' => $itemData['product']->thumbnail_url, // Using thumbnail_url from Product
                    'unit_price' => $itemData['unit_price'],
                    'quantity' => $itemData['quantity'],
                    'total_price' => $itemData['total'],
                    'status' => 'pending',
                ]);

                // Reduce stock - using 'quantity' field from Product model
                $itemData['product']->decrement('quantity', $itemData['quantity']);
            }

            // Create vendor groups
            foreach ($vendorSubtotals as $vendorId => $vendorSubtotal) {
                OrderVendorGroup::create([
                    'order_id' => $order->id,
                    'vendor_id' => $vendorId,
                    'subtotal' => $vendorSubtotal,
                    'status' => 'pending',
                ]);
            }

            // Increment coupon usage
            if ($coupon) {
                $coupon->increment('used_count');
            }

            DB::commit();

            return redirect()
                ->route('admin.orders.show', $order)
                ->with('success', 'Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function show(Order $order)
    {
        $order->load([
            'user',
            'deliveryAddress',
            'items.product',
            'items.vendor',
            'vendorGroups.vendor',
            'coupon',
            'paymentMethod',
            'refunds.items.orderItem',
            'creator',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        if (!$order->canBeEdited()) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('error', 'This order cannot be edited.');
        }

        $order->load(['user.deliveryAddresses', 'items']);
        $paymentMethods = PaymentMethod::active()->get();

        return view('admin.orders.edit', compact('order', 'paymentMethods'));
    }

    public function update(Request $request, Order $order)
    {
        if (!$order->canBeEdited()) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('error', 'This order cannot be edited.');
        }

        $validated = $request->validate([
            'delivery_address_id' => 'nullable|exists:delivery_addresses,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'customer_notes' => 'nullable|string|max:500',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $paymentMethod = PaymentMethod::findOrFail($validated['payment_method_id']);

        $order->update([
            'delivery_address_id' => $validated['delivery_address_id'],
            'payment_method_id' => $paymentMethod->id,
            'payment_method_code' => $paymentMethod->code,
            'customer_notes' => $validated['customer_notes'],
            'admin_notes' => $validated['admin_notes'],
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in($order->getAvailableStatusTransitions())],
        ]);

        $newStatus = $validated['status'];

        $statusMethods = [
            'confirmed' => 'confirm',
            'processing' => 'markProcessing',
            'ready' => 'markReady',
            'out_for_delivery' => 'markOutForDelivery',
            'delivered' => 'markDelivered',
            'completed' => 'markCompleted',
        ];

        if (isset($statusMethods[$newStatus])) {
            $order->{$statusMethods[$newStatus]}();
        }

        return back()->with('success', 'Order status updated successfully.');
    }

    public function cancel(Request $request, Order $order)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:255',
        ]);

        if (!$order->canBeCancelled()) {
            return back()->with('error', 'This order cannot be cancelled.');
        }

        $order->cancel(
            $validated['cancellation_reason'],
            'admin',
            auth('admin')->id()
        );

        return back()->with('success', 'Order cancelled successfully.');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,failed',
            'payment_reference' => 'nullable|string|max:100',
        ]);

        $order->updatePaymentStatus(
            $validated['payment_status'],
            $validated['payment_reference']
        );

        return back()->with('success', 'Payment status updated successfully.');
    }

    // Pickup Management
    public function updatePickupStatus(Request $request, OrderVendorGroup $vendorGroup)
    {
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

    // Refund Management
    public function refunds(Request $request)
    {
        $query = Refund::with(['order', 'user', 'processor'])
            ->latest();

        if ($search = $request->get('search')) {
            $query->search($search);
        }

        if ($status = $request->get('status')) {
            $query->ofStatus($status);
        }

        $refunds = $query->paginate(15)->withQueryString();

        return view('admin.orders.refunds.index', compact('refunds'));
    }

    public function createRefund(Order $order)
    {
        if (!$order->canBeRefunded()) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('error', 'This order cannot be refunded.');
        }

        $order->load(['items.product', 'items.vendor', 'user']);

        return view('admin.orders.refunds.create', compact('order'));
    }

    public function storeRefund(Request $request, Order $order)
    {
        if (!$order->canBeRefunded()) {
            return back()->with('error', 'This order cannot be refunded.');
        }

        // Base validation rules
        $rules = [
            'type' => 'required|in:full,partial',
            'reason' => 'required|in:' . implode(',', array_keys(Refund::REASONS)),
            'reason_details' => 'nullable|string|max:500',
            'admin_notes' => 'nullable|string|max:500',
        ];

        // Only validate items if type is partial
        if ($request->input('type') === 'partial') {
            $rules['items'] = 'required|array|min:1';

            $rules['items.*.order_item_id'] = 'required|exists:order_items,id';

            $rules['items.*.quantity'] = 'required_if:items.*.selected,1|integer|min:1';
            $rules['items.*.amount']   = 'required_if:items.*.selected,1|numeric|min:0';

            $rules['items.*.selected'] = 'sometimes|in:1';
        }


        $validated = $request->validate($rules);

        DB::beginTransaction();

        try {
            $totalAmount = 0;

            if ($validated['type'] === 'full') {
                $totalAmount = $order->refundable_amount;
            } else {
                // Filter only selected items (checkbox checked)
                $selectedItems = collect($validated['items'] ?? [])->filter(function ($item) {
                    return isset($item['selected']) && $item['selected'] == '1';
                });

                if ($selectedItems->isEmpty()) {
                    throw new \Exception('Please select at least one item to refund.');
                }

                foreach ($selectedItems as $item) {
                    $totalAmount += $item['amount'];
                }

                $validated['items'] = $selectedItems->toArray();
            }

            if ($totalAmount > $order->refundable_amount) {
                throw new \Exception('Refund amount exceeds refundable amount.');
            }

            if ($totalAmount <= 0) {
                throw new \Exception('Refund amount must be greater than zero.');
            }

            $refund = Refund::create([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'type' => $validated['type'],
                'amount' => $totalAmount,
                'status' => 'pending',
                'reason' => $validated['reason'],
                'reason_details' => $validated['reason_details'],
                'admin_notes' => $validated['admin_notes'],
            ]);

            if ($validated['type'] === 'full') {
                // Create refund items for all order items
                foreach ($order->items as $orderItem) {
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
                ->route('admin.orders.refunds.show', $refund)
                ->with('success', 'Refund request created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function showRefund(Refund $refund)
    {
        $refund->load(['order.user', 'items.orderItem.product', 'processor']);

        return view('admin.orders.refunds.show', compact('refund'));
    }

    public function approveRefund(Refund $refund)
    {
        if (!$refund->isPending()) {
            return back()->with('error', 'This refund cannot be approved.');
        }

        $refund->approve(auth('admin')->id());

        return back()->with('success', 'Refund approved successfully.');
    }

    public function rejectRefund(Request $request, Refund $refund)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:255',
        ]);

        if (!$refund->isPending()) {
            return back()->with('error', 'This refund cannot be rejected.');
        }

        $refund->reject(auth('admin')->id(), $validated['rejection_reason']);

        return back()->with('success', 'Refund rejected.');
    }

    public function completeRefund(Request $request, Refund $refund)
    {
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

    // AJAX endpoints
    public function getUserAddresses(User $user)
    {
        return response()->json([
            'addresses' => $user->deliveryAddresses()->get(['id', 'label', 'address_line_1', 'city', 'is_default']),
        ]);
    }

    public function getProductDetails(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'price' => $product->current_price, // Using current_price for sale handling
            'original_price' => $product->price,
            'is_on_sale' => $product->isOnSale(),
            'quantity' => $product->quantity, // Using 'quantity' field
            'vendor_id' => $product->vendor_id,
            'vendor_name' => $product->vendor->business_name,
            'image' => $product->thumbnail_url, // Using thumbnail_url
        ]);
    }

    public function validateCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon) {
            return response()->json(['valid' => false, 'message' => 'Coupon not found.']);
        }

        $user = User::find($request->user_id);

        if (!$coupon->canBeUsedByUser($user)) {
            return response()->json(['valid' => false, 'message' => 'Coupon cannot be used.']);
        }

        $discount = $coupon->calculateDiscount($request->subtotal);

        if ($discount === 0.0) {
            return response()->json(['valid' => false, 'message' => 'Minimum order amount not met.']);
        }

        return response()->json([
            'valid' => true,
            'discount' => $discount,
            'formatted_discount' => number_format($discount) . ' UZS',
            'coupon' => [
                'code' => $coupon->code,
                'name' => $coupon->name,
                'formatted_value' => $coupon->formatted_value,
            ],
        ]);
    }

    /**
     * Update vendor group status (for delivery orders)
     */
    public function updateVendorStatus(Request $request, OrderVendorGroup $vendorGroup)
    {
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
                // Update items status
                OrderItem::where('order_id', $vendorGroup->order_id)
                    ->where('vendor_id', $vendorGroup->vendor_id)
                    ->update(['status' => 'delivered']);
                break;
        }

        $vendorGroup->update($updateData);

        // Check if all vendor groups have same status to update main order
        $this->syncOrderStatus($vendorGroup->order);

        return back()->with('success', 'Vendor status updated successfully.');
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
            if ($order->status !== 'cancelled') {
                $order->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'cancellation_reason' => 'All vendor portions cancelled',
                ]);
            }
            return;
        }

        // Get non-cancelled groups
        $activeGroups = $groups->where('status', '!=', 'cancelled');

        // If all delivered
        if ($activeGroups->every(fn($g) => $g->status === 'delivered')) {
            if (!in_array($order->status, ['delivered', 'completed'])) {
                $order->markDelivered();
            }
            return;
        }

        // If all ready or better (ready, shipped, delivered)
        if ($activeGroups->every(fn($g) => in_array($g->status, ['ready', 'shipped', 'delivered']))) {
            if (!in_array($order->status, ['ready', 'out_for_delivery', 'delivered', 'completed'])) {
                $order->markReady();
            }
            return;
        }

        // If any processing
        if ($activeGroups->contains('status', 'processing')) {
            if (in_array($order->status, ['pending', 'confirmed'])) {
                $order->markProcessing();
            }
        }
    }
}
