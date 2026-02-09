@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-gray-100 rounded-lg">
                    <i class="fas fa-shopping-bag text-gray-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Total</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Order::count() }}</p>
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
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Order::ofStatus('pending')->count() }}</p>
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
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Order::ofStatus('processing')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Completed</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Order::ofStatus('completed')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-hand-holding-usd text-purple-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Refunds</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Refund::pending()->count() }}</p>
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
                        @foreach (\App\Models\Order::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="payment_status" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Payments</option>
                        @foreach (\App\Models\Order::PAYMENT_STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('payment_status') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="type" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Types</option>
                        @foreach (\App\Models\Order::TYPES as $key => $label)
                            <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">

                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">

                    @if (request()->hasAny(['search', 'status', 'payment_status', 'type', 'from_date', 'to_date']))
                        <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times mr-1"></i> Clear
                        </a>
                    @endif
                </div>

                <a href="{{ route('admin.orders.create') }}"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition whitespace-nowrap">
                    <i class="fas fa-plus mr-2"></i> Create Order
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $order->order_number }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</p>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $order->type === 'pickup' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                        <i class="fas {{ $order->type === 'pickup' ? 'fa-store' : 'fa-truck' }} mr-1"></i>
                                        {{ $order->type_label }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $order->user->full_name }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->user->phone }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm">
                                    <span class="font-medium">{{ $order->items_count }}</span> items
                                    @if ($order->vendors_count > 1)
                                        <p class="text-gray-500">{{ $order->vendors_count }} vendors</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="font-semibold text-gray-900">{{ number_format($order->total_amount) }} UZS</p>
                                @if ($order->discount_amount > 0)
                                    <p class="text-xs text-green-600">-{{ number_format($order->discount_amount) }}
                                        discount</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $paymentColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'paid' => 'bg-green-100 text-green-800',
                                        'failed' => 'bg-red-100 text-red-800',
                                        'refunded' => 'bg-purple-100 text-purple-800',
                                        'partially_refunded' => 'bg-orange-100 text-orange-800',
                                    ];
                                @endphp
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $paymentColors[$order->payment_status] }}">
                                    {{ $order->payment_status_label }}
                                </span>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 uppercase">
                                    {{  $order->payment_method_code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'confirmed' => 'bg-blue-100 text-blue-800',
                                        'processing' => 'bg-indigo-100 text-indigo-800',
                                        'ready' => 'bg-purple-100 text-purple-800',
                                        'out_for_delivery' => 'bg-orange-100 text-orange-800',
                                        'delivered' => 'bg-green-100 text-green-800',
                                        'completed' => 'bg-emerald-100 text-emerald-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order->status] }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        class="p-2 text-gray-400 hover:text-emerald-600 transition" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if ($order->canBeEdited())
                                        <a href="{{ route('admin.orders.edit', $order) }}"
                                            class="p-2 text-gray-400 hover:text-blue-600 transition" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-shopping-bag text-gray-300 text-5xl mb-4"></i>
                                    <p class="text-gray-500 text-lg">No orders found</p>
                                    <a href="{{ route('admin.orders.create') }}"
                                        class="mt-2 text-emerald-600 hover:underline">
                                        Create your first order
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

@endsection
