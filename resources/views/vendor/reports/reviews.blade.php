@extends('vendor.layouts.app')

@section('title', 'Reviews Report')
@section('page-title', 'Reviews Report')

@section('content')
    {{-- Date Filter --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $dateFrom }}"
                    class="rounded-lg border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $dateTo }}"
                    class="rounded-lg border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                <select name="rating"
                    class="rounded-lg border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">All Ratings</option>
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ $rating == $i ? 'selected' : '' }}>{{ $i }}
                            Star{{ $i > 1 ? 's' : '' }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit"
                class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors text-sm font-medium">
                <i class="fas fa-filter mr-1"></i> Apply
            </button>
            <a href="{{ route('vendor.reports.export', ['type' => 'reviews', 'from' => $dateFrom, 'to' => $dateTo]) }}"
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">
                <i class="fas fa-download mr-1"></i> Export CSV
            </a>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Total Reviews</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_reviews']) }}</p>
            @if ($reviewCountChange != 0)
                <p class="text-xs mt-1 {{ $reviewCountChange >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    <i class="fas fa-{{ $reviewCountChange >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                    {{ abs($reviewCountChange) }}% vs previous period
                </p>
            @endif
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Average Rating</p>
            <div class="flex items-center gap-2 mt-1">
                <p class="text-2xl font-bold text-yellow-500">{{ $summary['average_rating'] }}</p>
                <i class="fas fa-star text-yellow-400"></i>
            </div>
            @if ($ratingChange != 0)
                <p class="text-xs mt-1 {{ $ratingChange >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    <i class="fas fa-{{ $ratingChange >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                    {{ abs($ratingChange) }} vs previous period
                </p>
            @endif
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Response Rate</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $summary['response_rate'] }}%</p>
            <p class="text-xs text-gray-400">{{ $summary['responded_count'] }}/{{ $summary['total_reviews'] }} replied</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">Verified Purchases</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $summary['verified_purchases'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-xs uppercase tracking-wide">With Photos</p>
            <p class="text-2xl font-bold text-purple-600 mt-1">{{ $summary['with_photos'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Rating Distribution --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Rating Distribution</h3>
            <div class="space-y-3">
                @foreach ($ratingDistribution as $stars => $data)
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-medium text-gray-600 w-8">{{ $stars }} <i
                                class="fas fa-star text-yellow-400 text-xs"></i></span>
                        <div class="flex-1 bg-gray-100 rounded-full h-4 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $stars >= 4 ? 'bg-green-500' : ($stars >= 3 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                style="width: {{ $data['percentage'] }}%"></div>
                        </div>
                        <span class="text-sm text-gray-500 w-20 text-right">{{ $data['count'] }}
                            ({{ $data['percentage'] }}%)</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Quick Insights --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Review Insights</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-3xl font-bold text-gray-800">{{ $summary['total_reviews'] }}</p>
                    <p class="text-sm text-gray-500">Total Reviews</p>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <p class="text-3xl font-bold text-yellow-600">{{ $summary['average_rating'] }}</p>
                    <p class="text-sm text-gray-500">Avg Rating</p>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <p class="text-3xl font-bold text-green-600">{{ $summary['verified_purchases'] }}</p>
                    <p class="text-sm text-gray-500">Verified</p>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <p class="text-3xl font-bold text-blue-600">{{ $summary['response_rate'] }}%</p>
                    <p class="text-sm text-gray-500">Response Rate</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Top Reviewed Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Reviewed Products</h3>
            @if ($topReviewedProducts->count() > 0)
                <div class="space-y-3">
                    @foreach ($topReviewedProducts as $item)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 truncate">
                                    {{ $item->product?->name ?? 'Deleted Product' }}</p>
                                <p class="text-sm text-gray-500">{{ $item->review_count }} reviews</p>
                            </div>
                            <div class="flex items-center gap-1 ml-4">
                                <span class="font-bold text-yellow-500">{{ number_format($item->avg_rating, 1) }}</span>
                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No reviewed products in this period</p>
            @endif
        </div>

        {{-- Products Needing Attention --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>
                Products Needing Attention
            </h3>
            <p class="text-xs text-gray-500 mb-4">Products with average rating below 3 stars (min. 2 reviews)</p>
            @if ($lowRatedProducts->count() > 0)
                <div class="space-y-3">
                    @foreach ($lowRatedProducts as $item)
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-100">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 truncate">
                                    {{ $item->product?->name ?? 'Deleted Product' }}</p>
                                <p class="text-sm text-gray-500">{{ $item->review_count }} reviews</p>
                            </div>
                            <div class="flex items-center gap-1 ml-4">
                                <span class="font-bold text-red-500">{{ number_format($item->avg_rating, 1) }}</span>
                                <i class="fas fa-star text-red-400 text-sm"></i>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                    <p class="text-gray-500">All products are performing well!</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Reviews Over Time Chart --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Reviews Over Time</h3>
        @if ($reviewsData->count() > 0)
            <div class="h-64">
                <canvas id="reviewsChart"></canvas>
            </div>
        @else
            <div class="h-64 flex items-center justify-center text-gray-500">
                <div class="text-center">
                    <i class="fas fa-chart-line text-4xl text-gray-300 mb-2"></i>
                    <p>No review data available for this period</p>
                </div>
            </div>
        @endif
    </div>

    {{-- Recent Reviews --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Recent Reviews</h3>
        </div>
        @if ($recentReviews->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach ($recentReviews as $review)
                    <div class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-medium text-gray-800">{{ $review->reviewer_name }}</span>
                                    @if ($review->is_verified_purchase)
                                        <span class="px-2 py-0.5 text-xs bg-green-100 text-green-700 rounded-full">
                                            <i class="fas fa-check mr-1"></i>Verified Purchase
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500 mb-2">
                                    {{ $review->product?->name ?? 'Deleted Product' }} •
                                    {{ $review->created_at->format('M d, Y') }}
                                </p>
                                <div class="flex items-center gap-1 mb-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fas fa-star text-sm {{ $i <= $review->product_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                    <span class="text-sm text-gray-500 ml-1">({{ $review->product_rating }}/5)</span>
                                </div>

                                @if ($review->advantages)
                                    <div class="mb-1">
                                        <span class="text-xs font-medium text-green-600"><i
                                                class="fas fa-plus-circle mr-1"></i>Pros:</span>
                                        <span class="text-sm text-gray-600">{{ $review->advantages }}</span>
                                    </div>
                                @endif

                                @if ($review->disadvantages)
                                    <div class="mb-1">
                                        <span class="text-xs font-medium text-red-600"><i
                                                class="fas fa-minus-circle mr-1"></i>Cons:</span>
                                        <span class="text-sm text-gray-600">{{ $review->disadvantages }}</span>
                                    </div>
                                @endif

                                @if ($review->comment)
                                    <p class="text-gray-700 text-sm mt-2">{{ $review->comment }}</p>
                                @endif

                                @if ($review->hasVendorResponse())
                                    <div class="mt-3 p-3 bg-emerald-50 rounded-lg border-l-4 border-emerald-400">
                                        <p class="text-xs text-emerald-600 font-medium mb-1">
                                            <i class="fas fa-reply mr-1"></i>Your Response
                                            @if ($review->vendor_responded_at)
                                                <span class="text-gray-400 font-normal">•
                                                    {{ $review->vendor_responded_at->format('M d, Y') }}</span>
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-700">{{ $review->vendor_response }}</p>
                                    </div>
                                @else
                                    <a href="{{ route('vendor.reviews.show', $review->id) }}"
                                        class="inline-flex items-center mt-2 text-sm text-emerald-600 hover:text-emerald-700">
                                        <i class="fas fa-reply mr-1"></i> Respond to this review
                                    </a>
                                @endif
                            </div>

                            @if ($review->photos->count() > 0)
                                <div class="flex flex-wrap gap-1 max-w-[120px]">
                                    @foreach ($review->photos->take(4) as $photo)
                                        <img src="{{ $photo->url }}" alt="Review photo"
                                            class="w-14 h-14 object-cover rounded-lg cursor-pointer hover:opacity-80 transition-opacity">
                                    @endforeach
                                    @if ($review->photos->count() > 4)
                                        <div
                                            class="w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center text-gray-500 text-sm">
                                            +{{ $review->photos->count() - 4 }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-comments text-4xl text-gray-300 mb-3"></i>
                <p>No approved reviews found for the selected period</p>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        @if ($reviewsData->count() > 0)
            const reviewsData = @json($reviewsData);

            new Chart(document.getElementById('reviewsChart'), {
                type: 'line',
                data: {
                    labels: reviewsData.map(d => d.date),
                    datasets: [{
                        label: 'Reviews',
                        data: reviewsData.map(d => d.count),
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.3,
                        yAxisID: 'y'
                    }, {
                        label: 'Avg Rating',
                        data: reviewsData.map(d => parseFloat(d.avg_rating).toFixed(1)),
                        borderColor: '#F59E0B',
                        backgroundColor: 'transparent',
                        borderDash: [5, 5],
                        tension: 0.3,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Number of Reviews'
                            },
                            ticks: {
                                stepSize: 1
                            }
                        },
                        y1: {
                            min: 0,
                            max: 5,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false
                            },
                            title: {
                                display: true,
                                text: 'Average Rating'
                            }
                        }
                    }
                }
            });
        @endif
    </script>
@endpush
