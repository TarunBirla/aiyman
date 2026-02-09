@extends('vendor.layouts.auth')

@section('title', 'Vendor Registration')
@section('subtitle', 'Create your vendor account')

@section('content')

    <form method="POST" action="{{ route('vendor.register') }}">
        @csrf
        
        {{-- Business Name --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Business Name *</label>
            <input type="text" name="business_name" value="{{ old('business_name') }}" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                          @error('business_name') border-red-500 @enderror"
                   placeholder="Your Business Name">
            @error('business_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                          @error('email') border-red-500 @enderror"
                   placeholder="vendor@example.com">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        {{-- Phone --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                          @error('phone') border-red-500 @enderror"
                   placeholder="+63 912 345 6789">
            @error('phone')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        {{-- Address --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Business Address *</label>
            <textarea name="address" rows="2" required
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                             @error('address') border-red-500 @enderror"
                      placeholder="Street address">{{ old('address') }}</textarea>
            @error('address')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        {{-- City, Province, Postal --}}
        <div class="grid grid-cols-3 gap-3 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                <input type="text" name="city" value="{{ old('city') }}" required
                       class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Province *</label>
                <input type="text" name="province" value="{{ old('province') }}" required
                       class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Postal *</label>
                <input type="text" name="postal_code" value="{{ old('postal_code') }}" required
                       class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>
        </div>
        
        {{-- Password --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                          @error('password') border-red-500 @enderror"
                   placeholder="Min. 8 characters">
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        {{-- Confirm Password --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
            <input type="password" name="password_confirmation" required
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                   placeholder="Confirm your password">
        </div>
        
        {{-- Terms --}}
        <div class="mb-6">
            <label class="flex items-start">
                <input type="checkbox" name="terms" required 
                       class="w-4 h-4 mt-1 text-emerald-600 rounded border-gray-300 focus:ring-emerald-500
                              @error('terms') border-red-500 @enderror">
                <span class="ml-2 text-sm text-gray-600">
                    I agree to the <a href="#" class="text-emerald-600 hover:underline">Terms of Service</a> 
                    and <a href="#" class="text-emerald-600 hover:underline">Vendor Agreement</a>
                </span>
            </label>
            @error('terms')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        {{-- Submit --}}
        <button type="submit" 
                class="w-full py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition">
            Create Account
        </button>
    </form>
    
    {{-- Login Link --}}
    <div class="mt-6 text-center">
        <p class="text-gray-600">
            Already have an account?
            <a href="{{ route('vendor.login') }}" class="text-emerald-600 font-medium hover:underline">
                Sign In
            </a>
        </p>
    </div>

@endsection