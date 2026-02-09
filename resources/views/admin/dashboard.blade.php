@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Stats Cards Row 1 --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

        {{-- Total Revenue --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-emerald-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($revenue['total']) }}</p>
                    <p class="text-xs text-gray-400">UZS</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-coins text-emerald-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm">
                <span class="text-emerald-600 font-medium">{{ number_format($revenue['this_month']) }}</span>
                <span class="text-gray-400 ml-1">this month</span>
            </div>
        </div>

        {{-- Total Orders --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($stats['total_orders']) }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm space-x-3">
                <span class="text-yellow-600"><i class="fas fa-clock mr-1"></i>{{ $stats['pending_orders'] }} pending</span>
                <span class="text-indigo-600"><i class="fas fa-spinner mr-1"></i>{{ $stats['processing_orders'] }}
                    processing</span>
            </div>
        </div>

        {{-- Total Vendors --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Vendors</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total_vendors'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-store text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm space-x-3">
                <span class="text-green-600"><i class="fas fa-check mr-1"></i>{{ $stats['approved_vendors'] }}
                    approved</span>
                @if ($stats['pending_vendors'] > 0)
                    <span class="text-yellow-600"><i class="fas fa-hourglass mr-1"></i>{{ $stats['pending_vendors'] }}
                        pending</span>
                @endif
            </div>
        </div>

        {{-- Total Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Products</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total_products'] }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-pills text-orange-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm space-x-3">
                <span class="text-green-600">{{ $stats['active_products'] }} active</span>
                @if ($stats['low_stock_products'] > 0)
                    <span class="text-yellow-600">{{ $stats['low_stock_products'] }} low stock</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Stats Cards Row 2 --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">

        {{-- Today's Revenue --}}
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm">Today's Revenue</p>
                    <p class="text-2xl font-bold mt-1">{{ number_format($revenue['today']) }}</p>
                    <p class="text-xs text-emerald-200">UZS</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Average Rating --}}
        <div class="bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-amber-100 text-sm">Average Rating</p>
                    <div class="flex items-center mt-1">
                        <p class="text-2xl font-bold">{{ $stats['average_rating'] }}</p>
                        <i class="fas fa-star ml-2 text-lg"></i>
                    </div>
                    <p class="text-xs text-amber-200">{{ $stats['approved_reviews'] }} reviews</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-star-half-alt text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Reviews --}}
        <div
            class="bg-white rounded-xl shadow-sm p-6 {{ $stats['pending_reviews'] > 0 ? 'border-l-4 border-amber-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Reviews</p>
                    <p
                        class="text-2xl font-bold {{ $stats['pending_reviews'] > 0 ? 'text-amber-600' : 'text-gray-800' }} mt-1">
                        {{ $stats['total_reviews'] }}
                    </p>
                </div>
                <div
                    class="w-12 h-12 {{ $stats['pending_reviews'] > 0 ? 'bg-amber-100' : 'bg-gray-100' }} rounded-lg flex items-center justify-center">
                    <i
                        class="fas fa-star {{ $stats['pending_reviews'] > 0 ? 'text-amber-600' : 'text-gray-600' }} text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm space-x-3">
                @if ($stats['pending_reviews'] > 0)
                    <span class="text-amber-600"><i class="fas fa-clock mr-1"></i>{{ $stats['pending_reviews'] }}
                        pending</span>
                @endif
                <span class="text-green-600"><i class="fas fa-check mr-1"></i>{{ $stats['approved_reviews'] }}
                    approved</span>
            </div>
            @if ($stats['pending_reviews'] > 0)
                <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}"
                    class="mt-2 inline-block text-sm text-amber-600 hover:underline">
                    Review now →
                </a>
            @endif
        </div>

        {{-- Pending Refunds --}}
        <div
            class="bg-white rounded-xl shadow-sm p-6 {{ $stats['pending_refunds'] > 0 ? 'border-l-4 border-red-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pending Refunds</p>
                    <p
                        class="text-2xl font-bold {{ $stats['pending_refunds'] > 0 ? 'text-red-600' : 'text-gray-800' }} mt-1">
                        {{ $stats['pending_refunds'] }}
                    </p>
                </div>
                <div
                    class="w-12 h-12 {{ $stats['pending_refunds'] > 0 ? 'bg-red-100' : 'bg-gray-100' }} rounded-lg flex items-center justify-center">
                    <i
                        class="fas fa-undo {{ $stats['pending_refunds'] > 0 ? 'text-red-600' : 'text-gray-600' }} text-xl"></i>
                </div>
            </div>
            @if ($stats['pending_refunds'] > 0)
                <a href="{{ route('admin.orders.refunds.index', ['status' => 'pending']) }}"
                    class="mt-3 inline-block text-sm text-red-600 hover:underline">
                    Review now →
                </a>
            @endif
        </div>

        {{-- Users --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Users</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total_users'] }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-indigo-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-500">
                {{ $stats['active_users'] }} active
            </div>
        </div>
    </div>

    {{-- Stats Cards Row 3 --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

        {{-- Out of Stock --}}
        <div
            class="bg-white rounded-xl shadow-sm p-6 {{ $stats['out_of_stock_products'] > 0 ? 'border-l-4 border-yellow-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Out of Stock</p>
                    <p
                        class="text-2xl font-bold {{ $stats['out_of_stock_products'] > 0 ? 'text-yellow-600' : 'text-gray-800' }} mt-1">
                        {{ $stats['out_of_stock_products'] }}
                    </p>
                </div>
                <div
                    class="w-12 h-12 {{ $stats['out_of_stock_products'] > 0 ? 'bg-yellow-100' : 'bg-gray-100' }} rounded-lg flex items-center justify-center">
                    <i
                        class="fas fa-box-open {{ $stats['out_of_stock_products'] > 0 ? 'text-yellow-600' : 'text-gray-600' }} text-xl"></i>
                </div>
            </div>
            @if ($stats['out_of_stock_products'] > 0)
                <a href="{{ route('admin.products.index', ['stock' => 'out_of_stock']) }}"
                    class="mt-3 inline-block text-sm text-yellow-600 hover:underline">
                    View products →
                </a>
            @endif
        </div>

        {{-- Low Stock --}}
        <div
            class="bg-white rounded-xl shadow-sm p-6 {{ $stats['low_stock_products'] > 0 ? 'border-l-4 border-orange-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Low Stock</p>
                    <p
                        class="text-2xl font-bold {{ $stats['low_stock_products'] > 0 ? 'text-orange-600' : 'text-gray-800' }} mt-1">
                        {{ $stats['low_stock_products'] }}
                    </p>
                </div>
                <div
                    class="w-12 h-12 {{ $stats['low_stock_products'] > 0 ? 'bg-orange-100' : 'bg-gray-100' }} rounded-lg flex items-center justify-center">
                    <i
                        class="fas fa-exclamation-triangle {{ $stats['low_stock_products'] > 0 ? 'text-orange-600' : 'text-gray-600' }} text-xl"></i>
                </div>
            </div>
            @if ($stats['low_stock_products'] > 0)
                <a href="{{ route('admin.products.index', ['stock' => 'low_stock']) }}"
                    class="mt-3 inline-block text-sm text-orange-600 hover:underline">
                    View products →
                </a>
            @endif
        </div>

        {{-- Rejected Reviews --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Rejected Reviews</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['rejected_reviews'] }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
            </div>
            @if ($stats['rejected_reviews'] > 0)
                <a href="{{ route('admin.reviews.index', ['status' => 'rejected']) }}"
                    class="mt-3 inline-block text-sm text-gray-600 hover:underline">
                    View all →
                </a>
            @endif
        </div>

        {{-- Completed Orders --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Completed Orders</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['completed_orders'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Recent Orders --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-emerald-600 hover:underline">View all
                    →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        class="text-emerald-600 hover:underline font-medium">
                                        {{ $order->order_number }}
                                    </a>
                                    <p class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-800">{{ $order->user->full_name }}</p>
                                </td>
                                <td class="px-6 py-4 font-medium">
                                    {{ number_format($order->total_amount) }} UZS
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'confirmed' => 'bg-blue-100 text-blue-800',
                                            'processing' => 'bg-indigo-100 text-indigo-800',
                                            'ready' => 'bg-purple-100 text-purple-800',
                                            'delivered' => 'bg-green-100 text-green-800',
                                            'completed' => 'bg-emerald-100 text-emerald-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span
                                        class="inline-flex px-2 py-1 rounded-full text-xs font-medium {{ $colors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No orders yet
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Order Distribution --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Orders by Status</h3>

            <div class="space-y-3">
                @foreach (\App\Models\Order::STATUSES as $status => $label)
                    @php
                        $count = $ordersByStatus[$status] ?? 0;
                        $percentage = $stats['total_orders'] > 0 ? ($count / $stats['total_orders']) * 100 : 0;
                        $colors = [
                            'pending' => 'bg-yellow-500',
                            'confirmed' => 'bg-blue-500',
                            'processing' => 'bg-indigo-500',
                            'ready' => 'bg-purple-500',
                            'out_for_delivery' => 'bg-orange-500',
                            'delivered' => 'bg-green-500',
                            'completed' => 'bg-emerald-500',
                            'cancelled' => 'bg-red-500',
                        ];
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $label }}</span>
                            <span class="font-medium">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="{{ $colors[$status] ?? 'bg-gray-500' }} h-2 rounded-full"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 pt-4 border-t">
                <h4 class="text-sm font-medium text-gray-700 mb-3">By Type</h4>
                <div class="flex space-x-4">
                    <div class="flex-1 text-center p-3 bg-blue-50 rounded-lg">
                        <i class="fas fa-truck text-blue-600 mb-1"></i>
                        <p class="text-lg font-bold text-gray-800">{{ $ordersByType['delivery'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500">Delivery</p>
                    </div>
                    <div class="flex-1 text-center p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-store text-purple-600 mb-1"></i>
                        <p class="text-lg font-bold text-gray-800">{{ $ordersByType['pickup'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500">Pickup</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Middle Section - Reviews --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Pending Reviews List --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Pending Reviews</h3>
                <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}"
                    class="text-sm text-emerald-600 hover:underline">View all →</a>
            </div>
            <div class="p-6">
                @forelse($pendingReviews as $review)
                    <a href="{{ route('admin.reviews.show', $review) }}"
                        class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition mb-3 last:mb-0">
                        <div class="flex items-start gap-4">
                            {{-- Product Image --}}
                            <div class="flex-shrink-0">
                                @if ($review->product?->thumbnail_url)
                                    <img src="{{ $review->product->thumbnail_url }}" alt="{{ $review->product->name }}"
                                        class="w-14 h-14 rounded-lg object-cover">
                                @else
                                    <div class="w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-pills text-gray-400"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ Str::limit($review->product?->name, 35) }}
                                        </p>
                                        <p class="text-sm text-gray-500">by {{ $review->reviewer_name }}</p>
                                    </div>
                                    <div class="flex items-center text-amber-500 flex-shrink-0">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star text-sm {{ $i <= $review->product_rating ? '' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                </div>

                                @if ($review->comment)
                                    <p class="text-sm text-gray-600 mt-2 line-clamp-2">
                                        {{ Str::limit($review->comment, 100) }}</p>
                                @endif

                                <div class="flex items-center gap-3 mt-2">
                                    <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                                    @if ($review->photos->count() > 0)
                                        <span class="text-xs text-blue-600">
                                            <i class="fas fa-image mr-1"></i>{{ $review->photos->count() }}
                                            photo{{ $review->photos->count() > 1 ? 's' : '' }}
                                        </span>
                                    @endif
                                    @if ($review->is_verified_purchase)
                                        <span class="text-xs text-green-600">
                                            <i class="fas fa-check-circle mr-1"></i>Verified Purchase
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-check text-green-600 text-2xl"></i>
                        </div>
                        <p class="font-medium">All reviews moderated!</p>
                        <p class="text-sm text-gray-400">No pending reviews to review</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Rating Distribution --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Rating Distribution</h3>

            {{-- Average Rating Display --}}
            <div class="flex items-center justify-center mb-6 p-4 bg-amber-50 rounded-lg">
                <div class="text-center">
                    <div class="text-4xl font-bold text-gray-800">{{ $stats['average_rating'] }}</div>
                    <div class="flex items-center justify-center text-amber-500 mt-1">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= floor($stats['average_rating']))
                                <i class="fas fa-star"></i>
                            @elseif ($i - 0.5 <= $stats['average_rating'])
                                <i class="fas fa-star-half-alt"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <p class="text-sm text-gray-500 mt-1">{{ $stats['approved_reviews'] }} total reviews</p>
                </div>
            </div>

            {{-- Rating Bars --}}
            <div class="space-y-3">
                @for ($rating = 5; $rating >= 1; $rating--)
                    @php
                        $count = $reviewsByRating[$rating] ?? 0;
                        $percentage = $stats['approved_reviews'] > 0 ? ($count / $stats['approved_reviews']) * 100 : 0;
                    @endphp
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600 w-3">{{ $rating }}</span>
                        <i class="fas fa-star text-amber-500 text-xs"></i>
                        <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                            <div class="bg-amber-500 h-2.5 rounded-full transition-all duration-300"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-sm text-gray-500 w-10 text-right">{{ $count }}</span>
                    </div>
                @endfor
            </div>

            {{-- Review Stats Summary --}}
            <div class="mt-6 pt-4 border-t grid grid-cols-3 gap-2 text-center">
                <div class="p-2 bg-yellow-50 rounded-lg">
                    <p class="text-lg font-bold text-yellow-600">{{ $stats['pending_reviews'] }}</p>
                    <p class="text-xs text-gray-500">Pending</p>
                </div>
                <div class="p-2 bg-green-50 rounded-lg">
                    <p class="text-lg font-bold text-green-600">{{ $stats['approved_reviews'] }}</p>
                    <p class="text-xs text-gray-500">Approved</p>
                </div>
                <div class="p-2 bg-red-50 rounded-lg">
                    <p class="text-lg font-bold text-red-600">{{ $stats['rejected_reviews'] }}</p>
                    <p class="text-xs text-gray-500">Rejected</p>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.reviews.index') }}"
                    class="block w-full text-center py-2 text-sm text-emerald-600 hover:bg-emerald-50 rounded-lg transition">
                    View all reviews →
                </a>
            </div>
        </div>
    </div>

    {{-- Bottom Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Pending Actions --}}
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">Needs Attention</h3>
            </div>
            <div class="p-6 space-y-4">
                @if ($stats['pending_orders'] > 0)
                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                        class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-clock text-yellow-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Pending Orders</p>
                                <p class="text-xs text-gray-500">Awaiting confirmation</p>
                            </div>
                        </div>
                        <span
                            class="bg-yellow-500 text-white px-2 py-1 rounded-full text-sm font-bold">{{ $stats['pending_orders'] }}</span>
                    </a>
                @endif

                @if ($stats['pending_reviews'] > 0)
                    <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}"
                        class="flex items-center justify-between p-3 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-star text-amber-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Pending Reviews</p>
                                <p class="text-xs text-gray-500">Awaiting moderation</p>
                            </div>
                        </div>
                        <span
                            class="bg-amber-500 text-white px-2 py-1 rounded-full text-sm font-bold">{{ $stats['pending_reviews'] }}</span>
                    </a>
                @endif

                @if ($stats['pending_refunds'] > 0)
                    <a href="{{ route('admin.orders.refunds.index', ['status' => 'pending']) }}"
                        class="flex items-center justify-between p-3 bg-red-50 rounded-lg hover:bg-red-100 transition">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-undo text-red-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Pending Refunds</p>
                                <p class="text-xs text-gray-500">Awaiting review</p>
                            </div>
                        </div>
                        <span
                            class="bg-red-500 text-white px-2 py-1 rounded-full text-sm font-bold">{{ $stats['pending_refunds'] }}</span>
                    </a>
                @endif

                @if ($stats['pending_vendors'] > 0)
                    <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}"
                        class="flex items-center justify-between p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-store text-purple-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Pending Vendors</p>
                                <p class="text-xs text-gray-500">Awaiting approval</p>
                            </div>
                        </div>
                        <span
                            class="bg-purple-500 text-white px-2 py-1 rounded-full text-sm font-bold">{{ $stats['pending_vendors'] }}</span>
                    </a>
                @endif

                @if ($stats['low_stock_products'] > 0)
                    <a href="{{ route('admin.products.index', ['stock' => 'low_stock']) }}"
                        class="flex items-center justify-between p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-exclamation-triangle text-orange-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Low Stock</p>
                                <p class="text-xs text-gray-500">Products running low</p>
                            </div>
                        </div>
                        <span
                            class="bg-orange-500 text-white px-2 py-1 rounded-full text-sm font-bold">{{ $stats['low_stock_products'] }}</span>
                    </a>
                @endif

                @if (
                    $stats['pending_orders'] == 0 &&
                        $stats['pending_reviews'] == 0 &&
                        $stats['pending_refunds'] == 0 &&
                        $stats['pending_vendors'] == 0 &&
                        $stats['low_stock_products'] == 0)
                    <div class="text-center py-6">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-check text-green-600 text-2xl"></i>
                        </div>
                        <p class="text-gray-600">All caught up!</p>
                        <p class="text-sm text-gray-400">No pending items</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Pending Refunds List --}}
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Recent Refund Requests</h3>
                <a href="{{ route('admin.orders.refunds.index') }}" class="text-sm text-emerald-600 hover:underline">View
                    all →</a>
            </div>
            <div class="p-6 space-y-3">
                @forelse($pendingRefunds as $refund)
                    <a href="{{ route('admin.orders.refunds.show', $refund) }}"
                        class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ $refund->refund_number }}</p>
                                <p class="text-xs text-gray-500">{{ $refund->user->full_name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-800">{{ number_format($refund->amount) }}</p>
                                <span
                                    class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    {{ $refund->status_label }}
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-6 text-gray-500">
                        <i class="fas fa-check-circle text-3xl text-gray-300 mb-2"></i>
                        <p>No pending refunds</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Low Stock Products</h3>
                <a href="{{ route('admin.products.index', ['stock' => 'low_stock']) }}"
                    class="text-sm text-emerald-600 hover:underline">View all →</a>
            </div>
            <div class="p-6 space-y-3">
                @forelse($lowStockProducts as $product)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            @if ($product->thumbnail_url)
                                <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                                    class="w-10 h-10 rounded-lg object-cover mr-3">
                            @else
                                <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-pills text-gray-400"></i>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-800 text-sm">{{ Str::limit($product->name, 20) }}</p>
                                <p class="text-xs text-gray-500">{{ $product->vendor->business_name }}</p>
                            </div>
                        </div>
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">
                            {{ $product->quantity }} left
                        </span>
                    </div>
                @empty
                    <div class="text-center py-6 text-gray-500">
                        <i class="fas fa-box text-3xl text-gray-300 mb-2"></i>
                        <p>All products in stock</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

@endsection
