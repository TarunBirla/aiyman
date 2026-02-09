<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\CheckoutRequest;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\DeliveryAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVendorGroup;
use App\Models\PaymentMethod;
use App\Models\Setting;
use App\Models\VendorDeliveryTimeSlot;
use App\Services\CartService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    /**
     * Display checkout page
     */
    public function index(): View|RedirectResponse
    {
        $user = auth('user')->user();
        $cart = $this->cartService->getCart(false);

        // Check if cart exists and has items   
        if (!$cart || $cart->isEmpty()) {
            flash()->error('Your cart is empty. Please add products before checkout.');
            return redirect()->route('user.home');
        }

        // Validate cart for checkout
        $validation = $this->cartService->validateForCheckout();

        // Handle critical issues (unavailable products)
        if (!$validation['valid'] && !empty($validation['issues'])) {
            foreach ($validation['issues'] as $issue) {
                if ($issue['action'] === 'remove') {
                    flash()->error($issue['message']);
                } else {
                    flash()->warning($issue['message']);
                }
            }
            return redirect()->route('user.home');
        }

        // Show warnings for price changes (non-blocking)
        if (!empty($validation['warnings'])) {
            foreach ($validation['warnings'] as $warning) {
                flash()->info($warning['message'] . ' The cart has been updated with current prices.');
            }
            // Sync prices automatically
            $this->syncCartPrices($cart);
            $cart->refresh();
        }

        // Load cart items with relationships
        $cartItems = $cart->items()
            ->with(['product.vendor', 'product.thumbnail', 'product.images'])
            ->get();

        // Get user addresses
        $addresses = $user->deliveryAddresses()->orderByDesc('is_default')->get();
        $defaultAddress = $user->defaultDeliveryAddress;

        // Get active payment methods
        $paymentMethods = PaymentMethod::active()->orderBy('sort_order')->get();
        $defaultPaymentMethod = PaymentMethod::getDefault();

        // Get delivery time slots for vendors in cart
        $vendorIds = $cartItems->pluck('product.vendor_id')->unique()->filter()->values();
        $deliveryTimeSlots = $this->getAvailableTimeSlots($vendorIds->toArray());

        // Calculate amounts
        $subtotal = $cart->subtotal;
        $deliveryFee = $this->calculateDeliveryFee($subtotal);
        $freeDeliveryThreshold = (float) Setting::get('free_delivery_threshold', 0);

        // Get applied coupon from session
        $appliedCoupon = session('checkout_coupon');
        $couponDiscount = 0;

        if ($appliedCoupon) {
            // Re-validate coupon
            $coupon = Coupon::find($appliedCoupon['id']);
            if ($coupon && $coupon->canBeUsedByUser($user)) {
                $couponDiscount = $coupon->calculateDiscount($subtotal);
                // Update session with recalculated discount
                session(['checkout_coupon' => [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'discount_amount' => $couponDiscount,
                    'type' => $coupon->type,
                    'value' => $coupon->value,
                ]]);
            } else {
                // Coupon no longer valid, remove from session
                session()->forget('checkout_coupon');
                $appliedCoupon = null;
                flash()->warning('The applied coupon is no longer valid and has been removed.');
            }
        }

        // Calculate total
        $total = max(0, $subtotal - $couponDiscount + $deliveryFee);

        return view('user.checkout', compact(
            'cart',
            'cartItems',
            'validation',
            'user',
            'addresses',
            'defaultAddress',
            'paymentMethods',
            'defaultPaymentMethod',
            'deliveryTimeSlots',
            'subtotal',
            'deliveryFee',
            'freeDeliveryThreshold',
            'appliedCoupon',
            'couponDiscount',
            'total'
        ));
    }

    /**
     * Process checkout and create order
     */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $user = auth('user')->user();
        $validated = $request->validated();

        // Get cart
        $cart = $this->cartService->getCart(false);

        if (!$cart || $cart->isEmpty()) {
            flash()->error('Your cart is empty.');
            return redirect()->route('user.home');
        }

        // Re-validate cart (critical check before order)
        $validation = $this->cartService->validateForCheckout();

        if (!$validation['valid']) {
            $messages = collect($validation['issues'])->pluck('message')->join(' ');
            flash()->error('Cannot complete checkout: ' . $messages);
            return redirect()->route('user.dashboard.checkout.index');
        }

        // Validate delivery address for delivery orders
        $deliveryAddress = null;
        if ($validated['order_type'] === 'delivery') {
            $deliveryAddress = DeliveryAddress::where('id', $validated['delivery_address_id'])
                ->where('user_id', $user->id)
                ->first();

            if (!$deliveryAddress) {
                flash()->error('Invalid delivery address. Please select a valid address.');
                return redirect()->route('user.dashboard.checkout.index');
            }
        }

        // Validate payment method
        $paymentMethod = PaymentMethod::where('id', $validated['payment_method_id'])
            ->where('is_active', true)
            ->first();

        if (!$paymentMethod) {
            flash()->error('Invalid payment method. Please select an active payment method.');
            return redirect()->route('user.dashboard.checkout.index');
        }

        // Validate and get coupon if applied
        $coupon = null;
        $couponDiscount = 0;
        $appliedCoupon = session('checkout_coupon');

        if ($appliedCoupon) {
            $coupon = Coupon::find($appliedCoupon['id']);

            if (!$coupon || !$coupon->canBeUsedByUser($user)) {
                session()->forget('checkout_coupon');
                flash()->warning('The coupon is no longer valid. Order will proceed without discount.');
                $coupon = null;
            }
        }

        try {
            $order = DB::transaction(function () use ($cart, $user, $validated, $deliveryAddress, $paymentMethod, $coupon) {
                // Lock cart items for update to prevent race conditions
                $cartItems = $cart->items()
                    ->with(['product'])
                    ->lockForUpdate()
                    ->get();

                // Final stock validation within transaction
                foreach ($cartItems as $item) {
                    $product = $item->product;

                    if (!$product || $product->status !== 'active' || $product->trashed()) {
                        throw new \Exception("Product '{$item->product_name}' is no longer available.");
                    }

                    if ($product->isExpired()) {
                        throw new \Exception("Product '{$product->name}' has expired.");
                    }

                    if ($item->quantity > $product->quantity) {
                        throw new \Exception("Insufficient stock for '{$product->name}'. Only {$product->quantity} available.");
                    }
                }

                // Calculate final amounts using CURRENT prices
                $subtotal = 0;
                $itemsData = [];

                foreach ($cartItems as $item) {
                    $product = $item->product;
                    $currentPrice = $product->current_price;
                    $itemTotal = $currentPrice * $item->quantity;
                    $subtotal += $itemTotal;

                    $itemsData[] = [
                        'cart_item' => $item,
                        'product' => $product,
                        'unit_price' => $currentPrice,
                        'quantity' => $item->quantity,
                        'total_price' => $itemTotal,
                    ];
                }

                // Calculate discount
                $discountAmount = 0;
                if ($coupon) {
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                }

                // Calculate delivery fee
                $deliveryFee = $validated['order_type'] === 'pickup'
                    ? 0
                    : $this->calculateDeliveryFee($subtotal);

                // Calculate total
                $totalAmount = max(0, $subtotal - $discountAmount + $deliveryFee);

                // Parse the delivery time slot from the form
                $deliveryTimeSlot = null;
                $scheduledDeliveryAt = null;

                if ($validated['order_type'] === 'delivery' && !empty($validated['delivery_time_slot'])) {
                    // Expected format: "Jan 25, 2026 09:00 - 12:00"
                    $parts = preg_match('/^(.+?)\s+(\d{2}:\d{2}\s*-\s*\d{2}:\d{2})$/', $validated['delivery_time_slot'], $matches);

                    if ($parts && count($matches) === 3) {
                        try {
                            $scheduledDeliveryAt = \Carbon\Carbon::parse($matches[1]);
                            $deliveryTimeSlot = trim($matches[2]);
                        } catch (\Exception $e) {
                            // If parsing fails, store the whole string as time slot
                            $deliveryTimeSlot = $validated['delivery_time_slot'];
                        }
                    } else {
                        $deliveryTimeSlot = $validated['delivery_time_slot'];
                    }
                }

                // Create order
                $order = Order::create([
                    'user_id' => $user->id,
                    'delivery_address_id' => $deliveryAddress?->id,
                    'type' => $validated['order_type'],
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
                    'customer_notes' => $validated['customer_notes'] ?? null,
                    'placed_at' => now(),
                    'delivery_time_slot' => $deliveryTimeSlot,
                    'scheduled_delivery_at' => $scheduledDeliveryAt,
                ]);

                // Group items by vendor for OrderVendorGroup
                $vendorGroups = [];

                // Create order items
                foreach ($itemsData as $data) {
                    $product = $data['product'];
                    $vendorId = $product->vendor_id;

                    $orderItem = OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'vendor_id' => $vendorId,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'product_image' => $product->thumbnail_url,
                        'unit_price' => $data['unit_price'],
                        'quantity' => $data['quantity'],
                        'total_price' => $data['total_price'],
                        'status' => 'pending',
                    ]);

                    // Group by vendor
                    if (!isset($vendorGroups[$vendorId])) {
                        $vendorGroups[$vendorId] = 0;
                    }
                    $vendorGroups[$vendorId] += $data['total_price'];

                    // Decrement product stock
                    $product->decrement('quantity', $data['quantity']);
                }

                // Create order vendor groups
                foreach ($vendorGroups as $vendorId => $vendorSubtotal) {
                    $vendorGroup = new OrderVendorGroup([
                        'order_id' => $order->id,
                        'vendor_id' => $vendorId,
                        'subtotal' => $vendorSubtotal,
                        'status' => 'pending',
                    ]);

                    // For pickup orders, pickup_code is auto-generated in model boot
                    if ($validated['order_type'] === 'pickup') {
                        $vendorGroup->pickup_status = 'pending';
                    }

                    $vendorGroup->save();
                }

                // Record coupon usage
                if ($coupon && $discountAmount > 0) {
                    CouponUsage::create([
                        'coupon_id' => $coupon->id,
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'discount_amount' => $discountAmount,
                        'used_at' => now(),
                    ]);

                    $coupon->increment('used_count');
                }

                // Mark cart as converted
                $cart->markAsConverted();

                return $order;
            });

            // Clear coupon from session
            session()->forget('checkout_coupon');

            flash()->success("Order placed successfully! Order #{$order->order_number}");
            return redirect()->route('user.dashboard.orders.index');
        } catch (\Exception $e) {
            Log::error('Checkout failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            flash()->error($e->getMessage() ?: 'Unable to process your order. Please try again.');
            return redirect()->route('user.dashboard.checkout.index');
        }
    }

    /**
     * Apply coupon code (AJAX)
     */
    public function applyCoupon(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $user = auth('user')->user();
        $code = strtoupper(trim($request->code));

        // Find coupon
        $coupon = Coupon::active()->where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired coupon code.',
            ], 422);
        }

        // Check if coupon is valid
        if (!$coupon->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'This coupon is no longer valid.',
            ], 422);
        }

        // Check if user can use this coupon
        if (!$coupon->canBeUsedByUser($user)) {
            // Determine specific reason
            if ($coupon->is_first_order_only && $user->hasCompletedOrders()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This coupon is only valid for first-time orders.',
                ], 422);
            }

            if ($coupon->usage_limit_per_user) {
                $userUsageCount = $coupon->usages()->where('user_id', $user->id)->count();
                if ($userUsageCount >= $coupon->usage_limit_per_user) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You have already used this coupon the maximum number of times.',
                    ], 422);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'You are not eligible to use this coupon.',
            ], 422);
        }

        // Get cart subtotal
        $cart = $this->cartService->getCart(false);
        if (!$cart || $cart->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
            ], 422);
        }

        $subtotal = $cart->subtotal;

        // Check minimum order amount
        if ($coupon->minimum_order_amount && $subtotal < $coupon->minimum_order_amount) {
            $minAmount = number_format($coupon->minimum_order_amount, 0, '.', ' ');
            return response()->json([
                'success' => false,
                'message' => "Minimum order amount of {$minAmount} UZS required for this coupon.",
            ], 422);
        }

        // Calculate discount
        $discountAmount = $coupon->calculateDiscount($subtotal);

        if ($discountAmount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'This coupon does not apply to your current order.',
            ], 422);
        }

        // Store coupon in session
        session(['checkout_coupon' => [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount_amount' => $discountAmount,
            'type' => $coupon->type,
            'value' => $coupon->value,
        ]]);

        // Calculate new totals
        $deliveryFee = $this->calculateDeliveryFee($subtotal);
        $total = max(0, $subtotal - $discountAmount + $deliveryFee);

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully!',
            'coupon' => [
                'code' => $coupon->code,
                'type' => $coupon->type,
                'value' => $coupon->value,
                'discount_amount' => $discountAmount,
                'formatted_discount' => number_format($discountAmount, 0, '.', ' ') . ' UZS',
            ],
            'totals' => [
                'subtotal' => $subtotal,
                'discount' => $discountAmount,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'formatted_subtotal' => number_format($subtotal, 0, '.', ' ') . ' UZS',
                'formatted_discount' => '-' . number_format($discountAmount, 0, '.', ' ') . ' UZS',
                'formatted_delivery_fee' => $deliveryFee > 0 ? number_format($deliveryFee, 0, '.', ' ') . ' UZS' : 'Free',
                'formatted_total' => number_format($total, 0, '.', ' ') . ' UZS',
            ],
        ]);
    }

    /**
     * Remove applied coupon (AJAX)
     */
    public function removeCoupon(): JsonResponse
    {
        session()->forget('checkout_coupon');

        // Recalculate totals
        $cart = $this->cartService->getCart(false);
        $subtotal = $cart ? $cart->subtotal : 0;
        $deliveryFee = $this->calculateDeliveryFee($subtotal);
        $total = $subtotal + $deliveryFee;

        return response()->json([
            'success' => true,
            'message' => 'Coupon removed successfully.',
            'totals' => [
                'subtotal' => $subtotal,
                'discount' => 0,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'formatted_subtotal' => number_format($subtotal, 0, '.', ' ') . ' UZS',
                'formatted_discount' => '0 UZS',
                'formatted_delivery_fee' => $deliveryFee > 0 ? number_format($deliveryFee, 0, '.', ' ') . ' UZS' : 'Free',
                'formatted_total' => number_format($total, 0, '.', ' ') . ' UZS',
            ],
        ]);
    }

    /**
     * Calculate delivery fee based on subtotal
     */
    protected function calculateDeliveryFee(float $subtotal): float
    {
        $deliveryFee = (float) Setting::get('delivery_fee', 0);
        $freeDeliveryThreshold = (float) Setting::get('free_delivery_threshold', 0);

        // Free delivery if threshold is set and subtotal meets it
        if ($freeDeliveryThreshold > 0 && $subtotal >= $freeDeliveryThreshold) {
            return 0;
        }

        return $deliveryFee;
    }

    /**
     * Get available delivery time slots for given vendors
     */
    protected function getAvailableTimeSlots(array $vendorIds): array
    {
        if (empty($vendorIds)) {
            return $this->getDefaultTimeSlots();
        }

        $slots = [];
        $daysAhead = 7; // Show slots for next 7 days

        for ($i = 1; $i <= $daysAhead; $i++) {
            $date = Carbon::now()->addDays($i);
            $dayOfWeek = $date->dayOfWeek;

            // Get slots available for ALL vendors in cart (intersection)
            $daySlots = VendorDeliveryTimeSlot::whereIn('vendor_id', $vendorIds)
                ->where('day_of_week', $dayOfWeek)
                ->where('is_active', true)
                ->orderBy('start_time')
                ->get()
                ->groupBy(function ($slot) {
                    return $slot->start_time . '-' . $slot->end_time;
                })
                ->filter(function ($group) use ($vendorIds) {
                    // Only include slots available for all vendors
                    return $group->pluck('vendor_id')->unique()->count() >= count($vendorIds);
                })
                ->map(function ($group) use ($date) {
                    $slot = $group->first();
                    return [
                        'id' => $slot->id,
                        'time_range' => $slot->time_range,
                        'start_time' => $slot->formatted_start_time,
                        'end_time' => $slot->formatted_end_time,
                        'date' => $date->format('Y-m-d'),
                        'date_formatted' => $date->format('D, M j'),
                    ];
                })
                ->values()
                ->toArray();

            if (!empty($daySlots)) {
                $slots[] = [
                    'date' => $date->format('Y-m-d'),
                    'date_formatted' => $date->format('D, M j'),
                    'day_name' => $date->format('l'),
                    'slots' => $daySlots,
                ];
            }
        }

        // If no vendor-specific slots found, return default slots
        if (empty($slots)) {
            return $this->getDefaultTimeSlots();
        }

        return $slots;
    }

    /**
     * Get default time slots when no vendor slots are configured
     */
    protected function getDefaultTimeSlots(): array
    {
        $slots = [];
        $defaultTimes = [
            ['start' => '09:00', 'end' => '12:00'],
            ['start' => '12:00', 'end' => '15:00'],
            ['start' => '15:00', 'end' => '18:00'],
            ['start' => '18:00', 'end' => '21:00'],
        ];

        for ($i = 1; $i <= 7; $i++) {
            $date = Carbon::now()->addDays($i);

            $daySlots = [];
            foreach ($defaultTimes as $index => $time) {
                $daySlots[] = [
                    'id' => null,
                    'time_range' => Carbon::parse($time['start'])->format('g:i A') . ' - ' . Carbon::parse($time['end'])->format('g:i A'),
                    'start_time' => Carbon::parse($time['start'])->format('g:i A'),
                    'end_time' => Carbon::parse($time['end'])->format('g:i A'),
                    'date' => $date->format('Y-m-d'),
                    'date_formatted' => $date->format('D, M j'),
                ];
            }

            $slots[] = [
                'date' => $date->format('Y-m-d'),
                'date_formatted' => $date->format('D, M j'),
                'day_name' => $date->format('l'),
                'slots' => $daySlots,
            ];
        }

        return $slots;
    }

    /**
     * Sync cart item prices with current product prices
     */
    protected function syncCartPrices(Cart $cart): void
    {
        foreach ($cart->items as $item) {
            if ($item->hasPriceChanged()) {
                $item->syncPrice();
            }
        }
    }
}
