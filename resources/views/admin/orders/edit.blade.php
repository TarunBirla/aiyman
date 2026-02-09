@extends('admin.layouts.app')

@section('title', 'Edit Order ' . $order->order_number)
@section('page-title', 'Edit Order')

@section('content')

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Order Info --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Information</h3>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500">Order Number</p>
                                <p class="font-semibold">{{ $order->order_number }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Order Date</p>
                                <p class="font-semibold">{{ $order->placed_at->format('M d, Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Customer</p>
                                <p class="font-semibold">{{ $order->user->full_name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Order Type</p>
                                <p class="font-semibold">{{ $order->type_label }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Delivery Address (if delivery order) --}}
                    @if ($order->isDelivery())
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Delivery Address</h3>

                            <div class="space-y-3">
                                @foreach ($order->user->deliveryAddresses as $address)
                                    <label
                                        class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition {{ $order->delivery_address_id == $address->id ? 'border-emerald-500 bg-emerald-50' : '' }}">
                                        <input type="radio" name="delivery_address_id" value="{{ $address->id }}"
                                            {{ old('delivery_address_id', $order->delivery_address_id) == $address->id ? 'checked' : '' }}
                                            class="mt-1 mr-3">
                                        <div>
                                            <p class="font-medium text-gray-900">
                                                {{ $address->label ?? 'Address' }}
                                                @if ($address->is_default)
                                                    <span
                                                        class="ml-2 px-2 py-0.5 bg-emerald-100 text-emerald-800 text-xs rounded">Default</span>
                                                @endif
                                            </p>
                                            <p class="text-sm text-gray-600">{{ $address->recipient_name }} •
                                                {{ $address->recipient_phone }}</p>
                                            <p class="text-sm text-gray-500">{{ $address->full_address }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            @error('delivery_address_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    {{-- Order Items (Read-only) --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>
                        <p class="text-sm text-gray-500 mb-4">Items cannot be modified after order creation.</p>

                        <div class="space-y-3">
                            @foreach ($order->items as $item)
                                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                        <p class="text-sm text-gray-500">{{ $item->vendor->business_name }}</p>
                                    </div>
                                    <div class="text-center">
                                        <span class="text-gray-600">{{ $item->quantity }} ×
                                            {{ number_format($item->unit_price) }}</span>
                                    </div>
                                    <div class="text-right w-32">
                                        <p class="font-semibold text-gray-900">{{ number_format($item->total_price) }} UZS
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Notes</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Customer Notes</label>
                                <textarea name="customer_notes" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                    placeholder="Notes from customer...">{{ old('customer_notes', $order->customer_notes) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
                                <textarea name="admin_notes" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                    placeholder="Internal notes...">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    {{-- Order Summary --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>

                        <div class="space-y-3 text-sm">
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
                        </div>
                    </div>

                    {{-- Payment Method --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Method</h3>

                        <div class="space-y-2">
                            @foreach ($paymentMethods as $method)
                                <label
                                    class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition {{ $order->payment_method_id == $method->id ? 'border-emerald-500' : '' }}">
                                    <input type="radio" name="payment_method_id" value="{{ $method->id }}"
                                        {{ old('payment_method_id', $order->payment_method_id) == $method->id ? 'checked' : '' }}
                                        class="mr-3">
                                    <i class="fas {{ $method->icon_class }} mr-2 text-gray-500"></i>
                                    <span>{{ $method->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.orders.show', $order) }}"
                            class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-center">
                            Cancel
                        </a>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            Update Order
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection
