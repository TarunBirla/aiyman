@extends('vendor.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')

    @php
        $vendor = auth('vendor')->user();
        $stats = app(App\Http\Controllers\Vendor\VendorOrderController::class)->getStats();
    @endphp

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-gray-100 rounded-lg">
                    <i class="fas fa-shopping-bag text-gray-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Total Orders</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['total_orders'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Pending</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['pending_orders'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-spinner text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Processing</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['processing_orders'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-store text-purple-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Ready Pickup</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['ready_for_pickup'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-undo text-red-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Refund Requests</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['pending_refunds'] }}</p>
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
                        placeholder="Search order #, customer..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>

                <div class="flex flex-wrap gap-2">
                    <select name="status" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Status</option>
                        @foreach (\App\Models\OrderVendorGroup::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="type" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Types</option>
                        <option value="delivery" {{ request('type') === 'delivery' ? 'selected' : '' }}>Delivery</option>
                        <option value="pickup" {{ request('type') === 'pickup' ? 'selected' : '' }}>Pickup</option>
                    </select>

                    <select name="pickup_status" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Pickup Status</option>
                        @foreach (\App\Models\OrderVendorGroup::PICKUP_STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('pickup_status') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">

                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">

                    @if (request()->hasAny(['search', 'status', 'type', 'pickup_status', 'from_date', 'to_date']))
                        <a href="{{ route('vendor.orders.index') }}" class="px-3 py-2 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times mr-1"></i> Clear
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Your Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pickup</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($vendorGroups as $group)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $group->order->order_number }}</p>
                                    <p class="text-sm text-gray-500">{{ $group->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $group->order->user->full_name }}</p>
                                    <p class="text-sm text-gray-500">{{ $group->order->user->phone }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $group->order->type === 'pickup' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    <i
                                        class="fas {{ $group->order->type === 'pickup' ? 'fa-store' : 'fa-truck' }} mr-1"></i>
                                    {{ $group->order->type_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="font-semibold text-gray-900">{{ number_format($group->subtotal) }} UZS</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'confirmed' => 'bg-blue-100 text-blue-800',
                                        'processing' => 'bg-indigo-100 text-indigo-800',
                                        'ready' => 'bg-purple-100 text-purple-800',
                                        'shipped' => 'bg-orange-100 text-orange-800',
                                        'delivered' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$group->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $group->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($group->order->isPickup() && $group->pickup_status)
                                    @php
                                        $pickupColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'ready_for_pickup' => 'bg-blue-100 text-blue-800',
                                            'picked_up' => 'bg-green-100 text-green-800',
                                        ];
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pickupColors[$group->pickup_status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $group->pickup_status_label }}
                                    </span>
                                    @if ($group->pickup_code)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 }}">
                                            {{ $group->pickup_code }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('vendor.orders.show', $group->order) }}"
                                    class="p-2 text-gray-400 hover:text-emerald-600 transition" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-shopping-bag text-gray-300 text-5xl mb-4"></i>
                                    <p class="text-gray-500 text-lg">No orders found</p>
                                    <p class="text-gray-400 text-sm">Orders containing your products will appear here</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($vendorGroups->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $vendorGroups->links() }}
            </div>
        @endif
    </div>

@endsection
