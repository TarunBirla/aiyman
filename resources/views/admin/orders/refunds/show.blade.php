@extends('admin.layouts.app')

@section('title', 'Refund ' . $refund->refund_number)
@section('page-title', 'Refund Details')

@section('content')

    <div class="max-w-4xl mx-auto">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $refund->refund_number }}</h2>
                <p class="text-gray-500">Created {{ $refund->created_at->format('M d, Y \a\t H:i') }}</p>
            </div>
            <a href="{{ route('admin.orders.refunds.index') }}"
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Status & Actions --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Status</h3>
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
                            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium {{ $statusColors[$refund->status] }}">
                            {{ $refund->status_label }}
                        </span>
                    </div>

                    @if ($refund->isPending())
                        <div class="flex space-x-3">
                            <form action="{{ route('admin.orders.refunds.approve', $refund) }}" method="POST"
                                class="flex-1">
                                @csrf
                                <button type="submit"
                                    class="w-full px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                                    <i class="fas fa-check mr-2"></i> Approve
                                </button>
                            </form>
                            <button onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                                class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                <i class="fas fa-times mr-2"></i> Reject
                            </button>
                        </div>
                    @endif

                    @if (in_array($refund->status, ['approved', 'processing']))
                        <button onclick="document.getElementById('completeModal').classList.remove('hidden')"
                            class="w-full px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-check-double mr-2"></i> Complete Refund
                        </button>
                    @endif

                    @if ($refund->status === 'rejected')
                        <div class="p-4 bg-red-50 rounded-lg">
                            <p class="text-red-800 font-medium">Rejection Reason:</p>
                            <p class="text-red-700">{{ $refund->rejection_reason }}</p>
                        </div>
                    @endif

                    @if ($refund->status === 'completed')
                        <div class="p-4 bg-green-50 rounded-lg space-y-2">
                            <p><strong>Refund Method:</strong>
                                {{ \App\Models\Refund::REFUND_METHODS[$refund->refund_method] ?? $refund->refund_method }}
                            </p>
                            @if ($refund->refund_reference)
                                <p><strong>Reference:</strong> {{ $refund->refund_reference }}</p>
                            @endif
                            <p><strong>Completed:</strong> {{ $refund->completed_at->format('M d, Y H:i') }}</p>
                        </div>
                    @endif
                </div>

                {{-- Refund Items --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Refund Items</h3>

                    <div class="space-y-4">
                        @foreach ($refund->items as $item)
                            <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $item->orderItem->product_name }}</p>
                                    <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">{{ number_format($item->amount) }} UZS</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t mt-4 pt-4 flex justify-between">
                        <span class="text-lg font-semibold">Total Refund</span>
                        <span class="text-lg font-bold text-emerald-600">{{ number_format($refund->amount) }} UZS</span>
                    </div>
                </div>

                {{-- Reason --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Refund Reason</h3>

                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Reason</p>
                            <p class="font-medium text-gray-900">{{ $refund->reason_label }}</p>
                        </div>
                        @if ($refund->reason_details)
                            <div>
                                <p class="text-sm text-gray-500">Details</p>
                                <p class="text-gray-700">{{ $refund->reason_details }}</p>
                            </div>
                        @endif
                        @if ($refund->admin_notes)
                            <div>
                                <p class="text-sm text-gray-500">Admin Notes</p>
                                <p class="text-gray-700">{{ $refund->admin_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Order Info --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Order</h3>

                    <div class="space-y-3">
                        <div>
                            <a href="{{ route('admin.orders.show', $refund->order) }}"
                                class="text-emerald-600 hover:underline font-medium">
                                {{ $refund->order->order_number }}
                            </a>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Order Total</span>
                            <span class="font-medium">{{ number_format($refund->order->total_amount) }} UZS</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Total Refunded</span>
                            <span class="font-medium text-purple-600">{{ number_format($refund->order->total_refunded) }}
                                UZS</span>
                        </div>
                    </div>
                </div>

                {{-- Customer --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer</h3>

                    <div class="space-y-2">
                        <p class="font-medium text-gray-900">{{ $refund->user->full_name }}</p>
                        <p class="text-gray-600"><i class="fas fa-phone mr-2"></i>{{ $refund->user->phone }}</p>
                        @if ($refund->user->email)
                            <p class="text-gray-600"><i class="fas fa-envelope mr-2"></i>{{ $refund->user->email }}</p>
                        @endif
                    </div>
                </div>

                {{-- Processing Info --}}
                @if ($refund->processor)
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Processed By</h3>

                        <div class="space-y-2">
                            <p class="font-medium text-gray-900">{{ $refund->processor->name }}</p>
                            <p class="text-sm text-gray-500">{{ $refund->processed_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Reject Refund</h3>
            <form action="{{ route('admin.orders.refunds.reject', $refund) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason</label>
                    <textarea name="rejection_reason" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"
                        placeholder="Enter reason for rejection..."></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Reject
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Complete Modal --}}
    <div id="completeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Complete Refund</h3>
            <form action="{{ route('admin.orders.refunds.complete', $refund) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Refund Method</label>
                    <select name="refund_method" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        @foreach (\App\Models\Refund::REFUND_METHODS as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reference Number (optional)</label>
                    <input type="text" name="refund_reference"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                        placeholder="Transaction reference...">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('completeModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                        Complete Refund
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
