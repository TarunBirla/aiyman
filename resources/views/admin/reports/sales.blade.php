@extends('admin.layouts.app')

@section('title', 'Sales Report')
@section('page-title', 'Sales Report')

@section('content')

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $dateFrom }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $dateTo }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Group By</label>
                <select name="group_by"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="day" {{ $groupBy === 'day' ? 'selected' : '' }}>Daily</option>
                    <option value="week" {{ $groupBy === 'week' ? 'selected' : '' }}>Weekly</option>
                    <option value="month" {{ $groupBy === 'month' ? 'selected' : '' }}>Monthly</option>
                </select>
            </div>
            <button type="submit"
                class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors">
                <i class="fas fa-filter mr-2"></i> Apply Filters
            </button>
            <a href="{{ route('admin.reports.export', ['type' => 'sales', 'from' => $dateFrom, 'to' => $dateTo]) }}"
                class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                <i class="fas fa-download mr-2"></i> Export CSV
            </a>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_revenue']) }}</p>
                    <p class="text-xs text-gray-400">UZS</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-coins text-emerald-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <div class="flex items-center text-sm">
                    @if ($revenueChange >= 0)
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-green-100 text-green-700">
                            <i class="fas fa-arrow-up mr-1 text-xs"></i>{{ number_format(abs($revenueChange), 1) }}%
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-red-100 text-red-700">
                            <i class="fas fa-arrow-down mr-1 text-xs"></i>{{ number_format(abs($revenueChange), 1) }}%
                        </span>
                    @endif
                    <span class="text-gray-400 ml-2">vs previous period</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">Previous: {{ number_format($previousRevenue) }} UZS</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_orders']) }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Average Order Value</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['average_order_value']) }}
                    </p>
                    <p class="text-xs text-gray-400">UZS</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calculator text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Items Sold</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_items_sold']) }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-box text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Revenue Over Time --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue Over Time</h3>
            <div class="h-80">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        {{-- Orders Over Time --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Orders Over Time</h3>
            <div class="h-80">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Breakdown Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Orders by Status --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Orders by Status</h3>
            <div class="h-48">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-6 space-y-2">
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'confirmed' => 'bg-blue-100 text-blue-800',
                        'processing' => 'bg-indigo-100 text-indigo-800',
                        'ready' => 'bg-purple-100 text-purple-800',
                        'shipped' => 'bg-orange-100 text-orange-800',
                        'delivered' => 'bg-green-100 text-green-800',
                        'completed' => 'bg-emerald-100 text-emerald-800',
                        'cancelled' => 'bg-red-100 text-red-800',
                    ];
                @endphp
                @foreach (\App\Models\Order::STATUSES as $status => $label)
                    @if (isset($ordersByStatus[$status]) && $ordersByStatus[$status] > 0)
                        <div class="flex items-center justify-between">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $label }}
                            </span>
                            <span class="font-semibold text-gray-800">{{ number_format($ordersByStatus[$status]) }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Orders by Type --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Orders by Type</h3>
            <div class="h-48">
                <canvas id="typeChart"></canvas>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-truck text-blue-600 mr-3"></i>
                        <span class="text-gray-700">Delivery</span>
                    </div>
                    <span class="font-semibold text-gray-800">{{ number_format($ordersByType['delivery'] ?? 0) }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-store text-purple-600 mr-3"></i>
                        <span class="text-gray-700">Pickup</span>
                    </div>
                    <span class="font-semibold text-gray-800">{{ number_format($ordersByType['pickup'] ?? 0) }}</span>
                </div>
            </div>
        </div>

        {{-- Payment Methods --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Methods</h3>
            <div class="h-48">
                <canvas id="paymentChart"></canvas>
            </div>
            <div class="mt-6 space-y-2">
                @foreach ($paymentMethods as $method)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            @if ($method->payment_method_code === 'cash')
                                <i class="fas fa-money-bill-wave text-green-600 mr-3"></i>
                            @elseif(in_array($method->payment_method_code, ['payme', 'click', 'uzum']))
                                <i class="fas fa-mobile-alt text-blue-600 mr-3"></i>
                            @else
                                <i class="fas fa-credit-card text-purple-600 mr-3"></i>
                            @endif
                            <span class="text-gray-700 uppercase text-sm">{{ $method->payment_method_code }}</span>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-800">{{ number_format($method->total) }}</p>
                            <p class="text-xs text-gray-500">{{ $method->count }} orders</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartColors = {
                primary: '#10B981',
                primaryLight: 'rgba(16, 185, 129, 0.1)',
                blue: '#3B82F6',
                purple: '#8B5CF6',
                orange: '#F97316',
                yellow: '#EAB308',
                red: '#EF4444',
                indigo: '#6366F1',
                green: '#22C55E'
            };

            // Revenue Chart
            new Chart(document.getElementById('revenueChart'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($salesData->pluck('period')->toArray()) !!},
                    datasets: [{
                        label: 'Revenue (UZS)',
                        data: {!! json_encode($salesData->pluck('revenue')->toArray()) !!},
                        borderColor: chartColors.primary,
                        backgroundColor: chartColors.primaryLight,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: chartColors.primary,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });

            // Orders Chart
            new Chart(document.getElementById('ordersChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($salesData->pluck('period')->toArray()) !!},
                    datasets: [{
                        label: 'Total Orders',
                        data: {!! json_encode($salesData->pluck('total_orders')->toArray()) !!},
                        backgroundColor: chartColors.blue,
                        borderRadius: 4
                    }, {
                        label: 'Paid Orders',
                        data: {!! json_encode($salesData->pluck('paid_orders')->toArray()) !!},
                        backgroundColor: chartColors.primary,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Status Chart
            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_values(\App\Models\Order::STATUSES)) !!},
                    datasets: [{
                        data: {!! json_encode(array_map(fn($s) => $ordersByStatus[$s] ?? 0, array_keys(\App\Models\Order::STATUSES))) !!},
                        backgroundColor: [
                            chartColors.yellow, chartColors.blue, chartColors.indigo,
                            chartColors.purple,
                            chartColors.orange, chartColors.green, chartColors.primary,
                            chartColors.red
                        ]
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

            // Type Chart
            new Chart(document.getElementById('typeChart'), {
                type: 'pie',
                data: {
                    labels: ['Delivery', 'Pickup'],
                    datasets: [{
                        data: [{{ $ordersByType['delivery'] ?? 0 }},
                            {{ $ordersByType['pickup'] ?? 0 }}
                        ],
                        backgroundColor: [chartColors.blue, chartColors.purple]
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

            // Payment Chart
            new Chart(document.getElementById('paymentChart'), {
                type: 'pie',
                data: {
                    labels: {!! json_encode($paymentMethods->pluck('payment_method_code')->map(fn($c) => strtoupper($c))->toArray()) !!},
                    datasets: [{
                        data: {!! json_encode($paymentMethods->pluck('total')->toArray()) !!},
                        backgroundColor: [chartColors.primary, chartColors.blue, chartColors.orange,
                            chartColors.purple, chartColors.yellow
                        ]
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
