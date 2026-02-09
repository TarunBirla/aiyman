@extends('admin.layouts.app')

@section('title', 'Create Refund')
@section('page-title', 'Create Refund')

@section('content')

    <div class="max-w-4xl mx-auto">
        {{-- Order Info --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Order {{ $order->order_number }}</h3>
                    <p class="text-gray-500">{{ $order->user->full_name }} • {{ $order->placed_at->format('M d, Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Order Total</p>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($order->total_amount) }} UZS</p>
                    @if ($order->total_refunded > 0)
                        <p class="text-sm text-purple-600">Already refunded: {{ number_format($order->total_refunded) }} UZS
                        </p>
                    @endif
                    <p class="text-sm text-emerald-600">Refundable: {{ number_format($order->refundable_amount) }} UZS</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.orders.refunds.store', $order) }}" method="POST" id="refundForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Refund Type --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Refund Type</h3>

                        <div class="flex space-x-4 mb-6">
                            <label
                                class="flex-1 flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                <input type="radio" name="type" value="full"
                                    {{ old('type', 'partial') === 'full' ? 'checked' : '' }} class="mr-3"
                                    onchange="toggleRefundType()">
                                <div>
                                    <p class="font-medium">Full Refund</p>
                                    <p class="text-sm text-gray-500">Refund entire order
                                        ({{ number_format($order->refundable_amount) }} UZS)</p>
                                </div>
                            </label>
                            <label
                                class="flex-1 flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                <input type="radio" name="type" value="partial"
                                    {{ old('type', 'partial') === 'partial' ? 'checked' : '' }} class="mr-3"
                                    onchange="toggleRefundType()">
                                <div>
                                    <p class="font-medium">Partial Refund</p>
                                    <p class="text-sm text-gray-500">Select specific items to refund</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Items Selection (for partial refund) --}}
                    <div id="itemsSection" class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Select Items to Refund</h3>

                        <div class="space-y-4">
                            @foreach ($order->items as $index => $item)
                                @if ($item->refundable_quantity > 0)
                                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                                        <input type="checkbox" name="items[{{ $index }}][selected]" value="1"
                                            class="item-checkbox" data-index="{{ $index }}"
                                            data-price="{{ $item->unit_price }}"
                                            data-max="{{ $item->refundable_quantity }}"
                                            onchange="toggleItem({{ $index }})">
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                            <p class="text-sm text-gray-500">{{ $item->vendor->business_name }}</p>
                                            <p class="text-sm text-gray-500">
                                                Available: {{ $item->refundable_quantity }} of {{ $item->quantity }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-3">
                                            <input type="hidden" name="items[{{ $index }}][order_item_id]"
                                                value="{{ $item->id }}">
                                            <input type="number" name="items[{{ $index }}][quantity]"
                                                value="1" min="1" max="{{ $item->refundable_quantity }}"
                                                class="item-quantity w-20 px-3 py-2 border border-gray-300 rounded-lg text-center"
                                                data-index="{{ $index }}" disabled
                                                onchange="calculateItemAmount({{ $index }})">
                                            <span class="text-gray-500">×</span>
                                            <span class="text-gray-600">{{ number_format($item->unit_price) }}</span>
                                            <span class="text-gray-500">=</span>
                                            <input type="number" name="items[{{ $index }}][amount]"
                                                value="{{ $item->unit_price }}"
                                                class="item-amount w-32 px-3 py-2 border border-gray-300 rounded-lg text-right"
                                                data-index="{{ $index }}" disabled onchange="calculateTotal()">
                                            <span class="text-gray-500">UZS</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center space-x-4 p-4 bg-gray-100 rounded-lg opacity-50">
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                            <p class="text-sm text-gray-500">Already fully refunded</p>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        @error('items')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Reason --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Refund Reason</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Reason *</label>
                                <select name="reason" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <option value="">Select reason...</option>
                                    @foreach (\App\Models\Refund::REASONS as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('reason') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('reason')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Details</label>
                                <textarea name="reason_details" rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                    placeholder="Additional details about the refund reason...">{{ old('reason_details') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
                                <textarea name="admin_notes" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                    placeholder="Internal notes...">{{ old('admin_notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    {{-- Refund Summary --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Refund Summary</h3>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Original Order</span>
                                <span class="font-medium">{{ number_format($order->total_amount) }} UZS</span>
                            </div>
                            @if ($order->total_refunded > 0)
                                <div class="flex justify-between text-purple-600">
                                    <span>Previously Refunded</span>
                                    <span>{{ number_format($order->total_refunded) }} UZS</span>
                                </div>
                            @endif
                            <div class="border-t pt-3 flex justify-between">
                                <span class="text-lg font-semibold">This Refund</span>
                                <span id="refundTotal" class="text-lg font-bold text-emerald-600">0 UZS</span>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.orders.show', $order) }}"
                            class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-center">
                            Cancel
                        </a>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            Create Refund
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        const maxRefundable = {{ $order->refundable_amount }};

        function toggleRefundType() {
            const type = document.querySelector('input[name="type"]:checked').value;
            const itemsSection = document.getElementById('itemsSection');

            if (type === 'full') {
                itemsSection.style.display = 'none';
                document.getElementById('refundTotal').textContent = formatNumber(maxRefundable) + ' UZS';
            } else {
                itemsSection.style.display = 'block';
                calculateTotal();
            }
        }

        function toggleItem(index) {
            const checkbox = document.querySelector(`.item-checkbox[data-index="${index}"]`);
            const quantity = document.querySelector(`.item-quantity[data-index="${index}"]`);
            const amount = document.querySelector(`.item-amount[data-index="${index}"]`);

            if (checkbox.checked) {
                quantity.disabled = false;
                amount.disabled = false;
            } else {
                quantity.disabled = true;
                amount.disabled = true;
            }

            calculateTotal();
        }

        function calculateItemAmount(index) {
            const checkbox = document.querySelector(`.item-checkbox[data-index="${index}"]`);
            const quantity = document.querySelector(`.item-quantity[data-index="${index}"]`);
            const amount = document.querySelector(`.item-amount[data-index="${index}"]`);
            const price = parseFloat(checkbox.dataset.price);

            amount.value = quantity.value * price;
            calculateTotal();
        }

        function calculateTotal() {
            const type = document.querySelector('input[name="type"]:checked').value;

            if (type === 'full') {
                document.getElementById('refundTotal').textContent = formatNumber(maxRefundable) + ' UZS';
                return;
            }

            let total = 0;
            document.querySelectorAll('.item-checkbox:checked').forEach(checkbox => {
                const index = checkbox.dataset.index;
                const amount = document.querySelector(`.item-amount[data-index="${index}"]`);
                total += parseFloat(amount.value) || 0;
            });

            document.getElementById('refundTotal').textContent = formatNumber(total) + ' UZS';
        }

        function formatNumber(num) {
            return new Intl.NumberFormat().format(Math.round(num));
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            toggleRefundType();
        });
    </script>
@endpush
