@extends('admin.layouts.app')

@section('title', 'Coupon Details')
@section('page-title', 'Coupon Details')

@section('content')

    <div class="max-w-4xl">
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('admin.coupons.index') }}" class="text-emerald-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Coupons
            </a>
            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Coupon Card --}}
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl shadow-sm p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-bold font-mono">{{ $coupon->code }}</span>
                        @php
                            $statusColors = [
                                'active' => 'bg-green-400',
                                'inactive' => 'bg-gray-400',
                                'expired' => 'bg-red-400',
                                'scheduled' => 'bg-blue-400',
                                'exhausted' => 'bg-yellow-400',
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$coupon->status] }}">
                            {{ ucfirst($coupon->status) }}
                        </span>
                    </div>
                    <p class="text-emerald-100 mb-4">{{ $coupon->name }}</p>
                    <div class="text-4xl font-bold">{{ $coupon->formatted_value }} OFF</div>
                </div>

                {{-- Details --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Coupon Details</h3>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500">Discount Type</p>
                            <p class="font-medium">{{ ucfirst($coupon->type) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Discount Value</p>
                            <p class="font-medium">{{ $coupon->formatted_value }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Minimum Order</p>
                            <p class="font-medium">{{ $coupon->minimum_order_amount ? number_format($coupon->minimum_order_amount) . ' UZS' : 'No minimum' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Maximum Discount</p>
                            <p class="font-medium">{{ $coupon->maximum_discount ? number_format($coupon->maximum_discount) . ' UZS' : 'No limit' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Start Date</p>
                            <p class="font-medium">{{ $coupon->starts_at ? $coupon->starts_at->format('M d, Y H:i') : 'Immediately' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Expiry Date</p>
                            <p class="font-medium">{{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y H:i') : 'Never' }}</p>
                        </div>
                    </div>

                    @if($coupon->description)
                        <div class="mt-6 pt-6 border-t">
                            <p class="text-sm text-gray-500 mb-2">Description</p>
                            <p class="text-gray-700">{{ $coupon->description }}</p>
                        </div>
                    @endif
                </div>

                {{-- Usage History --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Usage History</h3>

                    @if($coupon->usages->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Customer</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Order</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Discount</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($coupon->usages as $usage)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <p class="font-medium">{{ $usage->user->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $usage->user->email }}</p>
                                            </td>
                                            <td class="px-4 py-3">
                                                @if($usage->order_id)
                                                    <a href="#" class="text-emerald-600 hover:underline">#{{ $usage->order_id }}</a>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 font-medium">{{ number_format($usage->discount_amount) }} UZS</td>
                                            <td class="px-4 py-3 text-gray-500">{{ $usage->used_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No usage yet</p>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Stats --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistics</h3>

                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-500">Usage</span>
                                <span class="font-medium">{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}</span>
                            </div>
                            @if($coupon->usage_limit)
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-emerald-600 h-2 rounded-full" 
                                        style="width: {{ min(100, ($coupon->used_count / $coupon->usage_limit) * 100) }}%"></div>
                                </div>
                            @endif
                        </div>

                        <div class="flex justify-between py-2 border-t">
                            <span class="text-gray-500">Per Customer Limit</span>
                            <span class="font-medium">{{ $coupon->usage_limit_per_user }}</span>
                        </div>

                        <div class="flex justify-between py-2 border-t">
                            <span class="text-gray-500">First Order Only</span>
                            <span class="font-medium">{{ $coupon->is_first_order_only ? 'Yes' : 'No' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Restrictions --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Restrictions</h3>

                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Vendor</p>
                            <p class="font-medium">{{ $coupon->vendor?->business_name ?? 'All Vendors' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Category</p>
                            <p class="font-medium">{{ $coupon->category?->name ?? 'All Categories' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Meta --}}
                <div class="bg-gray-50 rounded-xl p-6 text-sm text-gray-500">
                    <div class="flex justify-between mb-2">
                        <span>Created</span>
                        <span>{{ $coupon->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span>Last Updated</span>
                        <span>{{ $coupon->updated_at->diffForHumans() }}</span>
                    </div>
                    @if($coupon->creator)
                        <div class="flex justify-between">
                            <span>Created By</span>
                            <span>{{ $coupon->creator->name }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection