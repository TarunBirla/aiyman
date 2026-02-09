@extends('admin.layouts.app')

@section('title', 'Configure ' . $paymentMethod->name)
@section('page-title', 'Configure Payment Method')

@section('content')

    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('admin.payment-methods.index') }}" class="text-emerald-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Payment Methods
            </a>
        </div>

        {{-- Header --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex items-center">
                <div class="w-16 h-16 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mr-4">
                    <i class="fas {{ $paymentMethod->icon_class }} text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $paymentMethod->name }}</h2>
                    <p class="text-gray-500 font-mono text-sm">{{ $paymentMethod->code }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.payment-methods.update', $paymentMethod) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Basic Settings --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Settings</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Display Name *</label>
                        <input type="text" name="name" value="{{ old('name', $paymentMethod->name) }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <input type="text" name="description" value="{{ old('description', $paymentMethod->description) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                            placeholder="Short description for customers">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Customer Instructions</label>
                        <textarea name="instructions" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                            placeholder="Instructions shown to customers after selecting this payment method">{{ old('instructions', $paymentMethod->instructions) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $paymentMethod->sort_order) }}" min="0"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="flex items-center justify-between py-3 border-t">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Active</span>
                            <p class="text-xs text-gray-500">Enable this payment method for customers</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $paymentMethod->is_active) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between py-3 border-t">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Default Payment Method</span>
                            <p class="text-xs text-gray-500">Pre-select this method at checkout</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_default" value="1" {{ old('is_default', $paymentMethod->is_default) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- API Settings (for non-COD methods) --}}
            @if($paymentMethod->code !== 'cod')
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">API Configuration</h3>

                    <div class="flex items-center justify-between py-3 mb-4 border-b">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Test Mode</span>
                            <p class="text-xs text-gray-500">Use sandbox/test environment</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="test_mode" value="1" {{ old('test_mode', $paymentMethod->test_mode) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-yellow-300 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                        </label>
                    </div>

                    @if($paymentMethod->code === 'payme')
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Merchant ID</label>
                                <input type="text" name="settings[merchant_id]" 
                                    value="{{ old('settings.merchant_id', $paymentMethod->getSetting('merchant_id')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 font-mono"
                                    placeholder="Your Payme Merchant ID">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Secret Key</label>
                                <input type="password" name="settings[secret_key]" 
                                    value="{{ old('settings.secret_key', $paymentMethod->getSetting('secret_key')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 font-mono"
                                    placeholder="Your Payme Secret Key">
                            </div>
                        </div>
                    @elseif($paymentMethod->code === 'click')
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Merchant ID</label>
                                <input type="text" name="settings[merchant_id]" 
                                    value="{{ old('settings.merchant_id', $paymentMethod->getSetting('merchant_id')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 font-mono"
                                    placeholder="Your Click Merchant ID">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Service ID</label>
                                <input type="text" name="settings[service_id]" 
                                    value="{{ old('settings.service_id', $paymentMethod->getSetting('service_id')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 font-mono"
                                    placeholder="Your Click Service ID">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Secret Key</label>
                                <input type="password" name="settings[secret_key]" 
                                    value="{{ old('settings.secret_key', $paymentMethod->getSetting('secret_key')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 font-mono"
                                    placeholder="Your Click Secret Key">
                            </div>
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">No additional configuration required for this payment method.</p>
                    @endif

                    <div class="mt-4 p-4 bg-yellow-50 rounded-lg">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Keep your API keys secure. Never share them publicly.
                        </p>
                    </div>
                </div>
            @endif

            {{-- Actions --}}
            <div class="flex gap-4">
                <a href="{{ route('admin.payment-methods.index') }}"
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-center">
                    Cancel
                </a>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

@endsection