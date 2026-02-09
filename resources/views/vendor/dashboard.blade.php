@extends('vendor.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Welcome Message --}}
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-2xl p-6 mb-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Welcome back, {{ $vendor->business_name }}!</h2>
                <p class="text-emerald-100 mt-1">Here's what's happening with your store today.</p>
                @if ($orderStats['pending'] > 0 || $refundStats['pending'] > 0 || $reviewStats['awaiting_response'] > 0)
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        @if ($orderStats['pending'] > 0)
                            <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-clock mr-1"></i> {{ $orderStats['pending'] }} pending orders
                            </span>
                        @endif
                        @if ($refundStats['pending'] > 0)
                            <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-undo mr-1"></i> {{ $refundStats['pending'] }} refund requests
                            </span>
                        @endif
                        @if ($reviewStats['awaiting_response'] > 0)
                            <span class="bg-amber-500 text-white px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-comment mr-1"></i> {{ $reviewStats['awaiting_response'] }} reviews to
                                respond
                            </span>
                        @endif
                    </div>
                @endif
            </div>
            <div class="hidden md:block">
                <img src="{{ $vendor->logo_url }}" alt="Logo"
                    class="w-20 h-20 rounded-xl object-cover border-2 border-white/20">
            </div>
        </div>
    </div>

    {{-- Revenue & Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

        {{-- Total Revenue --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-emerald-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($revenue['total']) }}</p>
                    <p class="text-xs text-gray-400">UZS</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-coins text-emerald-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm">
                @if ($revenueChange >= 0)
                    <span class="text-green-600"><i
                            class="fas fa-arrow-up mr-1"></i>{{ number_format($revenueChange, 1) }}%</span>
                @else
                    <span class="text-red-600"><i
                            class="fas fa-arrow-down mr-1"></i>{{ number_format(abs($revenueChange), 1) }}%</span>
                @endif
                <span class="text-gray-400 ml-1">vs last month</span>
            </div>
        </div>

        {{-- This Month Revenue --}}
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm">This Month</p>
                    <p class="text-2xl font-bold mt-1">{{ number_format($revenue['this_month']) }}</p>
                    <p class="text-xs text-emerald-200">UZS</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
            <div class="mt-3 text-emerald-100 text-sm">
                {{ date('F Y') }}
            </div>
        </div>

        {{-- Total Orders --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $orderStats['total'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm space-x-2">
                @if ($orderStats['pending'] > 0)
                    <span class="text-yellow-600">{{ $orderStats['pending'] }} pending</span>
                @endif
                @if ($orderStats['processing'] > 0)
                    <span class="text-indigo-600">{{ $orderStats['processing'] }} processing</span>
                @endif
            </div>
        </div>

        {{-- Total Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Products</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $productStats['total'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-box text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm space-x-2">
                <span class="text-green-600">{{ $productStats['active'] }} active</span>
                @if ($productStats['pending'] > 0)
                    <span class="text-yellow-600">{{ $productStats['pending'] }} pending</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Reviews & Rating Stats Row --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

        {{-- Average Rating --}}
        <div class="bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-amber-100 text-sm">Average Rating</p>
                    <div class="flex items-center mt-1">
                        <p class="text-2xl font-bold">{{ $reviewStats['average_rating'] }}</p>
                        <i class="fas fa-star ml-2 text-lg"></i>
                    </div>
                    <p class="text-xs text-amber-200">{{ $reviewStats['total'] }} total reviews</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-star-half-alt text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Reviews Awaiting Response --}}
        <div
            class="bg-white rounded-xl shadow-sm p-6 {{ $reviewStats['awaiting_response'] > 0 ? 'border-l-4 border-amber-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Awaiting Response</p>
                    <p
                        class="text-2xl font-bold {{ $reviewStats['awaiting_response'] > 0 ? 'text-amber-600' : 'text-gray-800' }} mt-1">
                        {{ $reviewStats['awaiting_response'] }}
                    </p>
                </div>
                <div
                    class="w-12 h-12 {{ $reviewStats['awaiting_response'] > 0 ? 'bg-amber-100' : 'bg-gray-100' }} rounded-xl flex items-center justify-center">
                    <i
                        class="fas fa-comment {{ $reviewStats['awaiting_response'] > 0 ? 'text-amber-600' : 'text-gray-600' }} text-xl"></i>
                </div>
            </div>
            @if ($reviewStats['awaiting_response'] > 0)
                <a href="{{ route('vendor.reviews.index', ['response' => 'awaiting']) }}"
                    class="mt-3 inline-block text-sm text-amber-600 hover:underline">
                    Respond now →
                </a>
            @else
                <p class="mt-3 text-sm text-gray-400">All caught up!</p>
            @endif
        </div>

        {{-- This Month Reviews --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Reviews This Month</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $reviewStats['this_month'] }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-indigo-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-400">
                {{ date('F Y') }}
            </div>
        </div>

        {{-- Responded Reviews --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Responded</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $reviewStats['responded'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-400">
                @if ($reviewStats['total'] > 0)
                    {{ round(($reviewStats['responded'] / $reviewStats['total']) * 100) }}% response rate
                @else
                    No reviews yet
                @endif
            </div>
        </div>
    </div>

    {{-- Alert Cards (if any) --}}
    @if (
        $productStats['low_stock'] > 0 ||
            $productStats['out_of_stock'] > 0 ||
            $productStats['expiring_soon'] > 0 ||
            $refundStats['pending'] > 0 ||
            $reviewStats['awaiting_response'] > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
            @if ($orderStats['pending'] > 0)
                <a href="{{ route('vendor.orders.index', ['status' => 'pending']) }}"
                    class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center hover:bg-yellow-100 transition">
                    <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-yellow-800">{{ $orderStats['pending'] }} Pending Orders</p>
                        <p class="text-xs text-yellow-600">Awaiting action</p>
                    </div>
                </a>
            @endif

            @if ($reviewStats['awaiting_response'] > 0)
                <a href="{{ route('vendor.reviews.index', ['response' => 'awaiting']) }}"
                    class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-center hover:bg-amber-100 transition">
                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-comment text-amber-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-amber-800">{{ $reviewStats['awaiting_response'] }} Reviews</p>
                        <p class="text-xs text-amber-600">Need your response</p>
                    </div>
                </a>
            @endif

            @if ($refundStats['pending'] > 0)
                <a href="{{ route('vendor.orders.refunds.index', ['status' => 'pending']) }}"
                    class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-center hover:bg-red-100 transition">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-undo text-red-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-red-800">{{ $refundStats['pending'] }} Refund Requests</p>
                        <p class="text-xs text-red-600">Need review</p>
                    </div>
                </a>
            @endif

            @if ($productStats['low_stock'] > 0)
                <a href="{{ route('vendor.products.index', ['stock' => 'low_stock']) }}"
                    class="bg-orange-50 border border-orange-200 rounded-xl p-4 flex items-center hover:bg-orange-100 transition">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-exclamation-triangle text-orange-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-orange-800">{{ $productStats['low_stock'] }} Low Stock</p>
                        <p class="text-xs text-orange-600">Need restocking</p>
                    </div>
                </a>
            @endif

            @if ($productStats['expiring_soon'] > 0)
                <a href="{{ route('vendor.products.index', ['expiry' => 'expiring_soon']) }}"
                    class="bg-purple-50 border border-purple-200 rounded-xl p-4 flex items-center hover:bg-purple-100 transition">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-calendar-times text-purple-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-purple-800">{{ $productStats['expiring_soon'] }} Expiring Soon</p>
                        <p class="text-xs text-purple-600">Within 30 days</p>
                    </div>
                </a>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Recent Orders --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
                <a href="{{ route('vendor.orders.index') }}" class="text-sm text-emerald-600 hover:underline">View all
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
                        @forelse($recentOrders as $group)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('vendor.orders.show', $group->order) }}"
                                        class="text-emerald-600 hover:underline font-medium">
                                        {{ $group->order->order_number }}
                                    </a>
                                    <p class="text-xs text-gray-400">{{ $group->created_at->diffForHumans() }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-800">{{ $group->order->user->full_name }}</p>
                                    <p class="text-xs text-gray-400">{{ $group->order->type_label }}</p>
                                </td>
                                <td class="px-6 py-4 font-medium">
                                    {{ number_format($group->subtotal) }} UZS
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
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
                                        class="inline-flex px-2 py-1 rounded-full text-xs font-medium {{ $colors[$group->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $group->status_label }}
                                    </span>
                                    @if ($group->order->isPickup() && $group->pickup_status)
                                        <span
                                            class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 ml-1">
                                            {{ $group->pickup_status_label }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No orders yet. Products you sell will appear here.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Order Status Summary --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>

            <div class="space-y-3">
                @php
                    $statusList = [
                        'pending' => ['label' => 'Pending', 'color' => 'bg-yellow-500'],
                        'processing' => ['label' => 'Processing', 'color' => 'bg-indigo-500'],
                        'ready' => ['label' => 'Ready', 'color' => 'bg-purple-500'],
                        'delivered' => ['label' => 'Delivered', 'color' => 'bg-green-500'],
                        'cancelled' => ['label' => 'Cancelled', 'color' => 'bg-red-500'],
                    ];
                @endphp
                @foreach ($statusList as $status => $info)
                    @php
                        $count = $orderStats[$status] ?? 0;
                        $percentage = $orderStats['total'] > 0 ? ($count / $orderStats['total']) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $info['label'] }}</span>
                            <span class="font-medium">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="{{ $info['color'] }} h-2 rounded-full" style="width: {{ $percentage }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($orderStats['ready_for_pickup'] > 0)
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-store text-blue-600 mr-2"></i>
                        <span class="text-blue-800 font-medium">{{ $orderStats['ready_for_pickup'] }} Ready for
                            Pickup</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Reviews Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Reviews Awaiting Response --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-comment-dots text-amber-500 mr-2"></i>Reviews Awaiting Response
                </h3>
                <a href="{{ route('vendor.reviews.index') }}" class="text-sm text-emerald-600 hover:underline">View all
                    →</a>
            </div>
            <div class="p-6">
                @forelse($reviewsAwaitingResponse as $review)
                    <div class="p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition mb-3 last:mb-0">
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
                                        {{ Str::limit($review->comment, 120) }}</p>
                                @endif

                                <div class="flex items-center justify-between mt-3">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                                        @if ($review->photos->count() > 0)
                                            <span class="text-xs text-blue-600">
                                                <i class="fas fa-image mr-1"></i>{{ $review->photos->count() }}
                                                photo{{ $review->photos->count() > 1 ? 's' : '' }}
                                            </span>
                                        @endif
                                        @if ($review->is_verified_purchase)
                                            <span class="text-xs text-green-600">
                                                <i class="fas fa-check-circle mr-1"></i>Verified
                                            </span>
                                        @endif
                                    </div>
                                    <a href="{{ route('vendor.reviews.show', $review) }}"
                                        class="inline-flex items-center px-3 py-1.5 bg-emerald-600 text-white text-xs font-medium rounded-lg hover:bg-emerald-700 transition">
                                        <i class="fas fa-reply mr-1"></i> Respond
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-check text-green-600 text-2xl"></i>
                        </div>
                        <p class="font-medium">All caught up!</p>
                        <p class="text-sm text-gray-400">No reviews awaiting your response</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Rating Distribution --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Rating Distribution</h3>

            {{-- Average Rating Display --}}
            <div class="flex items-center justify-center mb-6 p-4 bg-amber-50 rounded-xl">
                <div class="text-center">
                    <div class="text-4xl font-bold text-gray-800">{{ $reviewStats['average_rating'] }}</div>
                    <div class="flex items-center justify-center text-amber-500 mt-1">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= floor($reviewStats['average_rating']))
                                <i class="fas fa-star"></i>
                            @elseif ($i - 0.5 <= $reviewStats['average_rating'])
                                <i class="fas fa-star-half-alt"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <p class="text-sm text-gray-500 mt-1">{{ $reviewStats['total'] }} reviews</p>
                </div>
            </div>

            {{-- Rating Bars --}}
            <div class="space-y-3">
                @for ($rating = 5; $rating >= 1; $rating--)
                    @php
                        $count = $reviewsByRating[$rating] ?? 0;
                        $percentage = $reviewStats['total'] > 0 ? ($count / $reviewStats['total']) * 100 : 0;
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

            {{-- Response Stats --}}
            <div class="mt-6 pt-4 border-t">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Response Stats</h4>
                <div class="grid grid-cols-2 gap-2">
                    <div class="p-3 bg-amber-50 rounded-lg text-center">
                        <p class="text-lg font-bold text-amber-600">{{ $reviewStats['awaiting_response'] }}</p>
                        <p class="text-xs text-gray-500">Awaiting</p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg text-center">
                        <p class="text-lg font-bold text-green-600">{{ $reviewStats['responded'] }}</p>
                        <p class="text-xs text-gray-500">Responded</p>
                    </div>
                </div>
                @if ($reviewStats['total'] > 0)
                    <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Response Rate</span>
                            <span
                                class="font-medium">{{ round(($reviewStats['responded'] / $reviewStats['total']) * 100) }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-emerald-500 h-2 rounded-full"
                                style="width: {{ ($reviewStats['responded'] / $reviewStats['total']) * 100 }}%"></div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-4">
                <a href="{{ route('vendor.reviews.index') }}"
                    class="block w-full text-center py-2 text-sm text-emerald-600 hover:bg-emerald-50 rounded-lg transition">
                    View all reviews →
                </a>
            </div>
        </div>
    </div>

    {{-- Bottom Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Quick Actions --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('vendor.products.create') }}"
                    class="flex flex-col items-center p-4 bg-gray-50 rounded-xl hover:bg-emerald-50 hover:text-emerald-600 transition group">
                    <div
                        class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:shadow mb-2">
                        <i class="fas fa-plus text-xl text-gray-400 group-hover:text-emerald-600"></i>
                    </div>
                    <span class="text-sm font-medium text-center">Add Product</span>
                </a>

                <a href="{{ route('vendor.products.index') }}"
                    class="flex flex-col items-center p-4 bg-gray-50 rounded-xl hover:bg-emerald-50 hover:text-emerald-600 transition group">
                    <div
                        class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:shadow mb-2">
                        <i class="fas fa-boxes text-xl text-gray-400 group-hover:text-emerald-600"></i>
                    </div>
                    <span class="text-sm font-medium text-center">Products</span>
                </a>

                <a href="{{ route('vendor.orders.index') }}"
                    class="flex flex-col items-center p-4 bg-gray-50 rounded-xl hover:bg-emerald-50 hover:text-emerald-600 transition group">
                    <div
                        class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:shadow mb-2">
                        <i class="fas fa-clipboard-list text-xl text-gray-400 group-hover:text-emerald-600"></i>
                    </div>
                    <span class="text-sm font-medium text-center">Orders</span>
                </a>

                <a href="{{ route('vendor.reviews.index') }}"
                    class="flex flex-col items-center p-4 bg-gray-50 rounded-xl hover:bg-emerald-50 hover:text-emerald-600 transition group relative">
                    <div
                        class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:shadow mb-2">
                        <i class="fas fa-star text-xl text-gray-400 group-hover:text-emerald-600"></i>
                    </div>
                    <span class="text-sm font-medium text-center">Reviews</span>
                    @if ($reviewStats['awaiting_response'] > 0)
                        <span
                            class="absolute -top-1 -right-1 bg-amber-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold">
                            {{ $reviewStats['awaiting_response'] }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        {{-- Pending Refunds --}}
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Refund Requests</h3>
                <a href="{{ route('vendor.orders.refunds.index') }}"
                    class="text-sm text-emerald-600 hover:underline">View all →</a>
            </div>
            <div class="p-6 space-y-3">
                @forelse($pendingRefunds as $refund)
                    <a href="{{ route('vendor.orders.refunds.show', $refund) }}"
                        class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ $refund->refund_number }}</p>
                                <p class="text-xs text-gray-500">{{ $refund->reason_label }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-800">
                                    {{ number_format($refund->getVendorAmount($vendor->id)) }}</p>
                                <span
                                    class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Pending
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-6 text-gray-500">
                        <i class="fas fa-check-circle text-3xl text-green-300 mb-2"></i>
                        <p>No pending refunds</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Account Info --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Account Info</h3>

            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Status</span>
                    {!! $vendor->status_badge !!}
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Commission Rate</span>
                    <span class="font-medium">{{ $vendor->commission_rate ?? 0 }}%</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Member Since</span>
                    <span class="font-medium">{{ $vendor->created_at->format('M d, Y') }}</span>
                </div>
                @if ($vendor->approved_at)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Approved On</span>
                        <span class="font-medium">{{ $vendor->approved_at->format('M d, Y') }}</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-gray-500">Last Login</span>
                    <span class="font-medium">{{ $vendor->last_login_at?->diffForHumans() ?? 'Just now' }}</span>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Product Status</h4>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="p-2 bg-green-50 rounded-lg">
                        <p class="text-lg font-bold text-green-600">{{ $productStats['active'] }}</p>
                        <p class="text-xs text-gray-500">Active</p>
                    </div>
                    <div class="p-2 bg-yellow-50 rounded-lg">
                        <p class="text-lg font-bold text-yellow-600">{{ $productStats['pending'] }}</p>
                        <p class="text-xs text-gray-500">Pending</p>
                    </div>
                    <div class="p-2 bg-gray-50 rounded-lg">
                        <p class="text-lg font-bold text-gray-600">{{ $productStats['inactive'] }}</p>
                        <p class="text-xs text-gray-500">Inactive</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Reviews --}}
    @if ($recentReviews->count() > 0)
        <div class="bg-white rounded-xl shadow-sm mt-6">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Recent Reviews</h3>
                <a href="{{ route('vendor.reviews.index') }}" class="text-sm text-emerald-600 hover:underline">View all
                    →</a>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($recentReviews as $review)
                        <a href="{{ route('vendor.reviews.show', $review) }}"
                            class="block p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                            <div class="flex items-start gap-3">
                                @if ($review->product?->thumbnail_url)
                                    <img src="{{ $review->product->thumbnail_url }}" alt="{{ $review->product->name }}"
                                        class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                                @else
                                    <div
                                        class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-pills text-gray-400"></i>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-1 text-amber-500 mb-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star text-xs {{ $i <= $review->product_rating ? '' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="font-medium text-gray-800 text-sm truncate">{{ $review->product?->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $review->reviewer_name }}</p>
                                    @if ($review->comment)
                                        <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                                            {{ Str::limit($review->comment, 60) }}</p>
                                    @endif
                                    <div class="flex items-center gap-2 mt-2">
                                        <span
                                            class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                                        @if ($review->vendor_response)
                                            <span class="text-xs text-green-600">
                                                <i class="fas fa-check-circle"></i> Responded
                                            </span>
                                        @else
                                            <span class="text-xs text-amber-600">
                                                <i class="fas fa-clock"></i> Awaiting
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Low Stock & Expiring Products --}}
    @if ($lowStockProducts->count() > 0 || $expiringSoonProducts->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

            @if ($lowStockProducts->count() > 0)
                <div class="bg-white rounded-xl shadow-sm">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>Low Stock Products
                        </h3>
                        <a href="{{ route('vendor.products.index', ['stock' => 'low_stock']) }}"
                            class="text-sm text-emerald-600 hover:underline">View all →</a>
                    </div>
                    <div class="p-6 space-y-3">
                        @foreach ($lowStockProducts as $product)
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                <div class="flex items-center">
                                    @if ($product->thumbnail_url)
                                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                                            class="w-10 h-10 rounded-lg object-cover mr-3">
                                    @else
                                        <div
                                            class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-pills text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-800 text-sm">{{ Str::limit($product->name, 25) }}
                                        </p>
                                        <p class="text-xs text-gray-500">SKU: {{ $product->sku }}</p>
                                    </div>
                                </div>
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">
                                    {{ $product->quantity }} left
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($expiringSoonProducts->count() > 0)
                <div class="bg-white rounded-xl shadow-sm">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-calendar-times text-orange-500 mr-2"></i>Expiring Soon
                        </h3>
                        <a href="{{ route('vendor.products.index', ['expiry' => 'expiring_soon']) }}"
                            class="text-sm text-emerald-600 hover:underline">View all →</a>
                    </div>
                    <div class="p-6 space-y-3">
                        @foreach ($expiringSoonProducts as $product)
                            <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                <div class="flex items-center">
                                    @if ($product->thumbnail_url)
                                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                                            class="w-10 h-10 rounded-lg object-cover mr-3">
                                    @else
                                        <div
                                            class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-pills text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-800 text-sm">{{ Str::limit($product->name, 25) }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $product->quantity }} in stock</p>
                                    </div>
                                </div>
                                <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs font-bold">
                                    {{ $product->expiry_date->format('M d') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

@endsection
