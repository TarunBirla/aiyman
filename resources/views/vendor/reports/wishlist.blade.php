@extends('vendor.layouts.app')

@section('title', 'Wishlist Report')
@section('page-title', 'Wishlist Report')

@section('content')
    <div class="space-y-6">

        {{-- Date Filter --}}
        <div class="bg-white rounded-xl shadow-sm p-4">
            <form method="GET" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
                    <input type="date" name="from" value="{{ $dateFrom }}"
                        class="rounded-lg border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
                    <input type="date" name="to" value="{{ $dateTo }}"
                        class="rounded-lg border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <button type="submit"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition">
                    Apply Filter
                </button>
                <a href="{{ route('vendor.reports.wishlist') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium transition">
                    Reset
                </a>
                <a href="{{ route('vendor.reports.export', ['type' => 'wishlist', 'from' => $dateFrom, 'to' => $dateTo]) }}"
                    class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-download mr-2"></i> Export
                </a>
            </form>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Wishlists</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($summary['total_wishlists']) }}
                        </p>
                        @if ($wishlistChange != 0)
                            <p class="text-sm mt-1 {{ $wishlistChange > 0 ? 'text-green-600' : 'text-red-600' }}">
                                <i class="fas fa-arrow-{{ $wishlistChange > 0 ? 'up' : 'down' }} mr-1"></i>
                                {{ abs($wishlistChange) }}% vs previous period
                            </p>
                        @endif
                    </div>
                    <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-heart text-pink-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Unique Products</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($summary['unique_products']) }}
                        </p>
                        <p class="text-sm text-gray-400 mt-1">wishlisted in period</p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-box text-emerald-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Unique Users</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($summary['unique_users']) }}</p>
                        <p class="text-sm text-gray-400 mt-1">interested customers</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">All-Time Wishlists</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($allTimeWishlists) }}</p>
                        <p class="text-sm text-gray-400 mt-1">total saves</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Wishlist Trend Chart --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Wishlist Trend</h3>
            @if ($wishlistData->count() > 0)
                <div class="h-64">
                    <canvas id="wishlistChart"></canvas>
                </div>
            @else
                <div class="h-64 flex items-center justify-center text-gray-400">
                    <div class="text-center">
                        <i class="fas fa-chart-area text-4xl mb-2"></i>
                        <p>No wishlist data for this period</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Most Wishlisted Products --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-800">Most Wishlisted Products</h3>
                </div>
                @if ($topWishlistedProducts->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach ($topWishlistedProducts as $index => $item)
                            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="w-6 h-6 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-xs font-medium">
                                        {{ $index + 1 }}
                                    </span>
                                    <div>
                                        <a href="{{ route('vendor.products.edit', $item->product) }}"
                                            class="text-sm font-medium text-gray-900 hover:text-emerald-600">
                                            {{ Str::limit($item->product->name, 35) }}
                                        </a>
                                        <p class="text-xs text-gray-500">
                                            {{ number_format($item->product->price) }} UZS
                                            • Stock: {{ $item->product->quantity }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-sm font-medium bg-pink-100 text-pink-700">
                                    <i class="fas fa-heart text-xs"></i>
                                    {{ $item->wishlist_count }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-12 text-center text-gray-400">
                        <i class="fas fa-heart text-3xl mb-2"></i>
                        <p>No wishlisted products in this period</p>
                    </div>
                @endif
            </div>

            {{-- High Demand, Low Stock Alert --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">High Demand, Low Stock</h3>
                    @if ($highDemandLowStock->count() > 0)
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-full">
                            Action Needed
                        </span>
                    @endif
                </div>
                @if ($highDemandLowStock->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach ($highDemandLowStock as $item)
                            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center">
                                        <i class="fas fa-exclamation text-yellow-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <a href="{{ route('vendor.products.edit', $item->product) }}"
                                            class="text-sm font-medium text-gray-900 hover:text-emerald-600">
                                            {{ Str::limit($item->product->name, 30) }}
                                        </a>
                                        <p class="text-xs text-red-500 font-medium">
                                            Only {{ $item->product->quantity }} left in stock
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-sm font-medium bg-pink-100 text-pink-700">
                                        <i class="fas fa-heart text-xs"></i>
                                        {{ $item->wishlist_count }}
                                    </span>
                                    <p class="text-xs text-gray-400 mt-1">waiting</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-12 text-center text-gray-400">
                        <i class="fas fa-check-circle text-3xl mb-2 text-green-400"></i>
                        <p>No stock alerts for wishlisted items</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Recent Wishlist Activity --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-semibold text-gray-800">Recent Wishlist Activity</h3>
            </div>
            @if ($recentWishlists->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Price</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($recentWishlists as $wishlist)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $wishlist->created_at->format('M d, Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('vendor.products.edit', $wishlist->product) }}"
                                            class="text-sm font-medium text-gray-900 hover:text-emerald-600">
                                            {{ Str::limit($wishlist->product->name, 40) }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $wishlist->user->full_name ?? 'Guest' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900 text-right">
                                        {{ number_format($wishlist->product->price) }} UZS
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-12 text-center text-gray-400">
                    <i class="fas fa-heart text-3xl mb-2"></i>
                    <p>No recent wishlist activity</p>
                </div>
            @endif
        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if ($wishlistData->count() > 0)
                const ctx = document.getElementById('wishlistChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($wishlistData->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))) !!},
                        datasets: [{
                            label: 'Wishlists',
                            data: {!! json_encode($wishlistData->pluck('count')) !!},
                            borderColor: '#EC4899',
                            backgroundColor: 'rgba(236, 72, 153, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.3,
                            pointBackgroundColor: '#EC4899',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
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
                                    stepSize: 1,
                                    callback: function(value) {
                                        if (Number.isInteger(value)) {
                                            return value;
                                        }
                                    }
                                }
                            }
                        }
                    }
                });
            @endif
        });
    </script>
@endpush
