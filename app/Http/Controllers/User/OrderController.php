<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Refund;
use App\Models\RefundItem;
use App\Models\Review;
use App\Models\ReviewPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('user')->user();
        $tab = $request->get('tab', 'active');
        $search = $request->get('search');

        $activeQuery = $user->orders()
            ->with([
                'items.product.thumbnail',
                'deliveryAddress',
                'refunds'
            ])
            ->whereNotIn('status', ['completed', 'cancelled', 'delivered']);

        $historyQuery = $user->orders()
            ->with([
                'items.product.thumbnail',
                'deliveryAddress',
                'refunds'
            ])
            ->whereIn('status', ['completed', 'cancelled', 'delivered']);

        if ($search) {
            $activeQuery->where('order_number', 'like', "%{$search}%");
            $historyQuery->where('order_number', 'like', "%{$search}%");
        }

        $activeOrders = $activeQuery->latest('placed_at')->paginate(10, ['*'], 'active_page');
        $historyOrders = $historyQuery->latest('placed_at')->paginate(10, ['*'], 'history_page');

        return view('user.dashboard.orders.index', compact('activeOrders', 'historyOrders', 'tab', 'search'));
    }

    public function show(Order $order)
    {
        $user = Auth::guard('user')->user();

        if ($order->user_id !== $user->id) {
            abort(403);
        }

        $order->load([
            'items.product.thumbnail',
            'items.product.images',
            'items.vendor',
            'items.refundItems.refund',
            'deliveryAddress',
            'vendorGroups.vendor',
            'refunds.items.orderItem',
            'coupon',
            'paymentMethod',
        ]);

        // Get reviewed item IDs
        $reviewedItemIds = Review::where('user_id', $user->id)
            ->whereIn('order_item_id', $order->items->pluck('id'))
            ->pluck('order_item_id')
            ->toArray();

        return view('user.dashboard.orders.show', compact('order', 'reviewedItemIds'));
    }

    public function cancel(Request $request, Order $order)
    {
        $user = Auth::guard('user')->user();

        if ($order->user_id !== $user->id) {
            return back()->with('error', 'Unauthorized');
        }

        if (!$order->canBeCancelled()) {
            return back()->with('error', 'This order cannot be cancelled');
        }

        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $order->cancel($request->reason, 'user', $user->id);

        return redirect()->route('user.dashboard.orders.show', $order)
            ->with('success', 'Order cancelled successfully');
    }

    public function reorder(Order $order)
    {
        $user = Auth::guard('user')->user();

        if ($order->user_id !== $user->id) {
            return back()->with('error', 'Unauthorized');
        }

        // Add items to cart logic here
        $addedCount = 0;
        foreach ($order->items as $item) {
            if ($item->product && $item->product->status === 'active' && !$item->product->isOutOfStock()) {
                // Cart::add($item->product_id, $item->quantity);
                $addedCount++;
            }
        }

        if ($addedCount > 0) {
            return redirect()->route('cart.index')->with('success', "{$addedCount} item(s) added to cart");
        }

        return back()->with('error', 'No available items to reorder');
    }

    public function refundForm(Order $order)
    {
        $user = Auth::guard('user')->user();

        if ($order->user_id !== $user->id) {
            abort(403);
        }

        if (!in_array($order->status, ['delivered', 'completed'])) {
            return back()->with('error', 'Refund can only be requested for delivered orders');
        }

        $order->load(['items.product.thumbnail', 'items.refundItems.refund']);

        // Calculate refundable quantities
        $refundableItems = $order->items->filter(function ($item) {
            return $item->refundable_quantity > 0;
        });

        if ($refundableItems->isEmpty()) {
            return back()->with('error', 'No items available for refund');
        }

        return view('user.dashboard.orders.refund', compact('order', 'refundableItems'));
    }

    public function refundSubmit(Request $request, Order $order)
    {
        $user = Auth::guard('user')->user();

        if ($order->user_id !== $user->id) {
            return back()->with('error', 'Unauthorized');
        }

        $validated = $request->validate([
            'reason' => 'required|string|in:' . implode(',', array_keys(Refund::REASONS)),
            'reason_details' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.order_item_id' => 'required|exists:order_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            $refundItems = [];
            $isFullRefund = true;

            // Get all order items to check if this is a full refund
            $orderItems = $order->items()->get()->keyBy('id');
            $refundedItemIds = collect($validated['items'])->pluck('order_item_id')->toArray();

            foreach ($validated['items'] as $itemData) {
                $orderItem = $orderItems->get($itemData['order_item_id']);

                if (!$orderItem || $orderItem->order_id !== $order->id) {
                    throw new \Exception('Invalid order item');
                }

                if ($itemData['quantity'] > $orderItem->refundable_quantity) {
                    throw new \Exception("Cannot refund more than {$orderItem->refundable_quantity} units of {$orderItem->product_name}");
                }

                // Check if this item is being fully refunded
                if ($itemData['quantity'] < $orderItem->refundable_quantity) {
                    $isFullRefund = false;
                }

                $itemAmount = $orderItem->unit_price * $itemData['quantity'];
                $totalAmount += $itemAmount;

                $refundItems[] = [
                    'order_item_id' => $orderItem->id,
                    'quantity' => $itemData['quantity'],
                    'amount' => $itemAmount,
                ];
            }

            // Check if all refundable items are included
            foreach ($orderItems as $orderItem) {
                if ($orderItem->refundable_quantity > 0 && !in_array($orderItem->id, $refundedItemIds)) {
                    $isFullRefund = false;
                    break;
                }
            }

            $refund = Refund::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'type' => $isFullRefund ? 'full' : 'partial',
                'amount' => $totalAmount,
                'reason' => $validated['reason'],
                'reason_details' => $validated['reason_details'] ?? null,
            ]);

            foreach ($refundItems as $itemData) {
                RefundItem::create([
                    'refund_id' => $refund->id,
                    'order_item_id' => $itemData['order_item_id'],
                    'quantity' => $itemData['quantity'],
                    'amount' => $itemData['amount'],
                ]);
            }

            DB::commit();

            return redirect()->route('user.dashboard.orders.show', $order)
                ->with('success', 'Refund request submitted successfully. We will review it shortly.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function reviewForm(OrderItem $orderItem)
    {
        $user = Auth::guard('user')->user();

        if ($orderItem->order->user_id !== $user->id) {
            abort(403);
        }

        if (!in_array($orderItem->order->status, ['delivered', 'completed'])) {
            return back()->with('error', 'You can only review delivered orders');
        }

        $existingReview = Review::where('user_id', $user->id)
            ->where('order_item_id', $orderItem->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this item');
        }

        $orderItem->load(['product.thumbnail', 'product.images', 'order']);

        return view('user.dashboard.orders.review', compact('orderItem'));
    }

    public function reviewSubmit(Request $request, OrderItem $orderItem)
    {
        $user = Auth::guard('user')->user();

        if ($orderItem->order->user_id !== $user->id) {
            return back()->with('error', 'Unauthorized');
        }

        $existingReview = Review::where('user_id', $user->id)
            ->where('order_item_id', $orderItem->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this item');
        }

        $validated = $request->validate([
            'product_rating' => 'required|integer|min:1|max:5',
            'service_rating' => 'nullable|integer|min:1|max:5',
            'delivery_rating' => 'nullable|integer|min:1|max:5',
            'advantages' => 'nullable|string|max:500',
            'disadvantages' => 'nullable|string|max:500',
            'comment' => 'nullable|string|max:1000',
            'photos' => 'nullable|array|max:6',
            'photos.*' => 'image|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $review = Review::create([
                'user_id' => $user->id,
                'product_id' => $orderItem->product_id,
                'order_id' => $orderItem->order_id,
                'order_item_id' => $orderItem->id,
                'product_rating' => $validated['product_rating'],
                'service_rating' => $validated['service_rating'] ?? null,
                'delivery_rating' => $validated['delivery_rating'] ?? null,
                'advantages' => $validated['advantages'] ?? null,
                'disadvantages' => $validated['disadvantages'] ?? null,
                'comment' => $validated['comment'] ?? null,
                'status' => 'pending',
                'is_verified_purchase' => true,
            ]);

            if ($request->hasFile('photos')) {
                $sortOrder = 0;
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('reviews/' . $review->id, 'public');
                    ReviewPhoto::create([
                        'review_id' => $review->id,
                        'photo_path' => $path,
                        'sort_order' => $sortOrder++,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('user.dashboard.orders.show', $orderItem->order)
                ->with('success', 'Review submitted successfully! It will be visible after approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to submit review. Please try again.')->withInput();
        }
    }
}
