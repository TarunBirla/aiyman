<div class="review-card" data-has-photo="{{ $review->photos->count() > 0 ? 'true' : 'false' }}"
    data-rating="{{ $review->product_rating }}">
    <div class="review-header">
        <div class="review-author">
            <div class="review-author-avatar"
                style="background-color: {{ sprintf('#%06X', crc32($review->reviewer_name) & 0xffffff) }}">
                {{ strtoupper(substr($review->reviewer_name, 0, 1)) }}
            </div>
            <div class="review-author-info">
                <span class="review-author-name">{{ $review->reviewer_name }}</span>
                <div class="review-meta">
                    <span class="review-date">{{ $review->created_at->format('F d, Y') }}</span>
                    @if ($review->is_verified_purchase)
                        <span class="verified-badge">
                            <i data-lucide="badge-check" width="14" height="14"></i>
                            Verified Purchase
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="review-rating">
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $review->product_rating)
                    <i data-lucide="star" width="16" height="16" fill="#FFD700" stroke="#FFD700"
                        class="star"></i>
                @else
                    <i data-lucide="star" width="16" height="16" fill="#e5e5e5" stroke="#e5e5e5"
                        class="star empty"></i>
                @endif
            @endfor
        </div>
    </div>

    <div class="review-content">
        {{-- Comment --}}
        @if ($review->comment)
            <div class="review-section">
                <span class="review-section-label">Comment</span>
                <p class="review-section-text">{{ $review->comment }}</p>
            </div>
        @endif

        {{-- Advantages --}}
        @if ($review->advantages)
            <div class="review-section advantages">
                <span class="review-section-label">
                    <i data-lucide="plus-circle" width="14" height="14"></i>
                    Advantages
                </span>
                <p class="review-section-text">{{ $review->advantages }}</p>
            </div>
        @endif

        {{-- Disadvantages --}}
        @if ($review->disadvantages)
            <div class="review-section disadvantages">
                <span class="review-section-label">
                    <i data-lucide="minus-circle" width="14" height="14"></i>
                    Disadvantages
                </span>
                <p class="review-section-text">{{ $review->disadvantages }}</p>
            </div>
        @endif

        {{-- Additional Ratings --}}
        {{-- @if ($review->service_rating || $review->delivery_rating)
            <div class="review-additional-ratings">
                @if ($review->service_rating)
                    <div class="additional-rating">
                        <span class="additional-rating-label">Service</span>
                        <div class="additional-rating-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $review->service_rating)
                                    <i data-lucide="star" width="12" height="12" fill="#FFD700"
                                        stroke="#FFD700"></i>
                                @else
                                    <i data-lucide="star" width="12" height="12" fill="#e5e5e5"
                                        stroke="#e5e5e5"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                @endif
                @if ($review->delivery_rating)
                    <div class="additional-rating">
                        <span class="additional-rating-label">Delivery</span>
                        <div class="additional-rating-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $review->delivery_rating)
                                    <i data-lucide="star" width="12" height="12" fill="#FFD700"
                                        stroke="#FFD700"></i>
                                @else
                                    <i data-lucide="star" width="12" height="12" fill="#e5e5e5"
                                        stroke="#e5e5e5"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                @endif
            </div>
        @endif --}}

        {{-- Photos --}}
        @if ($review->photos->count() > 0)
            <div class="review-photos">
                @foreach ($review->photos as $photo)
                    <div class="review-photo">
                        <img src="{{ $photo->url }}" alt="Review photo" loading="lazy">
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Vendor Response --}}
        @if ($review->hasVendorResponse())
            <div class="seller-response">
                <div class="seller-response-header">
                    <i data-lucide="store" width="14" height="14"></i>
                    Seller's response
                    @if ($review->vendor_responded_at)
                        <span class="seller-response-date">{{ $review->vendor_responded_at->format('M d, Y') }}</span>
                    @endif
                </div>
                <p class="seller-response-text">{{ $review->vendor_response }}</p>
            </div>
        @endif
    </div>
</div>
