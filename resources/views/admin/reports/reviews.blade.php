@extends('admin.layouts.app')

@section('title', 'Reviews Report')
@section('page-title', 'Reviews Report')

@section('content')

    {{-- Date Filter --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $dateFrom }}"
                    class="rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $dateTo }}"
                    class="rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Vendor</label>
                <select name="vendor_id"
                    class="rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Vendors</option>
                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ $vendorId == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->business_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors">
                <i class="fas fa-filter mr-2"></i>Apply Filter
            </button>
            <a href="{{ route('admin.reports.reviews') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                <i class="fas fa-times mr-2"></i>Reset
            </a>
            <a href="{{ route('admin.reports.export', ['type' => 'reviews', 'from' => $dateFrom, 'to' => $dateTo]) }}"
                class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors ml-auto">
                <i class="fas fa-download mr-2"></i>Export CSV
            </a>
        </form>
    </div>

    {{-- Summary Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Total Reviews</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_reviews']) }}</p>
            @if ($reviewCountChange != 0)
                <p class="text-xs mt-1 {{ $reviewCountChange > 0 ? 'text-green-600' : 'text-red-600' }}">
                    <i class="fas fa-{{ $reviewCountChange > 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                    {{ abs(round($reviewCountChange, 1)) }}% vs prev period
                </p>
            @endif
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Average Rating</p>
            <div class="flex items-center mt-1">
                <p class="text-2xl font-bold text-yellow-600">{{ number_format($summary['average_rating'], 1) }}</p>
                <i class="fas fa-star text-yellow-400 ml-1"></i>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Approved</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ number_format($summary['approved_reviews']) }}</p>
        </div>
        <div
            class="bg-white rounded-xl shadow-sm p-4 {{ $summary['pending_reviews'] > 0 ? 'border-l-4 border-yellow-500' : '' }}">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Pending</p>
            <p class="text-2xl font-bold text-yellow-600 mt-1">{{ number_format($summary['pending_reviews']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Rejected</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ number_format($summary['rejected_reviews']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Verified Purchases</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ number_format($summary['verified_purchases']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">With Photos</p>
            <p class="text-2xl font-bold text-purple-600 mt-1">{{ number_format($summary['with_photos']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Vendor Responses</p>
            <p class="text-2xl font-bold text-indigo-600 mt-1">{{ number_format($summary['with_vendor_response']) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- Rating Distribution --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Rating Distribution</h3>
            <div class="space-y-3">
                @foreach ($ratingDistribution as $rating => $count)
                    <div class="flex items-center">
                        <span class="w-8 text-sm font-medium text-gray-600">{{ $rating }} <i
                                class="fas fa-star text-yellow-400 text-xs"></i></span>
                        <div class="flex-1 mx-3 bg-gray-200 rounded-full h-4 overflow-hidden">
                            <div class="h-full rounded-full {{ $rating >= 4 ? 'bg-green-500' : ($rating >= 3 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                style="width: {{ $ratingPercentages[$rating] }}%"></div>
                        </div>
                        <span class="w-16 text-sm text-gray-600 text-right">{{ number_format($count) }}
                            ({{ $ratingPercentages[$rating] }}%)
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Reviews by Status --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Reviews by Status</h3>
            <div class="space-y-4">
                @php
                    $statusColors = [
                        'approved' => 'bg-green-500',
                        'pending' => 'bg-yellow-500',
                        'rejected' => 'bg-red-500',
                    ];
                    $totalStatusReviews = array_sum($reviewsByStatus);
                @endphp
                @foreach ($reviewsByStatus as $status => $count)
                    @php
                        $percentage = $totalStatusReviews > 0 ? ($count / $totalStatusReviews) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium capitalize">{{ $status }}</span>
                            <span class="text-gray-600">{{ number_format($count) }} ({{ round($percentage, 1) }}%)</span>
                        </div>
                        <div class="bg-gray-200 rounded-full h-3 overflow-hidden">
                            <div class="h-full {{ $statusColors[$status] ?? 'bg-gray-500' }}"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Service Ratings --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Additional Ratings</h3>
            <div class="space-y-6">
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Service Rating</span>
                        <div class="flex items-center">
                            <span
                                class="text-lg font-bold text-gray-800">{{ number_format($serviceRatings['avg_service'], 1) }}</span>
                            <span class="text-gray-400 ml-1">/ 5</span>
                        </div>
                    </div>
                    <div class="flex items-center">
                        @for ($i = 1; $i <= 5; $i++)
                            <i
                                class="fas fa-star {{ $i <= round($serviceRatings['avg_service']) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                        @endfor
                    </div>
                </div>
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Delivery Rating</span>
                        <div class="flex items-center">
                            <span
                                class="text-lg font-bold text-gray-800">{{ number_format($serviceRatings['avg_delivery'], 1) }}</span>
                            <span class="text-gray-400 ml-1">/ 5</span>
                        </div>
                    </div>
                    <div class="flex items-center">
                        @for ($i = 1; $i <= 5; $i++)
                            <i
                                class="fas fa-star {{ $i <= round($serviceRatings['avg_delivery']) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Reviews Over Time Chart --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Reviews Over Time</h3>
        <div class="h-64">
            <canvas id="reviewsChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Top Reviewed Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Most Reviewed Products</h3>
            @if ($topReviewedProducts->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($topReviewedProducts as $index => $item)
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <span
                                class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm font-medium">
                                {{ $index + 1 }}
                            </span>
                            @if ($item->product?->thumbnail_url)
                                <img src="{{ $item->product->thumbnail_url }}" alt=""
                                    class="w-10 h-10 object-cover rounded-lg ml-3">
                            @else
                                <div class="w-10 h-10 bg-gray-200 rounded-lg ml-3 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            @endif
                            <div class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $item->product?->name ?? 'Unknown Product' }}
                                </p>
                                <div class="flex items-center text-xs text-gray-500">
                                    <span>{{ number_format($item->review_count) }} reviews</span>
                                    <span class="mx-2">•</span>
                                    <span class="flex items-center">
                                        {{ number_format($item->avg_rating, 1) }}
                                        <i class="fas fa-star text-yellow-400 ml-1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No reviewed products in this period</p>
            @endif
        </div>

        {{-- Top Rated Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Rated Products <span
                    class="text-sm font-normal text-gray-500">(min 3 reviews)</span></h3>
            @if ($topRatedProducts->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($topRatedProducts as $index => $item)
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <span
                                class="w-6 h-6 bg-yellow-100 text-yellow-700 rounded-full flex items-center justify-center text-sm font-medium">
                                {{ $index + 1 }}
                            </span>
                            @if ($item->product?->thumbnail_url)
                                <img src="{{ $item->product->thumbnail_url }}" alt=""
                                    class="w-10 h-10 object-cover rounded-lg ml-3">
                            @else
                                <div class="w-10 h-10 bg-gray-200 rounded-lg ml-3 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            @endif
                            <div class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $item->product?->name ?? 'Unknown Product' }}
                                </p>
                                <div class="flex items-center text-xs text-gray-500">
                                    <span class="flex items-center text-yellow-600 font-medium">
                                        {{ number_format($item->avg_rating, 1) }}
                                        <i class="fas fa-star text-yellow-400 ml-1"></i>
                                    </span>
                                    <span class="mx-2">•</span>
                                    <span>{{ number_format($item->review_count) }} reviews</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No products with 3+ reviews in this period</p>
            @endif
        </div>

        {{-- Lowest Rated Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                Lowest Rated Products <span class="text-sm font-normal text-gray-500">(min 3 reviews)</span>
            </h3>
            @if ($lowestRatedProducts->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($lowestRatedProducts as $index => $item)
                        <div class="flex items-center p-3 bg-red-50 rounded-lg">
                            <span
                                class="w-6 h-6 bg-red-100 text-red-700 rounded-full flex items-center justify-center text-sm font-medium">
                                {{ $index + 1 }}
                            </span>
                            @if ($item->product?->thumbnail_url)
                                <img src="{{ $item->product->thumbnail_url }}" alt=""
                                    class="w-10 h-10 object-cover rounded-lg ml-3">
                            @else
                                <div class="w-10 h-10 bg-gray-200 rounded-lg ml-3 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            @endif
                            <div class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $item->product?->name ?? 'Unknown Product' }}
                                </p>
                                <div class="flex items-center text-xs text-gray-500">
                                    <span class="flex items-center text-red-600 font-medium">
                                        {{ number_format($item->avg_rating, 1) }}
                                        <i class="fas fa-star text-red-400 ml-1"></i>
                                    </span>
                                    <span class="mx-2">•</span>
                                    <span>{{ number_format($item->review_count) }} reviews</span>
                                </div>
                            </div>
                            <a href="{{ route('admin.products.show', $item->product_id) }}"
                                class="text-red-600 hover:text-red-800 text-sm">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No products with 3+ reviews in this period</p>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- Top Reviewers --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Reviewers</h3>
                @if ($topReviewers->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($topReviewers as $index => $item)
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <span
                                    class="w-6 h-6 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center text-sm font-medium">
                                    {{ $index + 1 }}
                                </span>
                                <div class="w-10 h-10 bg-gray-300 rounded-full ml-3 flex items-center justify-center">
                                    <i class="fas fa-user text-gray-500"></i>
                                </div>
                                <div class="ml-3 flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        {{ $item->user?->full_name ?? 'Unknown User' }}
                                    </p>
                                    <div class="flex items-center text-xs text-gray-500">
                                        <span>{{ number_format($item->review_count) }} reviews</span>
                                        <span class="mx-2">•</span>
                                        <span>Avg: {{ number_format($item->avg_rating, 1) }} <i
                                                class="fas fa-star text-yellow-400"></i></span>
                                    </div>
                                </div>
                                @if ($item->user)
                                    <a href="{{ route('admin.users.show', $item->user_id) }}"
                                        class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No reviewers in this period</p>
                @endif
            </div>

            {{-- Recent Reviews --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Reviews</h3>
                    <a href="{{ route('admin.reviews.index') }}" class="text-emerald-600 hover:text-emerald-700 text-sm">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                @if ($recentReviews->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($recentReviews as $review)
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ $review->product?->name ?? 'Unknown Product' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            by {{ $review->reviewer_name }} • {{ $review->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <div class="flex items-center ml-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star text-xs {{ $i <= $review->product_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                @if ($review->comment)
                                    <p class="text-xs text-gray-600 mt-2 line-clamp-2">{{ $review->comment }}</p>
                                @endif
                                <div class="flex items-center justify-between mt-2">
                                    {!! $review->status_badge !!}
                                    <a href="{{ route('admin.reviews.show', $review->id) }}"
                                        class="text-emerald-600 hover:text-emerald-700 text-xs">
                                        View <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No reviews in this period</p>
                @endif
            </div>
        </div>

    @endsection

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Reviews Over Time Chart
            const reviewsCtx = document.getElementById('reviewsChart').getContext('2d');
            new Chart(reviewsCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($reviewsData->pluck('date')) !!},
                    datasets: [{
                            label: 'Reviews',
                            data: {!! json_encode($reviewsData->pluck('count')) !!},
                            borderColor: 'rgb(16, 185, 129)',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            tension: 0.3,
                            fill: true,
                            yAxisID: 'y',
                        },
                        {
                            label: 'Avg Rating',
                            data: {!! json_encode($reviewsData->pluck('avg_rating')->map(fn($v) => round($v, 1))) !!},
                            borderColor: 'rgb(234, 179, 8)',
                            backgroundColor: 'rgba(234, 179, 8, 0.1)',
                            tension: 0.3,
                            fill: false,
                            yAxisID: 'y1',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Reviews'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            min: 0,
                            max: 5,
                            title: {
                                display: true,
                                text: 'Average Rating'
                            },
                            grid: {
                                drawOnChartArea: false,
                            },
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                    }
                }
            });
        </script>
    @endpush
