@extends('admin.layouts.app')

@section('title', 'Customer Details')
@section('page-title', 'Customer Details')

@section('content')

    <div class="max-w-4xl">

        {{-- Breadcrumb --}}
        <div class="mb-6">
            <a href="{{ route('admin.users.index') }}" class="text-emerald-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Customers
            </a>
        </div>

        {{-- Header Card --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center">
                        <span
                            class="text-2xl font-bold text-emerald-700">{{ strtoupper(substr($user->full_name, 0, 2)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $user->full_name }}</h2>
                        <p class="text-sm text-gray-500">Customer since {{ $user->created_at->format('M d, Y') }}</p>
                        <div class="mt-1">
                            @if ($user->is_active)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i> Active
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-ban mr-1"></i> Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.users.edit', $user) }}"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
            </div>
        </div>

        {{-- Contact Information --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Contact Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm font-medium text-gray-500">Phone</p>
                    <p class="text-gray-900 mt-1">
                        <i class="fas fa-phone text-gray-400 mr-2"></i>{{ $user->phone }}
                    </p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="text-gray-900 mt-1">
                        <i class="fas fa-envelope text-gray-400 mr-2"></i>{{ $user->email ?? 'Not provided' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">DOB</p>
                    <p class="text-gray-900 mt-1">
                        <i class="fas fa-calendar text-gray-400 mr-2"></i>{{ date("Y-m-d", strtotime($user->date_of_birth)) ?? 'Not provided' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Gender</p>
                    <p class="text-gray-900 mt-1">
                        <i class="fas fa-genderless text-gray-400 mr-2"></i>{{ $user->gender ?? 'Not provided' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Delivery Addresses --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Delivery Addresses ({{ $user->deliveryAddresses->count() }})
            </h3>

            @if ($user->deliveryAddresses->count() > 0)
                <div class="space-y-3">
                    @foreach ($user->deliveryAddresses as $address)
                        <div
                            class="border rounded-lg p-4 {{ $address->is_default ? 'bg-emerald-50 border-emerald-200' : 'border-gray-200' }}">
                            <div class="flex items-center space-x-2 mb-2">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                    <i
                                        class="fas fa-{{ $address->label === 'Home' ? 'home' : ($address->label === 'Office' ? 'building' : 'map-marker-alt') }} mr-1"></i>
                                    {{ $address->label }}
                                </span>
                                @if ($address->is_default)
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-star mr-1"></i> Default
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-900">{{ $address->address_line_1 }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $address->city }}{{ $address->state ? ', ' . $address->state : '' }}</p>
                            @if ($address->delivery_instructions)
                                <p class="mt-1 text-xs text-gray-500 italic">
                                    <i class="fas fa-info-circle mr-1"></i> "{{ $address->delivery_instructions }}"
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-map-marker-alt text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500">No delivery addresses on file</p>
                </div>
            @endif
        </div>
    </div>

@endsection
