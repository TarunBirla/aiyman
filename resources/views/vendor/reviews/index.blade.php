@extends('vendor.layouts.app')

@section('title', 'Product Reviews')
@section('page-title', 'Product Reviews')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-emerald-100 rounded-lg">
                    <i class="fas fa-star text-emerald-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Total Reviews</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-star-half-alt text-yellow-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Average Rating</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['average'] ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-star text-green-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">5 Star Reviews</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['five_star'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-image text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">With Photos</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['with_photos'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 {{ $stats['awaiting_response'] > 0 ? 'ring-2 ring-amber-400' : '' }}">
            <div class="flex items-center">
                <div class="p-2 bg-amber-100 rounded-lg">
                    <i class="fas fa-clock text-amber-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Awaiting Response</p>
                    <p class="text-lg font-bold {{ $stats['awaiting_response'] > 0 ? 'text-amber-600' : 'text-gray-800' }}">
                        {{ $stats['awaiting_response'] }}
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Responded</p>
                    <p class="text-lg font-bold text-gray-800">{{ $stats['responded'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" id="filterForm">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                <div class="relative flex-1 max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search reviews..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>

                <div class="flex flex-wrap gap-2">
                    <select name="rating" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 text-sm">
                        <option value="">All Ratings</option>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                                {{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>

                    <select name="product" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 text-sm">
                        <option value="">All Products</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}"
                                {{ request('product') == $product->id ? 'selected' : '' }}>
                                {{ Str::limit($product->name, 30) }}
                            </option>
                        @endforeach
                    </select>

                    <select name="response" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 text-sm">
                        <option value="">All Responses</option>
                        <option value="awaiting" {{ request('response') === 'awaiting' ? 'selected' : '' }}>
                            Awaiting Response
                        </option>
                        <option value="responded" {{ request('response') === 'responded' ? 'selected' : '' }}>
                            Responded
                        </option>
                    </select>

                    @if (request()->hasAny(['search', 'rating', 'product', 'response']))
                        <a href="{{ route('vendor.reviews.index') }}" class="px-3 py-2 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times mr-1"></i> Clear
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Quick Filter Tabs --}}
    <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
        <a href="{{ route('vendor.reviews.index') }}"
            class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition {{ !request('response') ? 'bg-emerald-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
            All Reviews
        </a>
        <a href="{{ route('vendor.reviews.index', ['response' => 'awaiting']) }}"
            class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition {{ request('response') === 'awaiting' ? 'bg-amber-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
            <i class="fas fa-clock mr-1"></i> Awaiting Response
            @if ($stats['awaiting_response'] > 0)
                <span
                    class="ml-1 px-1.5 py-0.5 text-xs rounded-full {{ request('response') === 'awaiting' ? 'bg-white/20' : 'bg-amber-100 text-amber-700' }}">
                    {{ $stats['awaiting_response'] }}
                </span>
            @endif
        </a>
        <a href="{{ route('vendor.reviews.index', ['response' => 'responded']) }}"
            class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition {{ request('response') === 'responded' ? 'bg-green-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
            <i class="fas fa-check-circle mr-1"></i> Responded
        </a>
    </div>

    {{-- Reviews List --}}
    <div class="space-y-4">
        @forelse($reviews as $review)
            <div
                class="bg-white rounded-xl shadow-sm p-6 {{ !$review->vendor_response ? 'border-l-4 border-amber-400' : '' }}">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-medium text-gray-900">{{ $review->reviewer_name }}</span>
                            @if ($review->is_verified_purchase)
                                <span
                                    class="inline-flex items-center text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded">
                                    <i class="fas fa-badge-check mr-1"></i> Verified Purchase
                                </span>
                            @endif
                            @if ($review->vendor_response)
                                <span
                                    class="inline-flex items-center text-xs text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">
                                    <i class="fas fa-check-circle mr-1"></i> Responded
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center text-xs text-amber-600 bg-amber-50 px-2 py-0.5 rounded">
                                    <i class="fas fa-clock mr-1"></i> Awaiting Response
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500">{{ $review->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="flex items-center">
                        @for ($i = 1; $i <= 5; $i++)
                            <i
                                class="fas fa-star {{ $i <= $review->product_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                        @endfor
                    </div>
                </div>

                {{-- Product --}}
                <div class="flex items-center bg-gray-50 rounded-lg p-3 mb-4">
                    @if ($review->product->thumbnail_url)
                        <img src="{{ $review->product->thumbnail_url }}" alt=""
                            class="w-12 h-12 rounded-lg object-cover">
                    @else
                        <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-pills text-gray-400"></i>
                        </div>
                    @endif
                    <div class="ml-3">
                        <p class="font-medium text-gray-900">{{ $review->product->name }}</p>
                        <p class="text-xs text-gray-500">SKU: {{ $review->product->sku }}</p>
                    </div>
                </div>

                {{-- Content --}}
                @if ($review->advantages)
                    <div class="mb-3">
                        <span class="text-sm font-medium text-green-700">
                            <i class="fas fa-plus-circle mr-1"></i> Advantages
                        </span>
                        <p class="text-gray-700 mt-1">{{ $review->advantages }}</p>
                    </div>
                @endif

                @if ($review->disadvantages)
                    <div class="mb-3">
                        <span class="text-sm font-medium text-red-700">
                            <i class="fas fa-minus-circle mr-1"></i> Disadvantages
                        </span>
                        <p class="text-gray-700 mt-1">{{ $review->disadvantages }}</p>
                    </div>
                @endif

                @if ($review->comment)
                    <p class="text-gray-700">{{ $review->comment }}</p>
                @endif

                {{-- Photos --}}
                @if ($review->photos->count() > 0)
                    <div class="flex gap-2 mt-4">
                        @foreach ($review->photos->take(4) as $photo)
                            <a href="{{ $photo->url }}" target="_blank">
                                <img src="{{ $photo->url }}" alt=""
                                    class="w-16 h-16 object-cover rounded-lg hover:opacity-80 transition">
                            </a>
                        @endforeach
                        @if ($review->photos->count() > 4)
                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-500">
                                +{{ $review->photos->count() - 4 }}
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Vendor Response Preview --}}
                @if ($review->vendor_response)
                    <div class="mt-4 p-4 bg-emerald-50 rounded-lg border border-emerald-100">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-store text-emerald-600"></i>
                            <span class="font-medium text-emerald-800">Your Response</span>
                            <span
                                class="text-xs text-emerald-600">{{ $review->vendor_responded_at?->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700 text-sm">{{ Str::limit($review->vendor_response, 150) }}</p>
                    </div>
                @endif

                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('vendor.reviews.show', $review) }}"
                        class="text-emerald-600 hover:text-emerald-700 text-sm">
                        View Details <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                    @if (!$review->vendor_response)
                        <a href="{{ route('vendor.reviews.show', $review) }}"
                            class="inline-flex items-center px-3 py-1.5 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-reply mr-1"></i> Respond
                        </a>
                    @else
                        <a href="{{ route('vendor.reviews.show', $review) }}"
                            class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                            <i class="fas fa-edit mr-1"></i> Edit Response
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <i class="fas fa-star text-gray-300 text-5xl mb-4"></i>
                <p class="text-gray-500 text-lg">No reviews yet</p>
                <p class="text-gray-400 text-sm">Reviews will appear here when customers submit them</p>
            </div>
        @endforelse
    </div>

    @if ($reviews->hasPages())
        <div class="mt-6">
            {{ $reviews->links() }}
        </div>
    @endif

@endsection
