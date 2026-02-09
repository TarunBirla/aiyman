@extends('vendor.layouts.auth')

@section('title', 'Forgot Password')
@section('subtitle', 'Reset your password')

@section('content')

    @if(session('status'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('status') }}
        </div>
    @endif

    <p class="text-gray-600 text-sm mb-6">
        Enter your email address and we'll send you a link to reset your password.
    </p>

    <form method="POST" action="{{ route('vendor.password.email') }}">
        @csrf
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                          @error('email') border-red-500 @enderror"
                   placeholder="vendor@example.com">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <button type="submit" 
                class="w-full py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition">
            Send Reset Link
        </button>
    </form>
    
    <div class="mt-6 text-center">
        <a href="{{ route('vendor.login') }}" class="text-emerald-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Login
        </a>
    </div>

@endsection