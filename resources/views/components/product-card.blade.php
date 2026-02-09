@props(['product'])

@php
    $isOnSale = $product->isOnSale();
    $discountPercentage = $product->discount_percentage;
    // Sort images: thumbnail first, then by sort_order
    $images = $product->images->sortBy([['is_thumbnail', 'desc'], ['sort_order', 'asc']]);
    $currentPrice = $product->current_price;
    $rating = $product->average_rating ?? 0;
    $reviewCount = $product->review_count ?? 0;
@endphp

<div class="product-card {{ $isOnSale ? 'discount-card' : '' }}">
    <div class="product-image-container">
        @if ($isOnSale && $discountPercentage)
            <span class="product-badge">{{ $discountPercentage }}%</span>
        @endif

        <button class="wishlist-btn" data-product-id="{{ $product->id }}">
            <i data-lucide="heart" width="18" height="18"></i>
        </button>

        <a href={{ route('product.show', $product->slug) }} class="product-images-wrapper" data-current="0">
            @forelse($images as $image)
                <img src="{{ $image->url }}" alt="{{ $product->name }}" class="product-image" loading="lazy">
            @empty
                <img src="{{ asset('assets/images/placeholder.png') }}" alt="{{ $product->name }}"
                    class="product-image">
            @endforelse
        </a>

        @if ($images->count() > 1)
            <div class="product-image-dots">
                @foreach ($images as $index => $image)
                    <span class="product-image-dot {{ $loop->first ? 'active' : '' }}"
                        data-index="{{ $loop->index }}"></span>
                @endforeach
            </div>
        @endif
    </div>

    <div class="product-info">
        {{-- Price Section --}}
        <div class="product-price">
            {{ number_format($currentPrice, 0, '', ' ') }} UZS
            @if ($isOnSale)
                <div class="product-price-before">{{ number_format($product->price, 0, '', ' ') }} UZS</div>
            @else
                {{-- Empty placeholder to maintain consistent height --}}
                <div class="product-price-before" style="visibility: hidden;">&nbsp;</div>
            @endif
        </div>

        <a href={{ route('product.show', $product->slug) }} class="product-description">
            {{ Str::limit($product->name, 50) }}
        </a>

        <div class="product-rating">
            <div class="rating-stars">
                <span class="star">⭐</span>
                <span>{{ number_format($rating, 1) }}</span>
            </div>
            <span class="reviews-count">
                <i data-lucide="message-square"></i>
                <span class="review-text">{{ $reviewCount }} reviews</span>
            </span>
        </div>

        {{-- Spacer to push button down --}}
        <div class="product-info-spacer"></div>

        <button class="add-to-cart-btn" data-add-to-cart="{{ $product->id }}" data-quantity="1"
            @if ($product->isOutOfStock()) disabled @endif>
            <i data-lucide="handbag" width="18" height="18"></i>
            {{ $product->isOutOfStock() ? 'Out of Stock' : 'Add to cart' }}
        </button>
    </div>
</div>
