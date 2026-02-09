@extends('vendor.layouts.app')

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
            <a href="{{ route('vendor.orders.index') }}"
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
            @if ($vendorGroup->status !== 'cancelled' && $order->isPaid())
                <a href="{{ route('vendor.orders.refunds.create', $order) }}"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    <i class="fas fa-undo mr-2"></i> Create Refund
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Status Management --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Order Status</h3>

                <div class="flex items-center space-x-4 mb-4">
                    @php
                        $statusColors = [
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
                        class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium {{ $statusColors[$vendorGroup->status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $vendorGroup->status_label }}
                    </span>
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $order->type === 'pickup' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                        <i class="fas {{ $order->type === 'pickup' ? 'fa-store' : 'fa-truck' }} mr-2"></i>
                        {{ $order->type_label }}
                    </span>
                </div>

                @if (!in_array($vendorGroup->status, ['delivered', 'cancelled']))
                    <form action="{{ route('vendor.orders.update-status', $order) }}" method="POST"
                        class="flex items-center space-x-3 mb-4">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg">
                            @if ($vendorGroup->status === 'pending' || $vendorGroup->status === 'confirmed')
                                <option value="processing">Mark as Processing</option>
                            @endif
                            @if (in_array($vendorGroup->status, ['pending', 'confirmed', 'processing']))
                                <option value="ready">Mark as Ready</option>
                            @endif
                            @if ($order->isDelivery() && in_array($vendorGroup->status, ['ready']))
                                <option value="shipped">Mark as Shipped</option>
                            @endif
                            @if (in_array($vendorGroup->status, ['ready', 'shipped']))
                                <option value="delivered">Mark as Delivered</option>
                            @endif
                        </select>
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            Update Status
                        </button>
                    </form>
                @endif

                @if (in_array($vendorGroup->status, ['pending', 'confirmed']))
                    <div class="pt-4 border-t">
                        <button onclick="document.getElementById('cancelModal').classList.remove('hidden')"
                            class="text-red-600 hover:text-red-800">
                            <i class="fas fa-times-circle mr-1"></i> Cancel Your Portion
                        </button>
                    </div>
                @endif

                @if ($vendorGroup->status === 'cancelled')
                    <div class="p-4 bg-red-50 rounded-lg">
                        <p class="text-red-800"><strong>Cancelled</strong></p>
                        @if ($vendorGroup->vendor_notes)
                            <p class="text-red-700 text-sm">{{ $vendorGroup->vendor_notes }}</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Pickup Status (for pickup orders) --}}
            @if ($order->isPickup())
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Pickup Status</h3>

                    <div class="flex items-center justify-between mb-4">
                        <div>
                            @php
                                $pickupColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'ready_for_pickup' => 'bg-blue-100 text-blue-800',
                                    'picked_up' => 'bg-green-100 text-green-800',
                                ];
                            @endphp
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $pickupColors[$vendorGroup->pickup_status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $vendorGroup->pickup_status_label }}
                            </span>
                            @if ($vendorGroup->pickup_code)
                                <span
                                    class="ml-2 text-sm font-mono bg-gray-100 px-3 py-1 rounded">{{ $vendorGroup->pickup_code }}</span>
                            @endif
                        </div>

                        @if ($vendorGroup->pickup_status !== 'picked_up' && $vendorGroup->status !== 'cancelled')
                            <form action="{{ route('vendor.orders.update-pickup-status', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                @if ($vendorGroup->pickup_status === 'pending')
                                    <input type="hidden" name="pickup_status" value="ready_for_pickup">
                                    <button type="submit"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                        <i class="fas fa-check mr-2"></i> Mark Ready for Pickup
                                    </button>
                                @elseif($vendorGroup->pickup_status === 'ready_for_pickup')
                                    <input type="hidden" name="pickup_status" value="picked_up">
                                    <button type="submit"
                                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                        <i class="fas fa-check-double mr-2"></i> Mark as Picked Up
                                    </button>
                                @endif
                            </form>
                        @endif
                    </div>

                    <div class="text-sm text-gray-600">
                        <p><strong>Pickup Location:</strong> {{ auth('vendor')->user()->full_address }}</p>
                        @if ($vendorGroup->ready_for_pickup_at)
                            <p class="mt-1"><strong>Ready Since:</strong>
                                {{ $vendorGroup->ready_for_pickup_at->format('M d, Y H:i') }}</p>
                        @endif
                        @if ($vendorGroup->picked_up_at)
                            <p class="mt-1"><strong>Picked Up:</strong>
                                {{ $vendorGroup->picked_up_at->format('M d, Y H:i') }}</p>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Tracking (for delivery orders) --}}
            @if ($order->isDelivery())
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Tracking Information</h3>

                    <form action="{{ route('vendor.orders.update-tracking', $order) }}" method="POST"
                        class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="tracking_number" value="{{ $vendorGroup->tracking_number }}"
                            placeholder="Enter tracking number"
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            Update
                        </button>
                    </form>

                    @if ($vendorGroup->shipped_at)
                        <p class="text-sm text-gray-500 mt-2">Shipped: {{ $vendorGroup->shipped_at->format('M d, Y H:i') }}
                        </p>
                    @endif
                    @if ($vendorGroup->delivered_at)
                        <p class="text-sm text-gray-500">Delivered: {{ $vendorGroup->delivered_at->format('M d, Y H:i') }}
                        </p>
                    @endif
                </div>
            @endif

            {{-- Your Items --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Items</h3>

                <div class="space-y-4">
                    @foreach ($vendorItems as $item)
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
                                @if ($item->product_sku)
                                    <p class="text-xs text-gray-400">SKU: {{ $item->product_sku }}</p>
                                @endif
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ \App\Models\OrderItem::STATUSES[$item->status] ?? $item->status }}
                                </span>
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

                <div class="border-t mt-4 pt-4 flex justify-between">
                    <span class="text-lg font-semibold">Your Subtotal</span>
                    <span class="text-lg font-bold text-emerald-600">{{ number_format($vendorGroup->subtotal) }} UZS</span>
                </div>
            </div>

            {{-- Vendor Notes --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Notes</h3>

                <form action="{{ route('vendor.orders.update-notes', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <textarea name="vendor_notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                        placeholder="Add internal notes about this order...">{{ $vendorGroup->vendor_notes }}</textarea>
                    <button type="submit"
                        class="mt-2 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        Save Notes
                    </button>
                </form>
            </div>

            {{-- Refunds --}}
            @if ($refunds->count() > 0)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Refunds</h3>

                    <div class="space-y-3">
                        @foreach ($refunds as $refund)
                            <a href="{{ route('vendor.orders.refunds.show', $refund) }}"
                                class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $refund->refund_number }}</p>
                                        <p class="text-sm text-gray-500">{{ $refund->reason_label }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">
                                            {{ number_format($refund->getVendorAmount(auth('vendor')->id())) }} UZS</p>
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
            {{-- Customer Info --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer</h3>

                <div class="space-y-2">
                    <p class="font-medium text-gray-900">{{ $order->user->full_name }}</p>
                    <p class="text-gray-600"><i class="fas fa-phone mr-2"></i>{{ $order->user->phone }}</p>
                    @if ($order->user->email)
                        <p class="text-gray-600"><i class="fas fa-envelope mr-2"></i>{{ $order->user->email }}</p>
                    @endif
                </div>
            </div>

            {{-- Delivery Address (for delivery orders) --}}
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
                            <p class="text-sm text-gray-500 italic mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                {{ $order->deliveryAddress->delivery_instructions }}
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            @if ($order->delivery_time_slot)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Scheduled Delivery</h3>
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Time Slot</p>
                            <p class="font-medium text-gray-900">{{ $order->delivery_time_slot }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Order Info --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Info</h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Order Total</span>
                        <span class="font-medium">{{ number_format($order->total_amount) }} UZS</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Payment Status</span>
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
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $paymentColors[$order->payment_status] }}">
                            {{ $order->payment_status_label }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Payment Method</span>
                        <span>{{ $order->payment_method_code }}</span>
                    </div>
                </div>
            </div>

            {{-- Customer Notes --}}
            @if ($order->customer_notes)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer Notes</h3>
                    <p class="text-gray-700">{{ $order->customer_notes }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Cancel Modal --}}
    <div id="cancelModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Cancel Your Portion</h3>
            <p class="text-gray-600 mb-4">This will only cancel your items in this order. Other vendors' items will not be
                affected.</p>
            <form action="{{ route('vendor.orders.cancel', $order) }}" method="POST">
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
