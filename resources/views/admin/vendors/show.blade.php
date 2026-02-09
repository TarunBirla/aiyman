@extends('admin.layouts.app')

@section('title', $vendor->business_name)
@section('page-title', 'Vendor Details')

@section('content')

    {{-- Breadcrumb --}}
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.vendors.index') }}" class="text-emerald-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Vendors
        </a>
        <div class="flex gap-2">
            <a href="{{ route('admin.vendors.edit', $vendor) }}"
                class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column - Main Info --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Business Info Card --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-start gap-4">
                    <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->business_name }}"
                        class="w-20 h-20 rounded-xl object-cover">
                    <div class="flex-1">
                        <div class="flex items-center gap-3">
                            <h2 class="text-2xl font-bold text-gray-900">{{ $vendor->business_name }}</h2>
                            {!! $vendor->status_badge !!}
                        </div>
                        <p class="text-gray-500 mt-1">{{ $vendor->slug }}</p>
                        @if ($vendor->description)
                            <p class="text-gray-600 mt-3">{{ $vendor->description }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Contact & Address --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Contact & Address</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium text-gray-900">{{ $vendor->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="font-medium text-gray-900">{{ $vendor->phone }}</p>
                    </div>
                    @if ($vendor->website)
                        <div>
                            <p class="text-sm text-gray-500">Website</p>
                            <a href="{{ $vendor->website }}" target="_blank"
                                class="font-medium text-emerald-600 hover:underline">
                                {{ $vendor->website }}
                            </a>
                        </div>
                    @endif
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">Address</p>
                        <p class="font-medium text-gray-900">
                            {{ $vendor->address }}<br>
                            {{ $vendor->city }}, {{ $vendor->province }} {{ $vendor->postal_code }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Delivery Time Slots --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Delivery Time Slots</h3>
                    <div class="flex items-center gap-3 text-sm">
                        <span class="text-gray-500">
                            <span class="font-medium text-gray-900">{{ $deliverySlotStats['active'] }}</span> active slots
                        </span>
                        <span class="text-gray-300">|</span>
                        <span class="text-gray-500">
                            <span class="font-medium text-gray-900">{{ $deliverySlotStats['days_covered'] }}/7</span> days
                        </span>
                    </div>
                </div>

                @if ($deliverySlotStats['total'] === 0)
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500">No delivery time slots configured</p>
                        <p class="text-sm text-gray-400 mt-1">This vendor hasn't set up any delivery time slots yet.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach ($slotsByDay as $dayNum => $dayData)
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                <div
                                    class="px-3 py-2 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                                    <span class="font-medium text-gray-700">{{ $dayData['day'] }}</span>
                                    @if ($dayData['slots']->where('is_active', true)->count() > 0)
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">
                                            {{ $dayData['slots']->where('is_active', true)->count() }}
                                            slot{{ $dayData['slots']->where('is_active', true)->count() > 1 ? 's' : '' }}
                                        </span>
                                    @else
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">
                                            No slots
                                        </span>
                                    @endif
                                </div>
                                <div class="p-3">
                                    @if ($dayData['slots']->isEmpty())
                                        <p class="text-sm text-gray-400 text-center py-2">—</p>
                                    @else
                                        <div class="space-y-2">
                                            @foreach ($dayData['slots'] as $slot)
                                                <div
                                                    class="flex items-center justify-between text-sm {{ !$slot->is_active ? 'opacity-50' : '' }}">
                                                    <div class="flex items-center">
                                                        <span
                                                            class="w-2 h-2 rounded-full {{ $slot->is_active ? 'bg-green-500' : 'bg-gray-400' }} mr-2"></span>
                                                        <span class="text-gray-700">{{ $slot->time_range }}</span>
                                                    </div>
                                                    @if ($slot->max_orders)
                                                        <span class="text-xs text-gray-500" title="Max orders per slot">
                                                            <i
                                                                class="fas fa-users text-gray-400 mr-1"></i>{{ $slot->max_orders }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Legend --}}
                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-4 text-xs text-gray-500">
                        <div class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-green-500 mr-1.5"></span>
                            Active
                        </div>
                        <div class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-gray-400 mr-1.5"></span>
                            Inactive
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-users text-gray-400 mr-1"></i>
                            Max orders limit
                        </div>
                    </div>
                @endif
            </div>

            {{-- Rejection Reason (if rejected) --}}
            @if ($vendor->status === 'rejected' && $vendor->rejection_reason)
                <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-red-800 mb-2">Rejection Reason</h3>
                    <p class="text-red-700">{{ $vendor->rejection_reason }}</p>
                </div>
            @endif
        </div>

        {{-- Right Column - Stats & Quick Actions --}}
        <div class="space-y-6">

            {{-- Quick Stats --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Information</h3>

                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Commission Rate</span>
                        <span class="font-semibold text-gray-900">{{ $vendor->commission_rate }}%</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Registered</span>
                        <span class="font-medium text-gray-900">{{ $vendor->created_at->format('M d, Y') }}</span>
                    </div>
                    @if ($vendor->approved_at)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Approved</span>
                            <span class="font-medium text-gray-900">{{ $vendor->approved_at->format('M d, Y') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-500">Featured</span>
                        <span class="font-medium {{ $vendor->is_featured ? 'text-green-600' : 'text-gray-500' }}">
                            {{ $vendor->is_featured ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Delivery Slots Summary --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Delivery Schedule</h3>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Total Slots</span>
                        <span class="font-medium text-gray-900">{{ $deliverySlotStats['total'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Active Slots</span>
                        <span
                            class="font-medium {{ $deliverySlotStats['active'] > 0 ? 'text-green-600' : 'text-gray-500' }}">
                            {{ $deliverySlotStats['active'] }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Days Covered</span>
                        <span class="font-medium text-gray-900">{{ $deliverySlotStats['days_covered'] }} / 7</span>
                    </div>
                </div>

                {{-- Visual day coverage --}}
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 mb-2">Weekly Coverage</p>
                    <div class="flex gap-1">
                        @foreach ($slotsByDay as $dayNum => $dayData)
                            @php
                                $hasActiveSlots = $dayData['slots']->where('is_active', true)->count() > 0;
                            @endphp
                            <div class="flex-1 h-8 rounded {{ $hasActiveSlots ? 'bg-emerald-500' : 'bg-gray-200' }} flex items-center justify-center"
                                title="{{ $dayData['day'] }}: {{ $hasActiveSlots ? $dayData['slots']->where('is_active', true)->count() . ' slot(s)' : 'No slots' }}">
                                <span class="text-xs font-medium {{ $hasActiveSlots ? 'text-white' : 'text-gray-500' }}">
                                    {{ $dayData['day_short'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>

                <form action="{{ route('admin.vendors.status', $vendor) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    @if ($vendor->status !== 'approved')
                        <button type="submit" name="status" value="approved"
                            class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-check mr-2"></i> Approve Vendor
                        </button>
                    @endif

                    @if ($vendor->status !== 'suspended' && $vendor->status === 'approved')
                        <button type="submit" name="status" value="suspended"
                            class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-ban mr-2"></i> Suspend Vendor
                        </button>
                    @endif

                    @if ($vendor->status !== 'rejected')
                        <button type="button" onclick="showRejectModal()"
                            class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-times mr-2"></i> Reject Vendor
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div id="reject-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Reject Vendor</h3>
            <form action="{{ route('admin.vendors.status', $vendor) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="rejected">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason for rejection *</label>
                    <textarea name="rejection_reason" rows="3" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                        placeholder="Please provide a reason for rejection..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="hideRejectModal()"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Reject
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function showRejectModal() {
            document.getElementById('reject-modal').classList.remove('hidden');
            document.getElementById('reject-modal').classList.add('flex');
        }

        function hideRejectModal() {
            document.getElementById('reject-modal').classList.add('hidden');
            document.getElementById('reject-modal').classList.remove('flex');
        }

        // Close modal when clicking outside
        document.getElementById('reject-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideRejectModal();
            }
        });
    </script>
@endpush
