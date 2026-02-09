@extends('admin.layouts.app')

@section('title', 'Create Order')
@section('page-title', 'Create Order')

@section('content')

    <div class="max-w-5xl mx-auto">
        <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Customer Selection --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Select Customer *</label>
                                <select name="user_id" id="user_id" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <option value="">Select a customer...</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->full_name }} ({{ $user->phone }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Order Type --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Order Type *</label>
                                <div class="flex space-x-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="type" value="delivery"
                                            {{ old('type', 'delivery') === 'delivery' ? 'checked' : '' }} class="mr-2"
                                            onchange="toggleAddressField()">
                                        <span><i class="fas fa-truck mr-1"></i> Delivery</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="type" value="pickup"
                                            {{ old('type') === 'pickup' ? 'checked' : '' }} class="mr-2"
                                            onchange="toggleAddressField()">
                                        <span><i class="fas fa-store mr-1"></i> Store Pickup</span>
                                    </label>
                                </div>
                            </div>

                            {{-- Delivery Address --}}
                            <div id="addressField">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Address *</label>
                                <select name="delivery_address_id" id="delivery_address_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <option value="">Select customer first...</option>
                                </select>
                                @error('delivery_address_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Products --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Products</h3>

                        <div id="orderItems" class="space-y-4">
                            {{-- Items will be added here --}}
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center space-x-3">
                                <select id="productSelect"
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <option value="">Select a product...</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-price="{{ $product->current_price }}"
                                            data-original-price="{{ $product->price }}"
                                            data-on-sale="{{ $product->isOnSale() ? '1' : '0' }}"
                                            data-stock="{{ $product->quantity }}"
                                            data-vendor="{{ $product->vendor->business_name }}"
                                            data-image="{{ $product->thumbnail_url }}">
                                            {{ $product->name }} - {{ number_format($product->current_price) }} UZS
                                            @if ($product->isOnSale())
                                                <del>({{ number_format($product->price) }})</del>
                                            @endif
                                            ({{ $product->quantity }} in stock)
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" onclick="addProduct()"
                                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                                    <i class="fas fa-plus mr-2"></i> Add
                                </button>
                            </div>
                        </div>

                        @error('items')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Notes</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Customer Notes</label>
                                <textarea name="customer_notes" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                    placeholder="Notes from customer...">{{ old('customer_notes') }}</textarea>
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
                    {{-- Order Summary --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span id="subtotal" class="font-medium">0 UZS</span>
                            </div>
                            <div class="flex justify-between" id="discountRow" style="display: none;">
                                <span class="text-green-600">Discount</span>
                                <span id="discount" class="text-green-600">-0 UZS</span>
                            </div>
                            <div class="flex justify-between" id="deliveryRow">
                                <span class="text-gray-600">Delivery Fee</span>
                                <span id="deliveryFee" class="font-medium">15,000 UZS</span>
                            </div>
                            <div class="border-t pt-3 flex justify-between">
                                <span class="text-lg font-semibold">Total</span>
                                <span id="total" class="text-lg font-bold text-emerald-600">0 UZS</span>
                            </div>
                        </div>
                    </div>

                    {{-- Coupon --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Coupon</h3>

                        <div class="flex items-center flex-wrap gap-2">
                            <input type="text" name="coupon_code" id="coupon_code"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 uppercase"
                                placeholder="Enter code">
                            <button type="button" onclick="applyCoupon()"
                                class="px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200 transition w-full">
                                Apply
                            </button>
                        </div>
                        <div id="couponResult" class="mt-2 text-sm"></div>
                    </div>

                    {{-- Payment Method --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Method</h3>

                        <div class="space-y-2">
                            @foreach ($paymentMethods as $method)
                                <label
                                    class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                    <input type="radio" name="payment_method_id" value="{{ $method->id }}"
                                        {{ old('payment_method_id', $paymentMethods->first()->id) == $method->id ? 'checked' : '' }}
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
                        <a href="{{ route('admin.orders.index') }}"
                            class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-center">
                            Cancel
                        </a>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            Create Order
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        let orderItems = [];
        let currentDiscount = 0;
        const deliveryFee = 15000;

        // Load addresses when customer changes
        document.getElementById('user_id').addEventListener('change', function() {
            const userId = this.value;
            const addressSelect = document.getElementById('delivery_address_id');

            if (!userId) {
                addressSelect.innerHTML = '<option value="">Select customer first...</option>';
                return;
            }

            fetch(`/admin/users/${userId}/addresses`)
                .then(response => response.json())
                .then(data => {
                    addressSelect.innerHTML = '<option value="">Select address...</option>';
                    data.addresses.forEach(address => {
                        const option = document.createElement('option');
                        option.value = address.id;
                        option.textContent =
                            `${address.label || 'Address'}: ${address.address_line_1}, ${address.city}`;
                        if (address.is_default) {
                            option.selected = true;
                        }
                        addressSelect.appendChild(option);
                    });
                });
        });

        function toggleAddressField() {
            const type = document.querySelector('input[name="type"]:checked').value;
            const addressField = document.getElementById('addressField');
            const deliveryRow = document.getElementById('deliveryRow');

            if (type === 'pickup') {
                addressField.style.display = 'none';
                deliveryRow.style.display = 'none';
            } else {
                addressField.style.display = 'block';
                deliveryRow.style.display = 'flex';
            }

            calculateTotals();
        }

        function addProduct() {
            const select = document.getElementById('productSelect');
            const productId = select.value;

            if (!productId) {
                alert('Please select a product');
                return;
            }

            // Check if already added
            if (orderItems.find(item => item.id == productId)) {
                alert('Product already added. Update the quantity instead.');
                return;
            }

            const option = select.options[select.selectedIndex];
            const product = {
                id: productId,
                name: option.dataset.name,
                price: parseFloat(option.dataset.price),
                stock: parseInt(option.dataset.stock),
                vendor: option.dataset.vendor,
                quantity: 1
            };

            orderItems.push(product);
            renderItems();
            calculateTotals();

            // Reset select
            select.value = '';
        }

        function removeProduct(productId) {
            orderItems = orderItems.filter(item => item.id != productId);
            renderItems();
            calculateTotals();
        }

        function updateQuantity(productId, quantity) {
            const item = orderItems.find(item => item.id == productId);
            if (item) {
                const newQty = parseInt(quantity);
                if (newQty > item.stock) {
                    alert(`Only ${item.stock} items available in stock`);
                    return;
                }
                if (newQty < 1) {
                    removeProduct(productId);
                    return;
                }
                item.quantity = newQty;
                renderItems();
                calculateTotals();
            }
        }

        function renderItems() {
            const container = document.getElementById('orderItems');

            if (orderItems.length === 0) {
                container.innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-shopping-cart text-4xl mb-2"></i>
                    <p>No products added yet</p>
                </div>
            `;
                return;
            }

            container.innerHTML = orderItems.map((item, index) => `
            <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                <div class="flex-1">
                    <p class="font-medium text-gray-900">${item.name}</p>
                    <p class="text-sm text-gray-500">${item.vendor}</p>
                    <p class="text-sm text-emerald-600">${formatNumber(item.price)} UZS</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button" onclick="updateQuantity(${item.id}, ${item.quantity - 1})" 
                        class="w-8 h-8 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <input type="number" name="items[${index}][quantity]" value="${item.quantity}" min="1" max="${item.stock}"
                        onchange="updateQuantity(${item.id}, this.value)"
                        class="w-16 text-center border border-gray-300 rounded-lg py-1">
                    <button type="button" onclick="updateQuantity(${item.id}, ${item.quantity + 1})"
                        class="w-8 h-8 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                </div>
                <div class="text-right w-32">
                    <p class="font-semibold text-gray-900">${formatNumber(item.price * item.quantity)} UZS</p>
                </div>
                <button type="button" onclick="removeProduct(${item.id})" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-trash"></i>
                </button>
                <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
            </div>
        `).join('');
        }

        function calculateTotals() {
            const subtotal = orderItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const type = document.querySelector('input[name="type"]:checked').value;
            const delivery = type === 'delivery' ? deliveryFee : 0;
            const total = subtotal - currentDiscount + delivery;

            document.getElementById('subtotal').textContent = formatNumber(subtotal) + ' UZS';
            document.getElementById('deliveryFee').textContent = formatNumber(delivery) + ' UZS';
            document.getElementById('total').textContent = formatNumber(total) + ' UZS';

            if (currentDiscount > 0) {
                document.getElementById('discountRow').style.display = 'flex';
                document.getElementById('discount').textContent = '-' + formatNumber(currentDiscount) + ' UZS';
            } else {
                document.getElementById('discountRow').style.display = 'none';
            }
        }

        function applyCoupon() {
            const code = document.getElementById('coupon_code').value.trim();
            const userId = document.getElementById('user_id').value;
            const subtotal = orderItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const resultDiv = document.getElementById('couponResult');

            if (!code) {
                resultDiv.innerHTML = '<span class="text-red-500">Please enter a coupon code</span>';
                return;
            }

            if (!userId) {
                resultDiv.innerHTML = '<span class="text-red-500">Please select a customer first</span>';
                return;
            }

            if (subtotal === 0) {
                resultDiv.innerHTML = '<span class="text-red-500">Please add products first</span>';
                return;
            }

            fetch('{{ route('admin.orders.validate-coupon') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        code: code,
                        user_id: userId,
                        subtotal: subtotal
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.valid) {
                        currentDiscount = data.discount;
                        resultDiv.innerHTML = `
                    <span class="text-green-600">
                        <i class="fas fa-check-circle mr-1"></i>
                        ${data.coupon.name} - ${data.formatted_discount} off
                    </span>
                `;
                        calculateTotals();
                    } else {
                        currentDiscount = 0;
                        resultDiv.innerHTML = `<span class="text-red-500">${data.message}</span>`;
                        calculateTotals();
                    }
                })
                .catch(error => {
                    resultDiv.innerHTML = '<span class="text-red-500">Error validating coupon</span>';
                });
        }

        function formatNumber(num) {
            return new Intl.NumberFormat().format(Math.round(num));
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            toggleAddressField();
            renderItems();
            calculateTotals();
        });
    </script>
@endpush
