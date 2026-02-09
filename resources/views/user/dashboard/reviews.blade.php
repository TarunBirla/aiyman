@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <h2 class="content-title">My Reviews</h2>

    <!-- Review Tabs -->
    <div class="reviews-tabs">
        <button class="review-tab" id="awaitingTab">
            Awaiting evaluation
            @if ($pendingReviews->count() > 0)
                <span class="tab-count">{{ $pendingReviews->count() }}</span>
            @endif
        </button>
        <button class="review-tab active" id="ratedTab">
            Already rated
            @if ($approvedReviews->count() > 0)
                <span class="tab-count">{{ $approvedReviews->count() }}</span>
            @endif
        </button>
    </div>

    <!-- Already Rated Reviews Container -->
    <div class="reviews-container" id="ratedReviews">
        @forelse($approvedReviews as $review)
            <div class="review-card">
                <div class="review-content">
                    <div class="review-product-image">
                        @if ($review->product && $review->product->thumbnail_url)
                            <img src="{{ $review->product->thumbnail_url }}" alt="{{ $review->product->name }}">
                        @else
                            <img src="{{ asset('assets/images/placeholder-product.png') }}" alt="Product">
                        @endif
                    </div>
                    <div class="review-product-details">
                        <div class="review-product-title">
                            @if ($review->product)
                                <a href="{{ route('product.show', $review->product->slug) }}">
                                    Reviews of {{ $review->product->name }}
                                </a>
                            @else
                                Product no longer available
                            @endif
                        </div>
                        <div class="star-rating" data-rating="{{ $review->product_rating }}">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $review->product_rating)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="star-filled">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                        </polygon>
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="star-empty">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                        </polygon>
                                    </svg>
                                @endif
                            @endfor
                        </div>
                        <div class="status-badge status-approved">
                            <i data-lucide="check-circle" width="14" height="14"></i>
                            Approved
                        </div>
                    </div>
                </div>
                <div class="review-details">
                    @if ($review->advantages)
                        <div class="review-section">
                            <div class="review-section-title">
                                <i data-lucide="thumbs-up"></i>
                                Advantages:
                            </div>
                            <div class="review-section-content">{{ $review->advantages }}</div>
                        </div>
                    @endif
                    @if ($review->disadvantages)
                        <div class="review-section">
                            <div class="review-section-title">
                                <i data-lucide="thumbs-down"></i>
                                Disadvantages:
                            </div>
                            <div class="review-section-content">{{ $review->disadvantages }}</div>
                        </div>
                    @endif
                    @if ($review->comment)
                        <div class="review-section">
                            <div class="review-section-title">
                                <i data-lucide="message-circle"></i>
                                Comment:
                            </div>
                            <div class="review-section-content">{{ $review->comment }}</div>
                        </div>
                    @endif
                    @if ($review->photos->count() > 0)
                        <div class="review-section">
                            <div class="review-section-title">
                                <i data-lucide="image"></i>
                                Photos:
                            </div>
                            <div class="review-photos">
                                @foreach ($review->photos as $photo)
                                    <img src="{{ $photo->url }}" alt="Review photo" class="review-photo-thumb">
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Vendor Response Section --}}
                @if ($review->vendor_response)
                    <div class="vendor-response">
                        <div class="vendor-response-header">
                            <div class="vendor-response-icon">
                                <i data-lucide="store" width="20" height="20"></i>
                            </div>
                            <div class="vendor-response-info">
                                <span class="vendor-response-label">Seller's Response</span>
                                <span
                                    class="vendor-response-name">{{ $review->product->vendor->business_name ?? 'Seller' }}</span>
                            </div>
                            @if ($review->vendor_responded_at)
                                <span
                                    class="vendor-response-date">{{ $review->vendor_responded_at->format('d M Y') }}</span>
                            @endif
                        </div>
                        <div class="vendor-response-content">
                            {{ $review->vendor_response }}
                        </div>
                    </div>
                @endif

                <div class="review-footer">
                    <div class="review-date">Posted: {{ $review->created_at->format('d M Y') }}</div>
                    @if ($review->vendor_response)
                        <div class="response-indicator">
                            <i data-lucide="message-square" width="14" height="14"></i>
                            Seller replied
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i data-lucide="star" width="48" height="48"></i>
                <p>You haven't written any approved reviews yet.</p>
            </div>
        @endforelse
    </div>

    <!-- Awaiting Evaluation Reviews Container -->
    <div class="reviews-container" id="awaitingReviews" style="display: none;">
        @forelse($pendingReviews as $review)
            <div class="review-card">
                <div class="review-content">
                    <div class="review-product-image">
                        @if ($review->product && $review->product->thumbnail_url)
                            <img src="{{ $review->product->thumbnail_url }}" alt="{{ $review->product->name }}">
                        @else
                            <img src="{{ asset('assets/images/placeholder-product.png') }}" alt="Product">
                        @endif
                    </div>
                    <div class="review-product-details">
                        <div class="review-product-title">
                            @if ($review->product)
                                {{ $review->product->name }}
                            @else
                                Product no longer available
                            @endif
                        </div>
                        <div class="star-rating" data-rating="{{ $review->product_rating }}">
                            @for ($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" width="16" height="16"
                                    class="{{ $i > $review->product_rating ? 'empty' : '' }}"></i>
                            @endfor
                        </div>
                        <div class="status-badge status-pending">
                            <i data-lucide="clock" width="14" height="14"></i>
                            Pending approval
                        </div>
                    </div>
                </div>
                <div class="review-details">
                    @if ($review->advantages)
                        <div class="review-section">
                            <div class="review-section-title">
                                <i data-lucide="thumbs-up"></i>
                                Advantages:
                            </div>
                            <div class="review-section-content">{{ $review->advantages }}</div>
                        </div>
                    @endif
                    @if ($review->disadvantages)
                        <div class="review-section">
                            <div class="review-section-title">
                                <i data-lucide="thumbs-down"></i>
                                Disadvantages:
                            </div>
                            <div class="review-section-content">{{ $review->disadvantages }}</div>
                        </div>
                    @endif
                    @if ($review->comment)
                        <div class="review-section">
                            <div class="review-section-title">
                                <i data-lucide="message-circle"></i>
                                Comment:
                            </div>
                            <div class="review-section-content">{{ $review->comment }}</div>
                        </div>
                    @endif
                    @if ($review->photos->count() > 0)
                        <div class="review-section">
                            <div class="review-section-title">
                                <i data-lucide="image"></i>
                                Photos:
                            </div>
                            <div class="review-photos">
                                @foreach ($review->photos as $photo)
                                    <img src="{{ $photo->url }}" alt="Review photo" class="review-photo-thumb">
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                <div class="review-footer">
                    <div class="review-date">Posted: {{ $review->created_at->format('d M Y') }}</div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i data-lucide="clock" width="48" height="48"></i>
                <p>No reviews awaiting evaluation.</p>
            </div>
        @endforelse
    </div>
@endsection

@push('dashboard-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tabs
            const awaitingTab = document.getElementById('awaitingTab');
            const ratedTab = document.getElementById('ratedTab');
            const awaitingReviews = document.getElementById('awaitingReviews');
            const ratedReviews = document.getElementById('ratedReviews');

            if (awaitingTab && ratedTab) {
                awaitingTab.addEventListener('click', () => {
                    awaitingTab.classList.add('active');
                    ratedTab.classList.remove('active');
                    awaitingReviews.style.display = 'grid';
                    ratedReviews.style.display = 'none';
                });

                ratedTab.addEventListener('click', () => {
                    ratedTab.classList.add('active');
                    awaitingTab.classList.remove('active');
                    ratedReviews.style.display = 'grid';
                    awaitingReviews.style.display = 'none';
                });
            }

            // Re-initialize Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush


@push('styles')
    <style>
        /* ========================================
       VENDOR RESPONSE STYLES
       ======================================== */

        .vendor-response {
            margin-top: 1rem;
            padding: 1rem;
            background: linear-gradient(135deg, #edfcfd 0%, #e6fafb 100%);
            border: 1px solid #a5eff2;
            border-radius: 12px;
            border-left: 4px solid #06d3db;
        }

        .vendor-response-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #c5f4f6;
        }

        .vendor-response-icon {
            width: 40px;
            height: 40px;
            background-color: #06d3db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .vendor-response-icon svg,
        .vendor-response-icon i {
            color: #ffffff;
        }

        .vendor-response-info {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
        }

        .vendor-response-label {
            font-size: 0.75rem;
            color: #05a8af;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .vendor-response-name {
            font-size: 0.9375rem;
            font-weight: 600;
            color: #047a7f;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .vendor-response-date {
            font-size: 0.8125rem;
            color: #6b7280;
            white-space: nowrap;
        }

        .vendor-response-content {
            font-size: 0.9375rem;
            line-height: 1.6;
            color: #374151;
            white-space: pre-line;
        }

        /* Response Indicator in Footer */
        .response-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.8125rem;
            color: #06d3db;
            font-weight: 500;
        }

        .response-indicator svg,
        .response-indicator i {
            color: #06d3db;
        }

        /* ========================================
       REVIEWS CONTAINER - FIX CARD HEIGHT
       ======================================== */

        /* .reviews-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        } */

        /* If you want 2-column grid on larger screens, use this instead:
    .reviews-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1rem;
        align-items: start;
    }
    */

        .review-card {
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.25rem;
            transition: box-shadow 0.2s ease;
        }

        .review-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Review Footer - push to bottom */
        .review-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }

        /* ========================================
       RESPONSIVE ADJUSTMENTS
       ======================================== */

        @media (max-width: 640px) {
            .vendor-response {
                padding: 0.875rem;
            }

            .vendor-response-header {
                flex-wrap: wrap;
            }

            .vendor-response-icon {
                width: 36px;
                height: 36px;
            }

            .vendor-response-icon svg,
            .vendor-response-icon i {
                width: 18px;
                height: 18px;
            }

            .vendor-response-name {
                font-size: 0.875rem;
            }

            .vendor-response-date {
                width: 100%;
                margin-top: 0.5rem;
                padding-left: 48px;
            }

            .vendor-response-content {
                font-size: 0.875rem;
            }

            .review-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
        
        .lucide-message-square {
            fill: #06d3db !important;
        }
    </style>
@endpush
