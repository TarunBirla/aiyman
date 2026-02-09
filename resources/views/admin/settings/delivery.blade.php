@extends('admin.layouts.app')

@section('title', 'Delivery Settings')
@section('page-title', 'Delivery Settings')

@section('content')

    {{-- Info Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center">
                <div class="p-3 bg-emerald-100 rounded-lg">
                    <i class="fas fa-truck text-emerald-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Delivery Fee</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($settings['delivery_fee'], 0, '.', ' ') }}
                        <span class="text-sm font-normal text-gray-500">UZS</span></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-gift text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Free Delivery Threshold</p>
                    @if ($settings['free_delivery_enabled'])
                        <p class="text-2xl font-bold text-gray-800">
                            {{ number_format($settings['free_delivery_threshold'], 0, '.', ' ') }} <span
                                class="text-sm font-normal text-gray-500">UZS</span></p>
                    @else
                        <p class="text-2xl font-bold text-gray-400">Disabled</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-store text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Local Pickup</p>
                    <p class="text-2xl font-bold text-green-600">Always Free</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Settings Form --}}
    <div class="bg-white rounded-xl shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Configure Delivery Options</h2>
            <p class="text-sm text-gray-500 mt-1">Manage delivery fees and fulfillment options for your store.</p>
        </div>

        <form action="{{ route('admin.settings.delivery.update') }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            {{-- Fulfillment Options --}}
            <div class="mb-8">
                <h3 class="text-md font-medium text-gray-700 mb-4">Fulfillment Options</h3>

                <div class="space-y-4">
                    {{-- Delivery Enabled --}}
                    <label
                        class="flex items-start p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                        <input type="checkbox" name="delivery_enabled" value="1"
                            {{ $settings['delivery_enabled'] ? 'checked' : '' }}
                            class="mt-1 h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded">
                        <div class="ml-3">
                            <span class="text-gray-900 font-medium">Enable Delivery</span>
                            <p class="text-sm text-gray-500">Allow customers to have their orders delivered to their
                                address.</p>
                        </div>
                    </label>

                    {{-- Pickup Enabled --}}
                    <label
                        class="flex items-start p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                        <input type="checkbox" name="pickup_enabled" value="1"
                            {{ $settings['pickup_enabled'] ? 'checked' : '' }}
                            class="mt-1 h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded">
                        <div class="ml-3">
                            <span class="text-gray-900 font-medium">Enable Local Pickup</span>
                            <p class="text-sm text-gray-500">Allow customers to pick up their orders from vendor locations.
                                <span class="text-green-600 font-medium">Always free.</span></p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Delivery Fee --}}
            <div class="mb-8">
                <h3 class="text-md font-medium text-gray-700 mb-4">Delivery Fee</h3>

                <div class="max-w-md">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Fixed Delivery Charge <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" name="delivery_fee" id="delivery_fee_input"
                            value="{{ old('delivery_fee', number_format($settings['delivery_fee'], 0, '', '')) }}"
                            class="w-full pl-4 pr-16 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('delivery_fee') border-red-500 @enderror"
                            placeholder="15 000" oninput="formatCurrencyInput(this); updatePreview();">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 font-medium">UZS</span>
                    </div>
                    @error('delivery_fee')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">This fee will be applied to all delivery orders. Example: 15 000
                        UZS</p>
                </div>
            </div>

            {{-- Free Delivery Threshold --}}
            <div class="mb-8">
                <h3 class="text-md font-medium text-gray-700 mb-4">Free Delivery Promotion</h3>

                <div class="space-y-4">
                    {{-- Enable Free Delivery --}}
                    <label
                        class="flex items-start p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                        <input type="checkbox" name="free_delivery_enabled" value="1" id="free_delivery_toggle"
                            {{ $settings['free_delivery_enabled'] ? 'checked' : '' }}
                            class="mt-1 h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded"
                            onchange="toggleFreeDeliveryThreshold()">
                        <div class="ml-3">
                            <span class="text-gray-900 font-medium">Enable Free Delivery Threshold</span>
                            <p class="text-sm text-gray-500">Offer free delivery when customers spend above a certain
                                amount.</p>
                        </div>
                    </label>

                    {{-- Threshold Amount --}}
                    <div id="free_delivery_threshold_container"
                        class="max-w-md ml-4 {{ !$settings['free_delivery_enabled'] ? 'opacity-50' : '' }}">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Minimum Order Amount for Free Delivery
                        </label>
                        <div class="relative">
                            <input type="text" name="free_delivery_threshold" id="free_delivery_threshold_input"
                                value="{{ old('free_delivery_threshold', number_format($settings['free_delivery_threshold'], 0, '', '')) }}"
                                class="w-full pl-4 pr-16 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('free_delivery_threshold') border-red-500 @enderror"
                                placeholder="200 000" oninput="formatCurrencyInput(this); updatePreview();"
                                {{ !$settings['free_delivery_enabled'] ? 'disabled' : '' }}>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 font-medium">UZS</span>
                        </div>
                        @error('free_delivery_threshold')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Orders at or above this amount will receive free delivery.
                            Example: 200 000 UZS</p>
                    </div>
                </div>
            </div>

            {{-- Preview --}}
            <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <h4 class="text-sm font-medium text-gray-700 mb-3">
                    <i class="fas fa-eye mr-2"></i> Customer Preview
                </h4>
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center justify-between text-sm mb-2">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900">150 000 UZS</span>
                    </div>
                    <div class="flex items-center justify-between text-sm mb-2">
                        <span class="text-gray-600">Delivery Fee</span>
                        <span id="preview_delivery_fee"
                            class="text-gray-900">{{ number_format($settings['delivery_fee'], 0, '.', ' ') }} UZS</span>
                    </div>
                    <div class="border-t border-gray-200 mt-2 pt-2 flex items-center justify-between font-medium">
                        <span class="text-gray-900">Total</span>
                        <span id="preview_total"
                            class="text-gray-900">{{ number_format(150000 + $settings['delivery_fee'], 0, '.', ' ') }}
                            UZS</span>
                    </div>
                    <div id="preview_free_delivery_message"
                        class="mt-3 text-sm {{ $settings['free_delivery_enabled'] && $settings['free_delivery_threshold'] > 150000 ? '' : 'hidden' }}">
                        <p class="text-emerald-600">
                            <i class="fas fa-info-circle mr-1"></i>
                            Spend <span
                                id="preview_remaining">{{ number_format(max(0, $settings['free_delivery_threshold'] - 150000), 0, '.', ' ') }}
                                UZS</span> more for FREE delivery!
                        </p>
                    </div>
                    <div id="preview_free_delivery_applied"
                        class="mt-3 text-sm {{ $settings['free_delivery_enabled'] && $settings['free_delivery_threshold'] <= 150000 ? '' : 'hidden' }}">
                        <p class="text-green-600 font-medium">
                            <i class="fas fa-check-circle mr-1"></i>
                            Free delivery applied!
                        </p>
                    </div>
                </div>
            </div>

            {{-- Common Presets --}}
            <div class="mb-8">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Quick Presets</h4>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="setDeliveryFee(10000)"
                        class="px-3 py-1.5 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        10 000 UZS
                    </button>
                    <button type="button" onclick="setDeliveryFee(15000)"
                        class="px-3 py-1.5 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        15 000 UZS
                    </button>
                    <button type="button" onclick="setDeliveryFee(20000)"
                        class="px-3 py-1.5 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        20 000 UZS
                    </button>
                    <button type="button" onclick="setDeliveryFee(25000)"
                        class="px-3 py-1.5 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        25 000 UZS
                    </button>
                    <button type="button" onclick="setDeliveryFee(30000)"
                        class="px-3 py-1.5 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        30 000 UZS
                    </button>
                </div>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs text-gray-500 mr-2 self-center">Free delivery at:</span>
                    <button type="button" onclick="setThreshold(100000)"
                        class="px-3 py-1.5 text-sm bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg transition">
                        100 000 UZS
                    </button>
                    <button type="button" onclick="setThreshold(200000)"
                        class="px-3 py-1.5 text-sm bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg transition">
                        200 000 UZS
                    </button>
                    <button type="button" onclick="setThreshold(300000)"
                        class="px-3 py-1.5 text-sm bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg transition">
                        300 000 UZS
                    </button>
                    <button type="button" onclick="setThreshold(500000)"
                        class="px-3 py-1.5 text-sm bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg transition">
                        500 000 UZS
                    </button>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.dashboard') }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-save mr-2"></i> Save Settings
                </button>
            </div>
        </form>
    </div>

    {{-- Info Box --}}
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-6">
        <div class="flex items-start">
            <i class="fas fa-info-circle text-blue-500 text-xl mt-0.5"></i>
            <div class="ml-4">
                <h4 class="font-medium text-blue-900">How Delivery Fees Work</h4>
                <ul class="mt-2 text-sm text-blue-700 space-y-1">
                    <li><i class="fas fa-check mr-2"></i> <strong>Delivery orders:</strong> Fixed delivery fee is applied
                        to the order total.</li>
                    <li><i class="fas fa-check mr-2"></i> <strong>Local pickup:</strong> Always free - customers can
                        collect from vendor location.</li>
                    <li><i class="fas fa-check mr-2"></i> <strong>Free delivery threshold:</strong> When enabled, delivery
                        becomes free if order subtotal meets the minimum amount.</li>
                    <li><i class="fas fa-check mr-2"></i> <strong>Multi-vendor orders:</strong> Single delivery fee applies
                        regardless of how many vendors are in the cart.</li>
                </ul>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Format number with spaces as thousand separator (UZS style)
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
        }

        // Parse formatted number back to integer
        function parseFormattedNumber(str) {
            return parseInt(str.replace(/\s/g, ''), 10) || 0;
        }

        // Format currency input as user types
        function formatCurrencyInput(input) {
            let value = input.value.replace(/\s/g, '').replace(/\D/g, '');
            if (value) {
                input.value = formatNumber(parseInt(value, 10));
            }
        }

        function toggleFreeDeliveryThreshold() {
            const checkbox = document.getElementById('free_delivery_toggle');
            const container = document.getElementById('free_delivery_threshold_container');
            const input = document.getElementById('free_delivery_threshold_input');

            if (checkbox.checked) {
                container.classList.remove('opacity-50');
                input.disabled = false;
            } else {
                container.classList.add('opacity-50');
                input.disabled = true;
            }

            updatePreview();
        }

        function updatePreview() {
            const deliveryFeeInput = document.getElementById('delivery_fee_input');
            const thresholdInput = document.getElementById('free_delivery_threshold_input');
            const freeEnabled = document.getElementById('free_delivery_toggle').checked;

            const deliveryFee = parseFormattedNumber(deliveryFeeInput.value);
            const threshold = parseFormattedNumber(thresholdInput.value);
            const subtotal = 150000; // Preview subtotal

            let finalDeliveryFee = deliveryFee;

            if (freeEnabled && subtotal >= threshold && threshold > 0) {
                finalDeliveryFee = 0;
            }

            document.getElementById('preview_delivery_fee').textContent = formatNumber(finalDeliveryFee) + ' UZS';
            document.getElementById('preview_total').textContent = formatNumber(subtotal + finalDeliveryFee) + ' UZS';

            const messageEl = document.getElementById('preview_free_delivery_message');
            const appliedEl = document.getElementById('preview_free_delivery_applied');
            const remainingEl = document.getElementById('preview_remaining');

            if (freeEnabled && threshold > 0) {
                if (subtotal < threshold) {
                    messageEl.classList.remove('hidden');
                    appliedEl.classList.add('hidden');
                    remainingEl.textContent = formatNumber(threshold - subtotal) + ' UZS';
                } else {
                    messageEl.classList.add('hidden');
                    appliedEl.classList.remove('hidden');
                }
            } else {
                messageEl.classList.add('hidden');
                appliedEl.classList.add('hidden');
            }
        }

        function setDeliveryFee(amount) {
            const input = document.getElementById('delivery_fee_input');
            input.value = formatNumber(amount);
            updatePreview();
        }

        function setThreshold(amount) {
            const input = document.getElementById('free_delivery_threshold_input');
            const checkbox = document.getElementById('free_delivery_toggle');

            // Enable free delivery if not already enabled
            if (!checkbox.checked) {
                checkbox.checked = true;
                toggleFreeDeliveryThreshold();
            }

            input.value = formatNumber(amount);
            updatePreview();
        }

        // Format inputs on page load
        document.addEventListener('DOMContentLoaded', function() {
            const deliveryInput = document.getElementById('delivery_fee_input');
            const thresholdInput = document.getElementById('free_delivery_threshold_input');

            if (deliveryInput.value) {
                formatCurrencyInput(deliveryInput);
            }
            if (thresholdInput.value) {
                formatCurrencyInput(thresholdInput);
            }
        });

        // Before form submit, remove formatting
        document.querySelector('form').addEventListener('submit', function(e) {
            const deliveryInput = document.getElementById('delivery_fee_input');
            const thresholdInput = document.getElementById('free_delivery_threshold_input');

            deliveryInput.value = parseFormattedNumber(deliveryInput.value);
            thresholdInput.value = parseFormattedNumber(thresholdInput.value);
        });
    </script>
@endpush
