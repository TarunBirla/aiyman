@extends('admin.layouts.app')

@section('title', 'Coupons')
@section('page-title', 'Coupons')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-emerald-100 rounded-lg">
                    <i class="fas fa-ticket-alt text-emerald-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Total</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Coupon::count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Active</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Coupon::active()->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-clock text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Scheduled</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Coupon::scheduled()->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-calendar-times text-red-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Expired</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Coupon::expired()->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" id="filterForm">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                <div class="relative flex-1 max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by code or name..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>

                <div class="flex flex-wrap gap-2">
                    <select name="status" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>

                    <select name="type" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Types</option>
                        <option value="percentage" {{ request('type') === 'percentage' ? 'selected' : '' }}>Percentage</option>
                        <option value="fixed" {{ request('type') === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                    </select>

                    @if(request()->hasAny(['search', 'status', 'type']))
                        <a href="{{ route('admin.coupons.index') }}" class="px-3 py-2 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times mr-1"></i> Clear
                        </a>
                    @endif
                </div>

                <a href="{{ route('admin.coupons.create') }}"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition whitespace-nowrap">
                    <i class="fas fa-plus mr-2"></i> Create Coupon
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Discount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valid Period</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($coupons as $coupon)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-mono font-bold text-emerald-600">{{ $coupon->code }}</p>
                                    <p class="text-sm text-gray-600">{{ $coupon->name }}</p>
                                    @if($coupon->vendor)
                                        <p class="text-xs text-gray-400">{{ $coupon->vendor->business_name }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-lg font-semibold text-gray-900">{{ $coupon->formatted_value }}</span>
                                @if($coupon->minimum_order_amount)
                                    <p class="text-xs text-gray-500">Min: {{ number_format($coupon->minimum_order_amount) }} UZS</p>
                                @endif
                                @if($coupon->maximum_discount)
                                    <p class="text-xs text-gray-500">Max: {{ number_format($coupon->maximum_discount) }} UZS</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm">
                                    <span class="font-medium">{{ $coupon->used_count }}</span>
                                    @if($coupon->usage_limit)
                                        <span class="text-gray-500">/ {{ $coupon->usage_limit }}</span>
                                    @else
                                        <span class="text-gray-400">/ ∞</span>
                                    @endif
                                </div>
                                @if($coupon->usage_limit)
                                    <div class="w-20 bg-gray-200 rounded-full h-1.5 mt-1">
                                        <div class="bg-emerald-600 h-1.5 rounded-full" 
                                            style="width: {{ min(100, ($coupon->used_count / $coupon->usage_limit) * 100) }}%"></div>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($coupon->starts_at || $coupon->expires_at)
                                    <div class="text-gray-600">
                                        @if($coupon->starts_at)
                                            <p><i class="fas fa-play text-green-500 mr-1"></i> {{ $coupon->starts_at->format('M d, Y') }}</p>
                                        @endif
                                        @if($coupon->expires_at)
                                            <p><i class="fas fa-stop text-red-500 mr-1"></i> {{ $coupon->expires_at->format('M d, Y') }}</p>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400">No limit</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-green-100 text-green-800',
                                        'inactive' => 'bg-gray-100 text-gray-800',
                                        'expired' => 'bg-red-100 text-red-800',
                                        'scheduled' => 'bg-blue-100 text-blue-800',
                                        'exhausted' => 'bg-yellow-100 text-yellow-800',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$coupon->status] }}">
                                    {{ ucfirst($coupon->status) }}
                                </span>
                                @if($coupon->is_first_order_only)
                                    <span class="ml-1 text-purple-500" title="First order only"><i class="fas fa-star"></i></span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.coupons.show', $coupon) }}"
                                        class="p-2 text-gray-400 hover:text-emerald-600 transition" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}"
                                        class="p-2 text-gray-400 hover:text-blue-600 transition" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.coupons.toggle-status', $coupon) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-yellow-600 transition"
                                            title="{{ $coupon->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="fas {{ $coupon->is_active ? 'fa-toggle-on text-green-500' : 'fa-toggle-off' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Delete this coupon?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-ticket-alt text-gray-300 text-5xl mb-4"></i>
                                    <p class="text-gray-500 text-lg">No coupons found</p>
                                    <a href="{{ route('admin.coupons.create') }}" class="mt-2 text-emerald-600 hover:underline">
                                        Create your first coupon
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($coupons->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>

@endsection