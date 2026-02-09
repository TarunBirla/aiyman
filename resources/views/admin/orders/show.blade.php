@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order Details')

@section('content')

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $order->order_number }}</h2>
            <p class="text-gray-500">Placed on {{ $order->placed_at->format('M d, Y \a\t H:i') }}</p>
        </div>
        <div class="flex items-center space-x-3 mt-4 md:mt-0">
            <a href="{{ route('admin.orders.index') }}"
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
            @if ($order->canBeEdited())
                <a href="{{ route('admin.orders.edit', $order) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
            @endif
            @if ($order->canBeRefunded())
                <a href="{{ route('admin.orders.refunds.create', $order) }}"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    <i class="fas fa-undo mr-2"></i> Refund
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Order Status --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Status</h3>

                <div class="flex items-center space-x-4 mb-4">
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'confirmed' => 'bg-blue-100 text-blue-800',
                            'processing' => 'bg-indigo-100 text-indigo-800',
                            'ready' => 'bg-purple-100 text-purple-800',
                            'out_for_delivery' => 'bg-orange-100 text-orange-800',
                            'delivered' => 'bg-green-100 text-green-800',
                            'completed' => 'bg-emerald-100 text-emerald-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                        ];
                    @endphp
                    <span
                        class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium {{ $statusColors[$order->status] }}">
                        {{ $order->status_label }}
                    </span>
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $order->type === 'pickup' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                        <i class="fas {{ $order->type === 'pickup' ? 'fa-store' : 'fa-truck' }} mr-2"></i>
                        {{ $order->type_label }}
                    </span>
                </div>

                @if ($order->getAvailableStatusTransitions())
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST"
                        class="flex items-center space-x-3">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg">
                            @foreach ($order->getAvailableStatusTransitions() as $status)
                                @if ($status !== 'cancelled')
                                    <option value="{{ $status }}">{{ \App\Models\Order::STATUSES[$status] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            Update Status
                        </button>
                    </form>
                @endif

                @if ($order->canBeCancelled())
                    <div class="mt-4 pt-4 border-t">
                        <button onclick="document.getElementById('cancelModal').classList.remove('hidden')"
                            class="text-red-600 hover:text-red-800">
                            <i class="fas fa-times-circle mr-1"></i> Cancel Order
                        </button>
                    </div>
                @endif

                @if ($order->isCancelled())
                    <div class="mt-4 p-4 bg-red-50 rounded-lg">
                        <p class="text-red-800"><strong>Cancelled:</strong>
                            {{ $order->cancelled_at->format('M d, Y H:i') }}</p>
                        <p class="text-red-700">Reason: {{ $order->cancellation_reason }}</p>
                    </div>
                @endif
            </div>

            {{-- Order Items --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>

                <div class="space-y-4">
                    @foreach ($order->items as $item)
                        <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                            @if ($item->product_image)
                                <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}"
                                    class="w-16 h-16 object-cover rounded-lg">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                            @endif
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                <p class="text-sm text-gray-500">{{ $item->vendor->business_name }}</p>
                                @if ($item->product_sku)
                                    <p class="text-xs text-gray-400">SKU: {{ $item->product_sku }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-900">{{ number_format($item->unit_price) }} ×
                                    {{ $item->quantity }}</p>
                                <p class="text-lg font-bold text-emerald-600">{{ number_format($item->total_price) }} UZS
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Vendor Fulfillment Status (for ALL orders) --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-store-alt mr-2 text-emerald-600"></i>
                    Vendor Fulfillment Status
                </h3>

                <div class="space-y-4">
                    @foreach ($order->vendorGroups as $group)
                        <div
                            class="border rounded-lg p-4 {{ $group->status === 'cancelled' ? 'bg-red-50 border-red-200' : '' }}">
                            {{-- Vendor Header --}}
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $group->vendor->business_name }}</p>
                                    <p class="text-sm text-gray-500">{{ $group->vendor->full_address }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Subtotal</p>
                                    <p class="font-semibold">{{ number_format($group->subtotal) }} UZS</p>
                                </div>
                            </div>

                            {{-- Vendor Items --}}
                            <div class="mb-3 pb-3 border-b">
                                <p class="text-xs text-gray-500 uppercase mb-2">Items from this vendor</p>
                                <div class="space-y-1">
                                    @foreach ($order->items->where('vendor_id', $group->vendor_id) as $item)
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-700">{{ $item->product_name }} ×
                                                {{ $item->quantity }}</span>
                                            <span class="text-gray-600">{{ number_format($item->total_price) }} UZS</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Status Row --}}
                            <div class="flex items-center justify-between pt-2">
                                <div class="flex items-center space-x-2">
                                    {{-- Vendor Group Status --}}
                                    @php
                                        $vendorStatusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'confirmed' => 'bg-blue-100 text-blue-800',
                                            'processing' => 'bg-indigo-100 text-indigo-800',
                                            'ready' => 'bg-purple-100 text-purple-800',
                                            'shipped' => 'bg-orange-100 text-orange-800',
                                            'delivered' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $vendorStatusColors[$group->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $group->status_label }}
                                    </span>

                                    {{-- Pickup Status (for pickup orders) --}}
                                    @if ($order->isPickup() && $group->pickup_status)
                                        @php
                                            $pickupColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'ready_for_pickup' => 'bg-blue-100 text-blue-800',
                                                'picked_up' => 'bg-green-100 text-green-800',
                                            ];
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $pickupColors[$group->pickup_status] }}">
                                            <i class="fas fa-store mr-1"></i>
                                            {{ $group->pickup_status_label }}
                                        </span>
                                        @if ($group->pickup_code)
                                            <span
                                                class="text-sm font-mono bg-gray-100 px-2 py-1 rounded">{{ $group->pickup_code }}</span>
                                        @endif
                                    @endif
                                </div>

                                {{-- Action Buttons --}}
                                <div class="flex items-center space-x-2">
                                    @if ($group->status !== 'cancelled' && $group->status !== 'delivered')
                                        {{-- Pickup Order Actions --}}
                                        @if ($order->isPickup())
                                            @if ($group->pickup_status === 'pending')
                                                <form action="{{ route('admin.orders.update-pickup-status', $group) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="pickup_status" value="ready_for_pickup">
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                                                        Mark Ready
                                                    </button>
                                                </form>
                                            @elseif($group->pickup_status === 'ready_for_pickup')
                                                <form action="{{ route('admin.orders.update-pickup-status', $group) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="pickup_status" value="picked_up">
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">
                                                        Mark Picked Up
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            {{-- Delivery Order Actions --}}
                                            <form action="{{ route('admin.orders.update-vendor-status', $group) }}"
                                                method="POST" class="flex items-center space-x-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status"
                                                    class="px-2 py-1 border border-gray-300 rounded-lg text-sm">
                                                    @if (in_array($group->status, ['pending', 'confirmed']))
                                                        <option value="processing">Processing</option>
                                                    @endif
                                                    @if (in_array($group->status, ['pending', 'confirmed', 'processing']))
                                                        <option value="ready">Ready</option>
                                                    @endif
                                                    @if (in_array($group->status, ['ready']))
                                                        <option value="shipped">Shipped</option>
                                                    @endif
                                                    @if (in_array($group->status, ['ready', 'shipped']))
                                                        <option value="delivered">Delivered</option>
                                                    @endif
                                                </select>
                                                <button type="submit"
                                                    class="px-3 py-1 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">
                                                    Update
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            {{-- Additional Info --}}
                            <div class="mt-3 pt-3 border-t space-y-2 text-sm">
                                {{-- Tracking Number (for delivery orders) --}}
                                @if ($order->isDelivery())
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-500">Tracking Number:</span>
                                        @if ($group->tracking_number)
                                            <span
                                                class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $group->tracking_number }}</span>
                                        @else
                                            <span class="text-gray-400 italic">Not provided</span>
                                        @endif
                                    </div>
                                @endif

                                {{-- Timestamps --}}
                                @if ($group->ready_for_pickup_at)
                                    <div class="flex items-center justify-between text-gray-600">
                                        <span><i class="fas fa-box-open mr-1"></i> Ready for pickup:</span>
                                        <span>{{ $group->ready_for_pickup_at->format('M d, Y H:i') }}</span>
                                    </div>
                                @endif
                                @if ($group->picked_up_at)
                                    <div class="flex items-center justify-between text-gray-600">
                                        <span><i class="fas fa-hand-holding mr-1"></i> Picked up:</span>
                                        <span>{{ $group->picked_up_at->format('M d, Y H:i') }}</span>
                                    </div>
                                @endif
                                @if ($group->shipped_at)
                                    <div class="flex items-center justify-between text-gray-600">
                                        <span><i class="fas fa-truck mr-1"></i> Shipped:</span>
                                        <span>{{ $group->shipped_at->format('M d, Y H:i') }}</span>
                                    </div>
                                @endif
                                @if ($group->delivered_at)
                                    <div class="flex items-center justify-between text-gray-600">
                                        <span><i class="fas fa-check-circle mr-1"></i> Delivered:</span>
                                        <span>{{ $group->delivered_at->format('M d, Y H:i') }}</span>
                                    </div>
                                @endif

                                {{-- Vendor Notes --}}
                                @if ($group->vendor_notes)
                                    <div class="mt-2 p-2 bg-gray-50 rounded">
                                        <p class="text-xs text-gray-500 uppercase">Vendor Notes</p>
                                        <p class="text-gray-700">{{ $group->vendor_notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Summary --}}
                <div class="mt-4 pt-4 border-t">
                    <div class="grid grid-cols-3 gap-4 text-center text-sm">
                        <div>
                            <p class="text-gray-500">Total Vendors</p>
                            <p class="text-lg font-bold text-gray-800">{{ $order->vendorGroups->count() }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Fulfilled</p>
                            <p class="text-lg font-bold text-green-600">
                                {{ $order->vendorGroups->where('status', 'delivered')->count() }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-500">Pending</p>
                            <p class="text-lg font-bold text-yellow-600">
                                {{ $order->vendorGroups->whereNotIn('status', ['delivered', 'cancelled'])->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Refunds --}}
            @if ($order->refunds->count() > 0)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Refunds</h3>

                    <div class="space-y-3">
                        @foreach ($order->refunds as $refund)
                            <a href="{{ route('admin.orders.refunds.show', $refund) }}"
                                class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $refund->refund_number }}</p>
                                        <p class="text-sm text-gray-500">{{ $refund->reason_label }}</p>
                                        @if ($refund->vendor)
                                            <p class="text-xs text-gray-400">Vendor: {{ $refund->vendor->business_name }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">{{ number_format($refund->amount) }} UZS
                                        </p>
                                        @php
                                            $refundColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'approved' => 'bg-blue-100 text-blue-800',
                                                'processing' => 'bg-indigo-100 text-indigo-800',
                                                'completed' => 'bg-green-100 text-green-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                            ];
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $refundColors[$refund->status] }}">
                                            {{ $refund->status_label }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Order Summary --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium">{{ number_format($order->subtotal) }} UZS</span>
                    </div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-green-600">
                            <span>Discount @if ($order->coupon_code)
                                    ({{ $order->coupon_code }})
                                @endif
                            </span>
                            <span>-{{ number_format($order->discount_amount) }} UZS</span>
                        </div>
                    @endif
                    @if ($order->delivery_fee > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Delivery Fee</span>
                            <span class="font-medium">{{ number_format($order->delivery_fee) }} UZS</span>
                        </div>
                    @endif
                    <div class="border-t pt-3 flex justify-between">
                        <span class="text-lg font-semibold">Total</span>
                        <span class="text-lg font-bold text-emerald-600">{{ number_format($order->total_amount) }}
                            UZS</span>
                    </div>
                    @if ($order->total_refunded > 0)
                        <div class="flex justify-between text-purple-600">
                            <span>Refunded</span>
                            <span>-{{ number_format($order->total_refunded) }} UZS</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Payment --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment</h3>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Method</span>
                        <span class="font-medium">{{ $order->paymentMethod?->name ?? $order->payment_method_code }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Status</span>
                        @php
                            $paymentColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'failed' => 'bg-red-100 text-red-800',
                                'refunded' => 'bg-purple-100 text-purple-800',
                                'partially_refunded' => 'bg-orange-100 text-orange-800',
                            ];
                        @endphp
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $paymentColors[$order->payment_status] }}">
                            {{ $order->payment_status_label }}
                        </span>
                    </div>
                    @if ($order->paid_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Paid At</span>
                            <span>{{ $order->paid_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                    @if ($order->payment_reference)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Reference</span>
                            <span class="font-mono text-sm">{{ $order->payment_reference }}</span>
                        </div>
                    @endif
                </div>

                @if (in_array($order->payment_status, ['pending', 'failed']))
                    <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST"
                        class="mt-4 pt-4 border-t">
                        @csrf
                        @method('PATCH')
                        <div class="space-y-3">
                            <select name="payment_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="paid">Mark as Paid</option>
                                <option value="failed">Mark as Failed</option>
                            </select>
                            <input type="text" name="payment_reference" placeholder="Payment Reference (optional)"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <button type="submit"
                                class="w-full px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                                Update Payment
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Customer --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer</h3>

                <div class="space-y-2">
                    <p class="font-medium text-gray-900">{{ $order->user->full_name }}</p>
                    <p class="text-gray-600"><i class="fas fa-phone mr-2"></i>{{ $order->user->phone }}</p>
                    @if ($order->user->email)
                        <p class="text-gray-600"><i class="fas fa-envelope mr-2"></i>{{ $order->user->email }}</p>
                    @endif
                </div>

                <a href="{{ route('admin.users.show', $order->user) }}"
                    class="block mt-4 text-emerald-600 hover:underline">
                    View Customer Profile →
                </a>
            </div>

            {{-- Delivery Address --}}
            @if ($order->isDelivery() && $order->deliveryAddress)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Delivery Address</h3>

                    <div class="space-y-2">
                        @if ($order->deliveryAddress->label)
                            <p class="inline-block px-2 py-1 bg-gray-100 rounded text-sm">
                                {{ $order->deliveryAddress->label }}</p>
                        @endif
                        <p class="font-medium text-gray-900">{{ $order->deliveryAddress->recipient_name }}</p>
                        <p class="text-gray-600">{{ $order->deliveryAddress->recipient_phone }}</p>
                        <p class="text-gray-600">{{ $order->deliveryAddress->full_address }}</p>
                        @if ($order->deliveryAddress->delivery_instructions)
                            <p class="text-sm text-gray-500 italic">{{ $order->deliveryAddress->delivery_instructions }}
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Scheduled Delivery/Pickup Time --}}
            @if ($order->delivery_time_slot || $order->scheduled_delivery_at)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-calendar-alt mr-2 text-emerald-600"></i>
                        {{ $order->isDelivery() ? 'Scheduled Delivery' : 'Scheduled Pickup' }}
                    </h3>

                    <div class="space-y-3">
                        @if ($order->scheduled_delivery_at)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-calendar text-emerald-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Date</p>
                                    <p class="font-medium text-gray-900">
                                        {{ $order->scheduled_delivery_at->format('l, M d, Y') }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($order->delivery_time_slot)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Time Slot</p>
                                    <p class="font-medium text-gray-900">{{ $order->delivery_time_slot }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Combined display --}}
                        {{-- <div class="mt-3 p-3 bg-gray-50 rounded-lg text-center">
                            <p class="text-sm text-gray-500">
                                {{ $order->isDelivery() ? 'Expected Delivery' : 'Pickup Time' }}
                            </p>
                            <p class="text-lg font-semibold text-gray-800">
                                @if ($order->scheduled_delivery_at && $order->delivery_time_slot)
                                    {{ $order->scheduled_delivery_at->format('M d') }} • {{ $order->delivery_time_slot }}
                                @elseif($order->scheduled_delivery_at)
                                    {{ $order->scheduled_delivery_at->format('M d, Y') }}
                                @else
                                    {{ $order->delivery_time_slot }}
                                @endif
                            </p>
                        </div> --}}
                    </div>
                </div>
            @endif

            {{-- Notes --}}
            @if ($order->customer_notes || $order->admin_notes)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Notes</h3>

                    @if ($order->customer_notes)
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase mb-1">Customer Notes</p>
                            <p class="text-gray-700">{{ $order->customer_notes }}</p>
                        </div>
                    @endif

                    @if ($order->admin_notes)
                        <div>
                            <p class="text-xs text-gray-500 uppercase mb-1">Admin Notes</p>
                            <p class="text-gray-700">{{ $order->admin_notes }}</p>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Timeline --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Timeline</h3>

                <div class="space-y-3 text-sm">
                    @if ($order->placed_at)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-plus-circle w-5 text-blue-500"></i>
                            <span class="ml-2">Placed: {{ $order->placed_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                    @if ($order->confirmed_at)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle w-5 text-green-500"></i>
                            <span class="ml-2">Confirmed: {{ $order->confirmed_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                    @if ($order->processing_at)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-spinner w-5 text-indigo-500"></i>
                            <span class="ml-2">Processing: {{ $order->processing_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                    @if ($order->ready_at)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-box w-5 text-purple-500"></i>
                            <span class="ml-2">Ready: {{ $order->ready_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                    @if ($order->shipped_at)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-truck w-5 text-orange-500"></i>
                            <span class="ml-2">Shipped: {{ $order->shipped_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                    @if ($order->delivered_at)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-home w-5 text-green-500"></i>
                            <span class="ml-2">Delivered: {{ $order->delivered_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                    @if ($order->completed_at)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-flag-checkered w-5 text-emerald-500"></i>
                            <span class="ml-2">Completed: {{ $order->completed_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                    @if ($order->cancelled_at)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-times-circle w-5 text-red-500"></i>
                            <span class="ml-2">Cancelled: {{ $order->cancelled_at->format('M d, Y H:i') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Cancel Modal --}}
    <div id="cancelModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Cancel Order</h3>
            <form action="{{ route('admin.orders.cancel', $order) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cancellation Reason</label>
                    <textarea name="cancellation_reason" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"
                        placeholder="Enter reason for cancellation..."></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                        Close
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Cancel Order
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
