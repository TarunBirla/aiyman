@extends('admin.layouts.app')

@section('title', 'Refunds')
@section('page-title', 'Refunds')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-gray-100 rounded-lg">
                    <i class="fas fa-undo text-gray-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Total</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Refund::count() }}</p>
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
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Refund::ofStatus('pending')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-check text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Approved</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Refund::ofStatus('approved')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-double text-green-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Completed</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Refund::ofStatus('completed')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-times text-red-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Rejected</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Refund::ofStatus('rejected')->count() }}</p>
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
                        placeholder="Search refund #, order #, customer..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>

                <div class="flex flex-wrap gap-2">
                    <select name="status" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Status</option>
                        @foreach (\App\Models\Refund::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.orders.refunds.index') }}"
                            class="px-3 py-2 text-gray-500 hover:text-gray-700">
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Refund</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($refunds as $refund)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $refund->refund_number }}</p>
                                    <p class="text-sm text-gray-500">{{ $refund->created_at->format('M d, Y H:i') }}</p>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $refund->type === 'full' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $refund->type_label }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.orders.show', $refund->order) }}"
                                    class="text-emerald-600 hover:underline font-medium">
                                    {{ $refund->order->order_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $refund->user->full_name }}</p>
                                <p class="text-sm text-gray-500">{{ $refund->user->phone }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="font-semibold text-gray-900">{{ number_format($refund->amount) }} UZS</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-900">{{ $refund->reason_label }}</p>
                                @if ($refund->reason_details)
                                    <p class="text-sm text-gray-500 truncate max-w-xs"
                                        title="{{ $refund->reason_details }}">
                                        {{ $refund->reason_details }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-blue-100 text-blue-800',
                                        'processing' => 'bg-indigo-100 text-indigo-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$refund->status] }}">
                                    {{ $refund->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('admin.orders.refunds.show', $refund) }}"
                                    class="p-2 text-gray-400 hover:text-emerald-600 transition" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-undo text-gray-300 text-5xl mb-4"></i>
                                    <p class="text-gray-500 text-lg">No refunds found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($refunds->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $refunds->links() }}
            </div>
        @endif
    </div>

@endsection
