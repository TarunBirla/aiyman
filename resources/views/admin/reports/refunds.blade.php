@extends('admin.layouts.app')

@section('title', 'Refunds Report')
@section('page-title', 'Refunds Report')

@section('content')

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $dateFrom }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $dateTo }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
            </div>
            <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                <i class="fas fa-filter mr-2"></i> Apply
            </button>
            <a href="{{ route('admin.reports.export', ['type' => 'refunds', 'from' => $dateFrom, 'to' => $dateTo]) }}"
                class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-download mr-2"></i> Export
            </a>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Refunds</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_refunds']) }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-undo text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Amount</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ number_format($summary['total_amount']) }}</p>
                    <p class="text-xs text-gray-400">UZS</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-coins text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div
            class="bg-white rounded-xl shadow-sm p-6 {{ $summary['pending_count'] > 0 ? 'border-l-4 border-yellow-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pending</p>
                    <p
                        class="text-2xl font-bold {{ $summary['pending_count'] > 0 ? 'text-yellow-600' : 'text-gray-800' }} mt-1">
                        {{ number_format($summary['pending_count']) }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Refund Rate</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($refundRate, 1) }}%</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-percentage text-gray-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- Refunds Over Time Chart --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Refunds Over Time</h3>
            <div class="h-72">
                <canvas id="refundsChart"></canvas>
            </div>
        </div>

        {{-- By Status --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">By Status</h3>
            <div class="h-48 mb-4">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="space-y-2">
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-700',
                        'approved' => 'bg-blue-100 text-blue-700',
                        'processing' => 'bg-indigo-100 text-indigo-700',
                        'completed' => 'bg-green-100 text-green-700',
                        'rejected' => 'bg-red-100 text-red-700',
                    ];
                @endphp
                @foreach ($refundsByStatus as $status => $data)
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 text-xs rounded-full {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($status) }}
                        </span>
                        <span class="font-medium text-gray-800">{{ number_format($data->count) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- By Reason --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Refund Reasons</h3>
            <div class="space-y-3">
                @forelse($refundsByReason as $reason)
                    @php
                        $percentage =
                            $summary['total_refunds'] > 0 ? ($reason->count / $summary['total_refunds']) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $reason->reason)) }}</span>
                            <span class="font-medium text-gray-800">{{ $reason->count }}
                                ({{ number_format($percentage, 1) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No refund reasons data</p>
                @endforelse
            </div>
        </div>

        {{-- Recent Refunds --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Refunds</h3>
            <div class="space-y-3">
                @forelse($recentRefunds as $refund)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-800">{{ $refund->refund_number }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $refund->order?->order_number ?? 'N/A' }} •
                                {{ $refund->created_at->format('M d, H:i') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-red-600">{{ number_format($refund->amount) }}</p>
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $statusColors[$refund->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($refund->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No recent refunds</p>
                @endforelse
            </div>
            @if ($recentRefunds->isNotEmpty())
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.orders.refunds.index') }}"
                        class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                        View All Refunds <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            @endif
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Refunds Over Time
            new Chart(document.getElementById('refundsChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($refundsData->pluck('date')->toArray()) !!},
                    datasets: [{
                        label: 'Refunds',
                        data: {!! json_encode($refundsData->pluck('count')->toArray()) !!},
                        backgroundColor: '#EF4444',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // Status Chart
            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($refundsByStatus->keys()->map(fn($s) => ucfirst($s))->toArray()) !!},
                    datasets: [{
                        data: {!! json_encode($refundsByStatus->pluck('count')->toArray()) !!},
                        backgroundColor: ['#EAB308', '#3B82F6', '#6366F1', '#22C55E', '#EF4444']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
@endpush
