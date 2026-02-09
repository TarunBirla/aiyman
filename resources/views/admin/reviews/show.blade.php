@extends('admin.layouts.app')

@section('title', 'Review Details')
@section('page-title', 'Review Details')

@section('content')

    <div class="max-w-4xl">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.reviews.index') }}"
                    class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Review #{{ $review->id }}</h2>
                    <p class="text-sm text-gray-500">Created {{ $review->created_at->format('M d, Y \a\t H:i') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                {!! $review->status_badge !!}

                @if ($review->isPending())
                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <i class="fas fa-check mr-2"></i> Approve
                        </button>
                    </form>
                @endif

                <a href="{{ route('admin.reviews.edit', $review) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Product Info --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Product</h3>
                    <div class="flex items-center">
                        @if ($review->product->thumbnail_url)
                            <img src="{{ $review->product->thumbnail_url }}" alt=""
                                class="w-20 h-20 rounded-lg object-cover">
                        @else
                            <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-pills text-gray-400 text-2xl"></i>
                            </div>
                        @endif
                        <div class="ml-4">
                            <h4 class="font-medium text-gray-900">{{ $review->product->name }}</h4>
                            <p class="text-sm text-gray-500">{{ $review->product->vendor->business_name }}</p>
                            <p class="text-sm text-gray-400">SKU: {{ $review->product->sku }}</p>
                        </div>
                    </div>
                </div>

                {{-- Ratings --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ratings</h3>
                    <div class="grid grid-cols-3 gap-6">
                        {{-- Product Rating --}}
                        <div class="text-center">
                            <p class="text-sm text-gray-500 mb-2">Product Rating</p>
                            <div class="flex justify-center items-center gap-1 mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="fas fa-star {{ $i <= $review->product_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                            <p class="text-2xl font-bold text-gray-900">{{ $review->product_rating }}/5</p>
                            <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded">Public</span>
                        </div>

                        {{-- Service Rating --}}
                        <div class="text-center">
                            <p class="text-sm text-gray-500 mb-2">Service Rating</p>
                            @if ($review->service_rating)
                                <div class="flex justify-center items-center gap-1 mb-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fas fa-star {{ $i <= $review->service_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-2xl font-bold text-gray-900">{{ $review->service_rating }}/5</p>
                            @else
                                <p class="text-gray-400">Not rated</p>
                            @endif
                            <span class="text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Internal</span>
                        </div>

                        {{-- Delivery Rating --}}
                        <div class="text-center">
                            <p class="text-sm text-gray-500 mb-2">Delivery Rating</p>
                            @if ($review->delivery_rating)
                                <div class="flex justify-center items-center gap-1 mb-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fas fa-star {{ $i <= $review->delivery_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-2xl font-bold text-gray-900">{{ $review->delivery_rating }}/5</p>
                            @else
                                <p class="text-gray-400">Not rated</p>
                            @endif
                            <span class="text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Internal</span>
                        </div>
                    </div>
                </div>

                {{-- Review Content --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Review Content</h3>

                    @if ($review->advantages)
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-green-700 mb-2">
                                <i class="fas fa-plus-circle mr-1"></i> Advantages
                            </h4>
                            <p class="text-gray-700 bg-green-50 p-3 rounded-lg">{{ $review->advantages }}</p>
                        </div>
                    @endif

                    @if ($review->disadvantages)
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-red-700 mb-2">
                                <i class="fas fa-minus-circle mr-1"></i> Disadvantages
                            </h4>
                            <p class="text-gray-700 bg-red-50 p-3 rounded-lg">{{ $review->disadvantages }}</p>
                        </div>
                    @endif

                    @if ($review->comment)
                        <div class="mb-4">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Comment</h4>
                            <p class="text-gray-700">{{ $review->comment }}</p>
                        </div>
                    @endif

                    @if (!$review->advantages && !$review->disadvantages && !$review->comment)
                        <p class="text-gray-400 italic">No written content provided</p>
                    @endif
                </div>

                {{-- Vendor Response --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-200 bg-emerald-50">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">
                                <i class="fas fa-store text-emerald-600 mr-2"></i>Vendor Response
                            </h3>
                            @if ($review->vendor_response)
                                <span
                                    class="inline-flex items-center text-xs text-emerald-600 bg-emerald-100 px-2 py-1 rounded-full">
                                    <i class="fas fa-check-circle mr-1"></i> Responded
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center text-xs text-amber-600 bg-amber-100 px-2 py-1 rounded-full">
                                    <i class="fas fa-clock mr-1"></i> No Response
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6">
                        @if ($review->vendor_response)
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-emerald-600 rounded-full flex items-center justify-center">
                                            <i class="fas fa-store text-white text-lg"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-2">
                                            <div>
                                                <p class="font-semibold text-gray-900">
                                                    {{ $review->product->vendor->business_name }}
                                                </p>
                                                <p class="text-xs text-gray-500">
                                                    @if ($review->vendor_responded_at)
                                                        Responded on
                                                        {{ $review->vendor_responded_at->format('M d, Y \a\t H:i') }}
                                                        <span
                                                            class="text-gray-400">({{ $review->vendor_responded_at->diffForHumans() }})</span>
                                                    @else
                                                        Response date unknown
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="prose prose-sm max-w-none text-gray-700">
                                            <p class="whitespace-pre-line">{{ $review->vendor_response }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Response metadata for admin --}}
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center gap-6 text-sm text-gray-500">
                                    <div>
                                        <span class="font-medium">Response Length:</span>
                                        {{ strlen($review->vendor_response) }} characters
                                    </div>
                                    @if ($review->vendor_responded_at)
                                        <div>
                                            <span class="font-medium">Response Time:</span>
                                            {{ $review->created_at->diffForHumans($review->vendor_responded_at, true) }}
                                            after review
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div
                                    class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-comment-slash text-gray-400 text-2xl"></i>
                                </div>
                                <p class="text-gray-500 font-medium">No Vendor Response Yet</p>
                                <p class="text-gray-400 text-sm mt-1">
                                    The vendor has not responded to this review
                                </p>
                                @if ($review->isApproved())
                                    <p class="text-gray-400 text-xs mt-3">
                                        Review waiting for response for
                                        {{ $review->created_at->diffForHumans(null, true) }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Photos --}}
                @if ($review->photos->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Photos ({{ $review->photos->count() }})</h3>
                        <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
                            @foreach ($review->photos as $photo)
                                <a href="{{ $photo->url }}" target="_blank" class="aspect-square">
                                    <img src="{{ $photo->url }}" alt="Review photo"
                                        class="w-full h-full object-cover rounded-lg hover:opacity-90 transition">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Reviewer Info --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Reviewer</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Name</p>
                            <p class="font-medium text-gray-900">{{ $review->reviewer_name }}</p>
                        </div>
                        @if ($review->reviewer_email)
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="text-gray-700">{{ $review->reviewer_email }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm text-gray-500">Type</p>
                            @if ($review->user_id)
                                <span class="text-sm text-blue-600">
                                    <i class="fas fa-user mr-1"></i> Registered User
                                </span>
                            @else
                                <span class="text-sm text-gray-600">
                                    <i class="fas fa-user-secret mr-1"></i> Guest
                                </span>
                            @endif
                        </div>
                        @if ($review->is_verified_purchase)
                            <div class="pt-2 border-t">
                                <span class="inline-flex items-center text-green-600">
                                    <i class="fas fa-badge-check mr-2"></i> Verified Purchase
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Vendor Info --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Vendor</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Business Name</p>
                            <p class="font-medium text-gray-900">{{ $review->product->vendor->business_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Response Status</p>
                            @if ($review->vendor_response)
                                <span class="inline-flex items-center text-sm text-emerald-600">
                                    <i class="fas fa-check-circle mr-1"></i> Responded
                                </span>
                            @else
                                <span class="inline-flex items-center text-sm text-amber-600">
                                    <i class="fas fa-clock mr-1"></i> Awaiting Response
                                </span>
                            @endif
                        </div>
                        @if ($review->vendor_responded_at)
                            <div>
                                <p class="text-sm text-gray-500">Responded At</p>
                                <p class="text-gray-700">{{ $review->vendor_responded_at->format('M d, Y H:i') }}</p>
                            </div>
                        @endif
                        <div class="pt-2 border-t">
                            <a href="{{ route('admin.vendors.show', $review->product->vendor) }}"
                                class="text-sm text-emerald-600 hover:underline">
                                <i class="fas fa-external-link-alt mr-1"></i> View Vendor Profile
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Order Info --}}
                @if ($review->order)
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Order</h3>
                        <a href="{{ route('admin.orders.show', $review->order) }}"
                            class="text-emerald-600 hover:underline">
                            Order #{{ $review->order->order_number }}
                        </a>
                    </div>
                @endif

                {{-- Admin Notes --}}
                @if ($review->admin_notes)
                    <div class="bg-yellow-50 rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-yellow-800 mb-4">
                            <i class="fas fa-sticky-note mr-2"></i> Admin Notes
                        </h3>
                        <p class="text-yellow-900">{{ $review->admin_notes }}</p>
                    </div>
                @endif

                {{-- Rejection Reason --}}
                @if ($review->isRejected() && $review->rejection_reason)
                    <div class="bg-red-50 rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-red-800 mb-4">
                            <i class="fas fa-ban mr-2"></i> Rejection Reason
                        </h3>
                        <p class="text-red-900">{{ $review->rejection_reason }}</p>
                    </div>
                @endif

                {{-- Moderation Info --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Moderation</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            {!! $review->status_badge !!}
                        </div>
                        @if ($review->approved_at)
                            <div>
                                <p class="text-sm text-gray-500">Processed At</p>
                                <p class="text-gray-700">{{ $review->approved_at->format('M d, Y H:i') }}</p>
                            </div>
                        @endif
                        @if ($review->approvedBy)
                            <div>
                                <p class="text-sm text-gray-500">Processed By</p>
                                <p class="text-gray-700">{{ $review->approvedBy->name }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                    <div class="space-y-2">
                        <a href="{{ route('admin.reviews.edit', $review) }}"
                            class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-edit mr-2"></i> Edit Review
                        </a>

                        @if (!$review->isApproved())
                            <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-check mr-2"></i> Approve
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this review?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                <i class="fas fa-trash mr-2"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
