@extends('admin.layouts.app')

@section('title', 'Edit Coupon')
@section('page-title', 'Edit Coupon')

@section('content')

    <div class="max-w-4xl">
        <div class="mb-6">
            <a href="{{ route('admin.coupons.index') }}" class="text-emerald-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Coupons
            </a>
        </div>



        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Basic Information --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Coupon Details</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Coupon Code *</label>
                            <input form="couponForm" type="text" name="code" value="{{ old('code', $coupon->code) }}"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 uppercase font-mono
                                           @error('code') border-red-500 @enderror">
                            @error('code')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Coupon Name *</label>
                            <input form="couponForm" type="text" name="name" value="{{ old('name', $coupon->name) }}"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea form="couponForm" name="description" rows="2"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('description', $coupon->description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Discount Settings --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Discount Settings</h3>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Discount Type *</label>
                                <select form="couponForm" name="type" id="discountType" onchange="toggleMaxDiscount()"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <option value="percentage"
                                        {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}>Percentage
                                    </option>
                                    <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>
                                        Fixed Amount
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Value *</label>
                                <div class="relative">
                                    <input form="couponForm" type="number" name="value"
                                        value="{{ old('value', $coupon->value) }}" step="0.01" min="0.01" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400"
                                        id="valueSuffix">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Order Amount</label>
                                <input form="couponForm" type="number" name="minimum_order_amount"
                                    value="{{ old('minimum_order_amount', $coupon->minimum_order_amount) }}" step="0.01"
                                    min="0"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div id="maxDiscountField">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Maximum Discount</label>
                                <input form="couponForm" type="number" name="maximum_discount"
                                    value="{{ old('maximum_discount', $coupon->maximum_discount) }}" step="0.01"
                                    min="0"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Usage Limits --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Usage Limits</h3>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Usage Limit</label>
                                <input form="couponForm" type="number" name="usage_limit"
                                    value="{{ old('usage_limit', $coupon->usage_limit) }}" min="1"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                    placeholder="Unlimited">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Limit Per Customer *</label>
                                <input form="couponForm" type="number" name="usage_limit_per_user"
                                    value="{{ old('usage_limit_per_user', $coupon->usage_limit_per_user) }}" min="1"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                <input form="couponForm" type="datetime-local" name="starts_at"
                                    value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                                <input form="couponForm" type="datetime-local" name="expires_at"
                                    value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Usage Stats --}}
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl shadow-sm p-6 text-white">
                    <h3 class="font-semibold mb-4">Usage Statistics</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-emerald-100">Times Used</span>
                            <span class="font-bold">{{ $coupon->used_count }}</span>
                        </div>
                        @if ($coupon->usage_limit)
                            <div class="flex justify-between">
                                <span class="text-emerald-100">Remaining</span>
                                <span class="font-bold">{{ $coupon->remaining_usage }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-emerald-100">Created</span>
                            <span>{{ $coupon->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Publish --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Publish</h3>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-2">
                            <span class="text-sm text-gray-700">Active</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input form="couponForm" type="checkbox" name="is_active" value="1"
                                    {{ old('is_active', $coupon->is_active) ? 'checked' : '' }} class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600">
                                </div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between py-2 border-t">
                            <span class="text-sm text-gray-700">First Order Only</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input form="couponForm" type="checkbox" name="is_first_order_only" value="1"
                                    {{ old('is_first_order_only', $coupon->is_first_order_only) ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600">
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Restrictions --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Restrictions</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vendor</label>
                            <select form="couponForm" name="vendor_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                <option value="">All Vendors</option>
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}"
                                        {{ old('vendor_id', $coupon->vendor_id) == $vendor->id ? 'selected' : '' }}>
                                        {{ $vendor->business_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select form="couponForm" name="category_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $coupon->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @foreach ($category->children as $child)
                                        <option value="{{ $child->id }}"
                                            {{ old('category_id', $coupon->category_id) == $child->id ? 'selected' : '' }}>
                                            &nbsp;&nbsp;└ {{ $child->name }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-3">
                    <a href="{{ route('admin.coupons.index') }}"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-center">
                        Cancel
                    </a>
                    <button form="couponForm" type="submit"
                        class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        <i class="fas fa-save mr-2"></i> Update
                    </button>
                </div>

                {{-- Delete --}}
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">

                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
                        onsubmit="return confirm('Delete this coupon?');" id="deleteForm">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-trash mr-2" form="deleteForm"></i> Delete Coupon
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" id="couponForm">
            @csrf
            @method('PUT')
        </form>

    </div>

@endsection

@push('scripts')
    <script>
        function toggleMaxDiscount() {
            const type = document.getElementById('discountType').value;
            const maxField = document.getElementById('maxDiscountField');
            const suffix = document.getElementById('valueSuffix');

            if (type === 'percentage') {
                maxField.style.display = 'block';
                suffix.textContent = '%';
            } else {
                maxField.style.display = 'none';
                suffix.textContent = 'UZS';
            }
        }

        toggleMaxDiscount();
    </script>
@endpush
