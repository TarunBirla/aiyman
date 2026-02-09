@extends('user.layouts.app')

@section('title', 'Reviews - ' . $product->name)

@section('content')
    <div class="reviews-page-wrapper">
        <div class="container">
            <!-- Breadcrumb -->
            {{-- <nav class="breadcrumb">
                <a href="{{ route('user.home') }}">Home</a>
                <i data-lucide="chevron-right" width="14" height="14"></i>
                @if ($product->category)
                    <a href="{{ route('products.category', $product->category->slug) }}">{{ $product->category->name }}</a>
                    <i data-lucide="chevron-right" width="14" height="14"></i>
                @endif
                <a href="{{ route('product.show', $product->slug) }}">{{ Str::limit($product->name, 30) }}</a>
                <i data-lucide="chevron-right" width="14" height="14"></i>
                <span>Reviews</span>
            </nav> --}}

            <!-- Product Reviews Section -->
            <section class="reviews-section">
                <!-- Main Reviews Content -->
                <div class="reviews-main">
                    <!-- Product Header -->
                    <div class="reviews-product-header">
                        <div class="review-photo">
                            <img src="{{ $product->thumbnail_url ?? asset('assets/images/placeholder-product.png') }}"
                                alt="{{ $product->name }}">
                        </div>
                        <div class="reviews-product-title">
                            <h1>Reviews for {{ $product->name }}</h1>
                            <div class="reviews-product-rating">
                                <div class="stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= round($ratingStats['average']))
                                            <i data-lucide="star" width="16" height="16" fill="#FFD700"
                                                stroke="#FFD700"></i>
                                        @else
                                            <i data-lucide="star" width="16" height="16" fill="#e5e5e5"
                                                stroke="#e5e5e5"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="rating-value">{{ number_format($ratingStats['average'], 1) }}</span>
                                <span class="rating-count">{{ $ordersCount }} {{ Str::plural('order', $ordersCount) }} ·
                                    {{ $ratingStats['total'] }} {{ Str::plural('review', $ratingStats['total']) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Rating Breakdown -->
                    @if ($ratingStats['total'] > 0)
                        <div class="rating-breakdown">
                            @for ($i = 5; $i >= 1; $i--)
                                @php
                                    $count = $ratingStats['breakdown'][$i];
                                    $percentage =
                                        $ratingStats['total'] > 0 ? ($count / $ratingStats['total']) * 100 : 0;
                                @endphp
                                <a href="{{ route('products.reviews', ['product' => $product->slug, 'rating' => $i, 'sort' => $sort]) }}"
                                    class="rating-bar-row {{ request('rating') == $i ? 'active' : '' }}">
                                    <span class="rating-bar-label">{{ $i }} <i data-lucide="star" width="12"
                                            height="12" fill="#FFD700" stroke="#FFD700"></i></span>
                                    <div class="rating-bar-track">
                                        <div class="rating-bar-fill" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="rating-bar-count">{{ $count }}</span>
                                </a>
                            @endfor
                            @if (request('rating'))
                                <a href="{{ route('products.reviews', ['product' => $product->slug, 'sort' => $sort]) }}"
                                    class="rating-clear-filter">
                                    <i data-lucide="x" width="14" height="14"></i> Clear filter
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Filter Bar -->
                    <div class="reviews-filter-bar">
                        <div class="filter-dropdown" id="sortDropdown">
                            <button class="filter-dropdown-btn" id="sortBtn" type="button">
                                <span id="sortLabel">
                                    @switch($sort)
                                        @case('new')
                                            New
                                        @break

                                        @case('high')
                                            Highly rated
                                        @break

                                        @case('low')
                                            Low rated
                                        @break

                                        @default
                                            Popular
                                    @endswitch
                                </span>
                                <i data-lucide="chevron-down" width="16" height="16"></i>
                            </button>
                            <div class="filter-dropdown-menu">
                                <a href="{{ route('products.reviews', array_merge(request()->except('sort', 'page'), ['product' => $product->slug, 'sort' => 'popular'])) }}"
                                    class="filter-dropdown-item {{ $sort === 'popular' ? 'active' : '' }}">Popular</a>
                                <a href="{{ route('products.reviews', array_merge(request()->except('sort', 'page'), ['product' => $product->slug, 'sort' => 'new'])) }}"
                                    class="filter-dropdown-item {{ $sort === 'new' ? 'active' : '' }}">New</a>
                                <a href="{{ route('products.reviews', array_merge(request()->except('sort', 'page'), ['product' => $product->slug, 'sort' => 'high'])) }}"
                                    class="filter-dropdown-item {{ $sort === 'high' ? 'active' : '' }}">Highly rated</a>
                                <a href="{{ route('products.reviews', array_merge(request()->except('sort', 'page'), ['product' => $product->slug, 'sort' => 'low'])) }}"
                                    class="filter-dropdown-item {{ $sort === 'low' ? 'active' : '' }}">Low rated</a>
                            </div>
                        </div>

                        <label class="filter-checkbox">
                            <input type="checkbox" id="photosOnlyFilter"
                                {{ request()->boolean('with_photos') ? 'checked' : '' }}>
                            <span class="filter-checkbox-box">
                                <i data-lucide="check" width="12" height="12"></i>
                            </span>
                            Only with photos
                        </label>
                    </div>

                    <!-- Reviews List -->
                    <div class="reviews-list" id="reviewsList">
                        @forelse($reviews as $review)
                            @include('products.partials.review-card', ['review' => $review])
                        @empty
                            <div class="reviews-empty">
                                <div class="reviews-empty-icon">
                                    <i data-lucide="message-square" width="48" height="48"></i>
                                </div>
                                <h3>No reviews yet</h3>
                                <p>Be the first to review this product</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Load More -->
                    @if ($reviews->hasMorePages())
                        <div class="reviews-load-more">
                            <button class="btn-load-more" id="loadMoreBtn"
                                data-url="{{ route('products.reviews', $product->slug) }}"
                                data-page="{{ $reviews->currentPage() + 1 }}">
                                Load more reviews
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="reviews-sidebar">
                    <div class="reviews-sidebar-card">
                        <div class="sidebar-price">
                            @if ($product->isOnSale())
                                <span class="sidebar-price-current">{{ number_format($product->sale_price, 0, '.', ' ') }}
                                    UZS</span>
                                <span class="sidebar-price-old">{{ number_format($product->price, 0, '.', ' ') }}
                                    UZS</span>
                                <span class="sidebar-discount-badge">-{{ $product->discount_percentage }}%</span>
                            @else
                                <span class="sidebar-price-current">{{ number_format($product->price, 0, '.', ' ') }}
                                    UZS</span>
                            @endif
                        </div>

                        <div class="sidebar-rating">
                            <div class="stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= round($ratingStats['average']))
                                        <i data-lucide="star" width="18" height="18" fill="#FFD700"
                                            stroke="#FFD700"></i>
                                    @else
                                        <i data-lucide="star" width="18" height="18" fill="#e5e5e5"
                                            stroke="#e5e5e5"></i>
                                    @endif
                                @endfor
                            </div>
                            <span class="sidebar-rating-value">{{ number_format($ratingStats['average'], 1) }}</span>
                            <span class="sidebar-rating-details">{{ $ordersCount }}
                                {{ Str::plural('order', $ordersCount) }} · {{ $ratingStats['total'] }}
                                {{ Str::plural('review', $ratingStats['total']) }}</span>
                        </div>

                        <button class="add-to-cart-btn" data-add-to-cart="{{ $product->id }}" data-quantity="1"
                            @if ($product->isOutOfStock()) disabled @endif>
                            <i data-lucide="handbag" width="18" height="18"></i>
                            {{ $product->isOutOfStock() ? 'Out of Stock' : 'Add to cart' }}
                        </button>

                        <a href="{{ route('product.show', $product->slug) }}" class="sidebar-link">
                            <i data-lucide="eye" width="16" height="16"></i>
                            View Product
                        </a>
                    </div>
                </aside>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sort Dropdown
            const sortDropdown = document.getElementById('sortDropdown');
            const sortBtn = document.getElementById('sortBtn');

            if (sortBtn) {
                sortBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    sortDropdown.classList.toggle('active');
                });
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (sortDropdown && !sortDropdown.contains(e.target)) {
                    sortDropdown.classList.remove('active');
                }
            });

            // Photos Only Filter
            const photosOnlyFilter = document.getElementById('photosOnlyFilter');
            if (photosOnlyFilter) {
                photosOnlyFilter.addEventListener('change', function() {
                    const url = new URL(window.location.href);
                    if (this.checked) {
                        url.searchParams.set('with_photos', '1');
                    } else {
                        url.searchParams.delete('with_photos');
                    }
                    url.searchParams.delete('page');
                    window.location.href = url.toString();
                });
            }

            // Load More Button
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const btn = this;
                    const url = new URL(btn.dataset.url, window.location.origin);
                    const currentParams = new URLSearchParams(window.location.search);

                    // Copy current params
                    currentParams.forEach((value, key) => {
                        if (key !== 'page') {
                            url.searchParams.set(key, value);
                        }
                    });
                    url.searchParams.set('page', btn.dataset.page);

                    btn.disabled = true;
                    btn.textContent = 'Loading...';

                    fetch(url.toString(), {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            const reviewsList = document.getElementById('reviewsList');
                            reviewsList.insertAdjacentHTML('beforeend', data.html);

                            if (data.hasMore) {
                                btn.dataset.page = data.nextPage;
                                btn.disabled = false;
                                btn.textContent = 'Load more reviews';
                            } else {
                                btn.parentElement.remove();
                            }

                            lucide.createIcons();
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            btn.disabled = false;
                            btn.textContent = 'Load more reviews';
                        });
                });
            }

            // Photo Lightbox
            document.querySelectorAll('.review-photo img').forEach(img => {
                img.addEventListener('click', function() {
                    openLightbox(this.src);
                });
            });

            lucide.createIcons();
        });

        function openLightbox(src) {
            const lightbox = document.createElement('div');
            lightbox.className = 'photo-lightbox';
            lightbox.innerHTML = `
        <div class="lightbox-overlay" onclick="closeLightbox()"></div>
        <div class="lightbox-content">
            <img src="${src}" alt="Review photo">
            <button class="lightbox-close" onclick="closeLightbox()">
                <i data-lucide="x" width="24" height="24"></i>
            </button>
        </div>
    `;
            document.body.appendChild(lightbox);
            document.body.style.overflow = 'hidden';
            lucide.createIcons();
        }

        function closeLightbox() {
            const lightbox = document.querySelector('.photo-lightbox');
            if (lightbox) {
                lightbox.remove();
                document.body.style.overflow = '';
            }
        }

        function addToCart(productId) {
            // Your add to cart logic here
            console.log('Add to cart:', productId);
        }
    </script>
@endpush

@push('styles')
    <style>
        /* ========================================
            PRODUCT REVIEWS PAGE
            ======================================== */

        .reviews-section {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            align-items: start;
        }

        /* Product Header */
        .reviews-product-header {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 1px solid #e5e5e5;
            margin-bottom: 25px;
        }

        .reviews-product-title {
            flex: 1;
        }

        .reviews-product-title h1 {
            font-size: 18px;
            font-weight: 500;
            color: #333;
            line-height: 1.5;
            margin: 0 0 12px 0;
        }

        .reviews-product-rating {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .reviews-product-rating .stars {
            display: flex;
            gap: 2px;
            color: #FFD700;
        }

        .reviews-product-rating .rating-value {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .reviews-product-rating .rating-count {
            font-size: 14px;
            color: #7c7e8d;
        }

        /* Reviews Main Content */
        .reviews-main {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        /* Reviews Sidebar */
        .reviews-sidebar {
            position: sticky;
            top: 100px;
        }

        .reviews-sidebar-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        .sidebar-price {
            margin-bottom: 15px;
        }

        .sidebar-price-current {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        .sidebar-price-old {
            font-size: 14px;
            color: #ec3336;
            text-decoration: line-through;
            margin-left: 10px;
        }

        .sidebar-discount-badge {
            display: inline-block;
            background: #39C85D;
            color: white;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 4px;
            margin-left: 10px;
        }

        .sidebar-rating {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 15px;
            padding-bottom: 15px;
            border-top: 1px solid #f0f0f0;
        }

        .sidebar-rating .stars {
            display: flex;
            gap: 2px;
            color: #FFD700;
        }

        .sidebar-rating-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .sidebar-rating-details {
            font-size: 13px;
            color: #7c7e8d;
        }

        .sidebar-btn {
            width: 100%;
            padding: 14px 20px;
            background: #06d3db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .sidebar-btn:hover {
            background: #05bcc4;
        }

        /* Filter Bar */
        .reviews-filter-bar {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filter-dropdown {
            position: relative;
        }

        .filter-dropdown-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            font-size: 14px;
            color: #333;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-dropdown-btn:hover {
            border-color: #06d3db;
        }

        .filter-dropdown-btn i {
            color: #7c7e8d;
            transition: transform 0.3s ease;
        }

        .filter-dropdown.active .filter-dropdown-btn i {
            transform: rotate(180deg);
        }

        .filter-dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 160px;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: none;
            z-index: 100;
            margin-top: 5px;
            overflow: hidden;
        }

        .filter-dropdown.active .filter-dropdown-menu {
            display: block;
        }

        .filter-dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
            color: #333;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-dropdown-item:hover {
            background: #f5f5f5;
            color: #06d3db;
        }

        .filter-dropdown-item.active {
            background: #f0f8ff;
            color: #4a5495;
            font-weight: 500;
        }

        .filter-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
            color: #333;
        }

        .filter-checkbox input {
            display: none;
        }

        .filter-checkbox-box {
            width: 18px;
            height: 18px;
            border: 2px solid #e5e5e5;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .filter-checkbox:hover .filter-checkbox-box {
            border-color: #06d3db;
        }

        .filter-checkbox input:checked+.filter-checkbox-box {
            background: #06d3db;
            border-color: #06d3db;
        }

        .filter-checkbox input:checked+.filter-checkbox-box i {
            color: white;
        }

        .filter-checkbox-box i {
            width: 12px;
            height: 12px;
            color: transparent;
        }

        /* Reviews List */
        .reviews-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* Review Card */
        .review-card {
            padding-bottom: 25px;
            border-bottom: 1px solid #f0f0f0;
        }

        .review-card:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .review-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .review-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .review-author-avatar {
            width: 40px;
            height: 40px;
            background: #f0f0f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 16px;
        }

        .review-author-info {
            display: flex;
            flex-direction: column;
        }

        .review-author-name {
            font-size: 15px;
            font-weight: 600;
            color: #333;
        }

        .review-date {
            font-size: 13px;
            color: #7c7e8d;
        }

        .review-rating {
            display: flex;
            gap: 3px;
        }

        .review-rating .star {
            color: #FFD700;
        }

        .review-rating .star.empty {
            color: #e5e5e5;
        }

        /* Review Content */
        .review-content {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .review-section {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .review-section-label {
            font-size: 13px;
            font-weight: 600;
            color: #7c7e8d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .review-section-text {
            font-size: 14px;
            color: #333;
            line-height: 1.6;
        }

        /* Review Photos */
        .review-photos {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 5px;
        }

        .review-photo {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            background: #f5f5f5;
            transition: transform 0.3s ease;
        }

        .review-photo:hover {
            transform: scale(1.05);
        }

        .review-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Seller Response */
        .seller-response {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            border-left: 3px solid #4a5495;
        }

        .seller-response-header {
            font-size: 13px;
            font-weight: 600;
            color: #4a5495;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .seller-response-text {
            font-size: 14px;
            color: #555;
            line-height: 1.5;
        }

        /* Load More Button */
        .reviews-load-more {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .btn-load-more {
            padding: 12px 30px;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-load-more:hover {
            border-color: #06d3db;
            color: #06d3db;
        }

        /* ========================================
            REVIEWS PAGE RESPONSIVE STYLES
            ======================================== */

        @media (max-width: 1024px) {
            .reviews-section {
                grid-template-columns: 1fr 300px;
                gap: 25px;
            }
        }

        @media (max-width: 900px) {
            .reviews-section {
                grid-template-columns: 1fr;
            }

            .reviews-sidebar {
                position: static;
                order: -1;
            }

            .reviews-sidebar-card {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 15px;
            }

            .sidebar-price {
                margin-bottom: 0;
            }

            .sidebar-rating {
                border-top: none;
                padding-top: 0;
            }

            .sidebar-btn {
                margin-top: 0;
                width: auto;
                padding: 12px 25px;
            }
        }

        @media (max-width: 768px) {
            .reviews-section {
                margin: 20px auto;
                padding: 0 15px;
            }

            .reviews-main {
                padding: 20px;
            }

            .reviews-product-header {
                flex-direction: column;
                gap: 15px;
            }

            .reviews-product-title h1 {
                font-size: 16px;
            }

            .reviews-filter-bar {
                gap: 15px;
            }

            .reviews-sidebar-card {
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
            }

            .sidebar-btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .reviews-main {
                padding: 15px;
            }

            .reviews-sidebar-card {
                padding: 15px;
            }

            .sidebar-price-current {
                font-size: 20px;
            }

            .review-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .review-photo {
                width: 70px;
                height: 70px;
            }

            .filter-dropdown-btn {
                padding: 8px 12px;
                font-size: 13px;
            }

            .filter-checkbox {
                font-size: 13px;
            }
        }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 0;
            font-size: 0.85rem;
            color: #6b7280;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: #6b7280;
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb a:hover {
            color: #06d3db;
        }

        .breadcrumb span {
            color: #1f2937;
        }

        /* Rating Breakdown */
        .rating-breakdown {
            background: #f9fafb;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .rating-bar-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.2s;
        }

        .rating-bar-row:hover {
            background: #f3f4f6;
        }

        .rating-bar-row.active {
            background: #e6fafb;
        }

        .rating-bar-label {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.85rem;
            color: #374151;
            min-width: 40px;
        }

        .rating-bar-track {
            flex: 1;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }

        .rating-bar-fill {
            height: 100%;
            background: #06d3db;
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .rating-bar-count {
            font-size: 0.8rem;
            color: #9ca3af;
            min-width: 30px;
            text-align: right;
        }

        .rating-clear-filter {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 0.75rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.8rem;
            color: #dc2626;
            background: #fee2e2;
            border-radius: 4px;
            text-decoration: none;
        }

        .rating-clear-filter:hover {
            background: #fecaca;
        }

        /* Verified Badge */
        .review-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.7rem;
            font-weight: 500;
            color: #059669;
            background: #d1fae5;
            padding: 2px 8px;
            border-radius: 4px;
        }

        /* Additional Ratings */
        .review-additional-ratings {
            display: flex;
            gap: 1.5rem;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 1px solid #f3f4f6;
        }

        .additional-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .additional-rating-label {
            font-size: 0.8rem;
            color: #6b7280;
        }

        .additional-rating-stars {
            display: flex;
            gap: 2px;
        }

        /* Advantages & Disadvantages */
        .review-section.advantages .review-section-label {
            color: #059669;
        }

        .review-section.disadvantages .review-section-label {
            color: #dc2626;
        }

        .review-section-label i,
        .review-section-label svg {
            vertical-align: middle;
            margin-right: 4px;
        }

        /* Seller Response Date */
        .seller-response-date {
            font-size: 0.75rem;
            color: #9ca3af;
            margin-left: auto;
        }

        /* Reviews Empty State */
        .reviews-empty {
            text-align: center;
            padding: 4rem 2rem;
        }

        .reviews-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: #f3f4f6;
            border-radius: 50%;
            color: #9ca3af;
            margin-bottom: 1.5rem;
        }

        .reviews-empty-icon .lucide-message-square {
            width: 24px;
            height: 24px;
        }

        .reviews-empty h3 {
            font-size: 1.1rem;
            color: #374151;
            margin: 0 0 0.5rem;
        }

        .reviews-empty p {
            color: #6b7280;
            margin: 0;
        }

        /* Sidebar Link */
        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 0.75rem;
            padding: 0.625rem 1rem;
            color: #06d3db;
            border: 1px solid #06d3db;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            width: 100%;
        }

        .sidebar-link:hover {
            background: #e6fafb;
        }

        /* Sidebar Button Disabled */
        .sidebar-btn.disabled {
            background: #d1d5db;
            cursor: not-allowed;
        }

        /* Photo Lightbox */
        .photo-lightbox {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lightbox-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.9);
        }

        .lightbox-content {
            position: relative;
            max-width: 90vw;
            max-height: 90vh;
        }

        .lightbox-content img {
            max-width: 100%;
            max-height: 90vh;
            border-radius: 8px;
        }

        .lightbox-close {
            position: absolute;
            top: -40px;
            right: 0;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            padding: 8px;
        }

        .lightbox-close:hover {
            color: #06d3db;
        }

        /* Filter Dropdown as Links */
        .filter-dropdown-menu a.filter-dropdown-item {
            display: block;
            padding: 0.625rem 1rem;
            color: #374151;
            text-decoration: none;
            transition: background 0.2s;
        }

        .filter-dropdown-menu a.filter-dropdown-item:hover {
            background: #f3f4f6;
        }

        .filter-dropdown-menu a.filter-dropdown-item.active {
            background: #e6fafb;
            color: #06d3db;
        }

        /* Review Photo Cursor */
        .review-photo {
            cursor: pointer;
        }

        .review-photo img {
            transition: transform 0.2s;
        }

        .review-photo:hover img {
            transform: scale(1.05);
        }

        /* ========================================
                   RESPONSIVE
                   ======================================== */
        @media (max-width: 768px) {
            .rating-breakdown {
                padding: 0.75rem;
            }

            .rating-bar-row {
                padding: 0.375rem;
            }

            .review-additional-ratings {
                flex-direction: column;
                gap: 0.5rem;
            }

            .verified-badge {
                order: -1;
                margin-left: 0;
            }

            .review-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.25rem;
            }
        }
    </style>
@endpush
