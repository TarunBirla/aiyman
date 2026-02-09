@extends('user.layouts.app')

@section('title', $product->name)

@section('content')
    <!-- Product View Section -->
    <div class="product-view-container">
        <div class="product-view">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="main-image-container">
                    @if ($product->images->count() > 1)
                        <button class="image-nav-btn prev" id="imgPrev">
                            <i data-lucide="chevron-left" width="20" height="20"></i>
                        </button>
                        <button class="image-nav-btn next" id="imgNext">
                            <i data-lucide="chevron-right" width="20" height="20"></i>
                        </button>
                    @endif
                    <button class="share-btn" id="shareBtn">
                        <i data-lucide="share-2" width="18" height="18"></i>
                    </button>
                    <button class="wishlist-btn" data-product-id="{{ $product->id }}">
                        <i data-lucide="heart" width="18" height="18"></i>
                    </button>
                    @php
                        $mainImage = $product->thumbnail ?? $product->images->first();
                    @endphp
                    <img src="{{ $mainImage ? $mainImage->url : asset('images/placeholder-product.png') }}"
                        alt="{{ $product->name }}" class="main-image" id="mainProductImage">
                </div>

                @if ($product->images->count() > 0)
                    <div class="thumbnail-list">
                        @foreach ($product->images as $index => $image)
                            <div class="thumbnail {{ $index === 0 ? 'active' : '' }}" data-img="{{ $image->url }}"
                                data-index="{{ $index }}">
                                <img src="{{ $image->url }}" alt="{{ $image->alt_text ?? $product->name }}">
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="product-rating-bottom">
                    <span class="star">⭐</span>
                    <span class="rating-value">{{ number_format($averageRating, 1) }}</span>
                    <a href="{{ route('products.reviews', $product->slug) }}" class="reviews-link">{{ number_format($reviewCount) }} (Reviews)</a>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info-section">
                <h1 class="product-main-title">{{ $product->name }}</h1>

                <div class="product-meta-info">
                    <div class="meta-rating">
                        <span class="stars">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= round($averageRating))
                                ⭐@else☆
                                @endif
                            @endfor
                        </span>
                        <span>{{ number_format($averageRating, 1) }}</span>
                    </div>
                    <span class="meta-reviews">{{ number_format($reviewCount) }} (Reviews)</span>
                </div>

                <div class="product-tags">
                    <button class="product-tag active">
                        <i data-lucide="shield-check"></i>
                        Quality guarantee
                    </button>
                    <button class="product-tag">
                        <i data-lucide="message-circle"></i>
                        Free consultation
                    </button>
                    @if ($product->requires_prescription)
                        <button class="product-tag prescription-tag">
                            <i data-lucide="file-text"></i>
                            Prescription required
                        </button>
                    @endif
                </div>

                <div class="price-block">
                    @if ($product->isOnSale())
                        <span class="current-price">{{ number_format($product->sale_price, 0, '.', ' ') }} UZS</span>
                        <span class="old-price">{{ number_format($product->price, 0, '.', ' ') }} UZS</span>
                    @else
                        <span class="current-price">{{ number_format($product->price, 0, '.', ' ') }} UZS</span>
                    @endif
                </div>

                {{-- Stock Status --}}
                @if ($product->isOutOfStock())
                    <div class="stock-status out-of-stock">
                        <i data-lucide="x-circle" width="16" height="16"></i>
                        Out of Stock
                    </div>
                @elseif($product->isLowStock())
                    <div class="stock-status low-stock">
                        <i data-lucide="alert-circle" width="16" height="16"></i>
                        Only {{ $product->quantity }} left in stock
                    </div>
                @else
                    <div class="stock-status in-stock">
                        <i data-lucide="check-circle" width="16" height="16"></i>
                        In Stock
                    </div>
                @endif

                <div class="quantity-row">
                    <span class="quantity-label">Quantity:</span>
                    <div class="quantity-selector">
                        <button class="qty-btn" id="qtyMinus" {{ $product->isOutOfStock() ? 'disabled' : '' }}>−</button>
                        <input type="number" class="qty-input" id="qtyInput" value="1" min="1"
                            max="{{ min($product->quantity, 99) }}" {{ $product->isOutOfStock() ? 'disabled' : '' }}>
                        <button class="qty-btn" id="qtyPlus" {{ $product->isOutOfStock() ? 'disabled' : '' }}>+</button>
                    </div>
                </div>

                <div class="action-buttons">
                    @if ($product->isOutOfStock())
                        <button class="btn-add-cart disabled" disabled>
                            <i data-lucide="handbag" width="20" height="20"></i>
                            Out of Stock
                        </button>
                    @else
                        {{-- IMPORTANT: Using data-product-add instead of data-add-to-cart to prevent CartManager auto-handling --}}
                        <button class="btn-add-cart {{ $product->requires_prescription ? 'btn-prescription' : '' }}"
                            data-product-add="{{ $product->id }}" id="addToCartBtn">
                            <i data-lucide="handbag" width="20" height="20"></i>
                            <span>Add to cart</span>
                        </button>
                        @if ($product->requires_prescription)
                            <p class="prescription-note">* Prescription will be verified before delivery</p>
                        @endif
                    @endif
                    <a href="#" class="btn-buy-now" id="buyNowBtn"
                        {{ $product->isOutOfStock() ? 'style=pointer-events:none;opacity:0.5' : '' }}>
                        Buy Now
                    </a>
                </div>
            </div>

            <!-- Delivery Card -->
            <div class="delivery-card">
                <div class="delivery-item">
                    <div class="delivery-header">
                        <i data-lucide="truck"></i>
                        <span class="delivery-title">Delivery from 1 day</span>
                        <span class="delivery-badge">{{ $product->vendor->business_name ?? 'AIYMAN' }}</span>
                    </div>
                    <span class="delivery-subtitle">To the point of issue or by courier</span>
                </div>

                <div class="delivery-divider"></div>

                <div class="delivery-item">
                    <div class="delivery-header">
                        <i data-lucide="shield-check"></i>
                        <span class="delivery-title">Secure payment in a convenient way</span>
                    </div>
                    <span class="delivery-subtitle">Pay by card or cash</span>
                    <div class="payment-methods">
                        <img src="{{ asset('assets/payment.png') }}" alt="Payment Methods">
                    </div>
                </div>

                <div class="article-row">
                    <span class="article-label">Article</span>
                    <span class="article-value">{{ $product->sku }}</span>
                </div>

                @if ($product->manufacturer)
                    <div class="article-row">
                        <span class="article-label">Manufacturer</span>
                        <span class="article-value">{{ $product->manufacturer }}</span>
                    </div>
                @endif

                @if ($product->brand)
                    <div class="article-row">
                        <span class="article-label">Brand</span>
                        <span class="article-value">{{ $product->brand }}</span>
                    </div>
                @endif

                @if ($product->dosage_form)
                    <div class="article-row">
                        <span class="article-label">Form</span>
                        <span
                            class="article-value">{{ \App\Models\Product::DOSAGE_FORMS[$product->dosage_form] ?? $product->dosage_form }}</span>
                    </div>
                @endif

                @if ($product->expiry_date)
                    <div class="article-row">
                        <span class="article-label">Expiry Date</span>
                        <span class="article-value {{ $product->isExpiringSoon() ? 'text-warning' : '' }}">
                            {{ $product->expiry_date->format('M d, Y') }}
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    @if ($product->approvedReviews->count() > 0)
        <section class="reviews-section" id="reviews">
            <h2 class="section-title-product">Customer Reviews ({{ $reviewCount }})</h2>

            <div class="reviews-grid">
                @foreach ($product->approvedReviews as $review)
                    <div class="review-card">
                        <div class="review-header">
                            <div>
                                <div class="reviewer-name">{{ $review->reviewer_name }}</div>
                                <div class="review-date">{{ $review->created_at->format('d/m/Y') }}</div>
                                @if ($review->is_verified_purchase)
                                    <span class="verified-badge">
                                        <i data-lucide="check-circle" width="12" height="12"></i>
                                        Verified Purchase
                                    </span>
                                @endif
                            </div>
                            <div class="review-stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $review->product_rating)
                                    ⭐@else☆
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <div class="review-content-card">
                            @if ($review->advantages)
                                <div class="review-field">
                                    <span class="review-field-label">Advantages:</span>
                                    <span class="review-field-text">{{ $review->advantages }}</span>
                                </div>
                            @endif
                            @if ($review->disadvantages)
                                <div class="review-field">
                                    <span class="review-field-label">Disadvantages:</span>
                                    <span class="review-field-text">{{ $review->disadvantages }}</span>
                                </div>
                            @endif
                            @if ($review->comment)
                                <div class="review-field">
                                    <span class="review-field-label">Comment:</span>
                                    <span class="review-field-text">{{ $review->comment }}</span>
                                </div>
                            @endif
                            @if ($review->photos->count() > 0)
                                <div class="review-photos">
                                    @foreach ($review->photos as $photo)
                                        <img src="{{ $photo->url }}" alt="Review photo" class="review-photo">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($reviewCount > 4)
                <a href="{{ route('product.reviews', $product) }}" class="btn-see-all-reviews">
                    See all {{ $reviewCount }} reviews
                </a>
            @endif
        </section>
    @else
        <section class="reviews-section" id="reviews">
            <h2 class="section-title-product">Customer Reviews</h2>
            <div class="no-reviews">
                <i data-lucide="message-square" width="48" height="48" class="lucide-icon-review"></i>
                <p>No reviews yet. Be the first to review this product!</p>
            </div>
        </section>
    @endif

    <!-- Description Section - FULLY DYNAMIC -->
    @if ($product->descriptions->count() > 0 || $product->short_description)
        <section class="description-section">
            <div class="description-container">
                <div class="description-tabs">
                    {{-- Always show Overview tab if short_description exists --}}
                    @if ($product->short_description)
                        <button class="desc-tab active" data-tab="overview">Overview</button>
                    @endif

                    {{-- Dynamic tabs from ProductDescription model --}}
                    @foreach ($product->descriptions as $index => $description)
                        <button class="desc-tab {{ !$product->short_description && $index === 0 ? 'active' : '' }}"
                            data-tab="desc-{{ $description->id }}">
                            {{ $description->title }}
                        </button>
                    @endforeach
                </div>

                <div class="description-content">
                    {{-- Overview Panel (from short_description) --}}
                    @if ($product->short_description)
                        <div class="desc-panel active" id="overview">
                            <div class="desc-text">{{ $product->short_description }}</div>

                            {{-- Additional product info --}}
                            @if ($product->dosage)
                                <div class="product-detail-row">
                                    <strong>Dosage:</strong> {{ $product->dosage }}
                                </div>
                            @endif
                            @if ($product->ingredients)
                                <div class="product-detail-row">
                                    <strong>Ingredients:</strong> {{ $product->ingredients }}
                                </div>
                            @endif
                            @if ($product->warnings)
                                <div class="warning-box">
                                    <i data-lucide="alert-triangle" width="20" height="20"></i>
                                    <div>
                                        <strong>Warnings:</strong>
                                        <div class="desc-text">{{ $product->warnings }}</div>
                                    </div>
                                </div>
                            @endif
                            @if ($product->storage_instructions)
                                <div class="product-detail-row">
                                    <strong>Storage:</strong> {{ $product->storage_instructions }}
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Dynamic Panels from ProductDescription model --}}
                    @foreach ($product->descriptions as $index => $description)
                        <div class="desc-panel {{ !$product->short_description && $index === 0 ? 'active' : '' }}"
                            id="desc-{{ $description->id }}">
                            {{-- <h3 class="desc-title">{{ $description->title }}</h3> --}}
                            <div class="desc-html-content">
                                {!! $description->content !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Similar Products Section -->
    @if ($similarProducts->count() > 0)
        <div class="top-selling-section">
            <h2 class="section-title-home">Similar products</h2>
            <div class="products-grid">
                @foreach ($similarProducts as $similarProduct)
                    <x-product-card :product="$similarProduct" />
                @endforeach
            </div>
        </div>
    @endif

    <!-- Recommended Products Section -->
    @if ($recommendedProducts->count() > 0)
        <div class="top-selling-section">
            <h2 class="section-title-home">We also recommend</h2>
            <div class="products-grid">
                @foreach ($recommendedProducts as $recommendedProduct)
                    <x-product-card :product="$recommendedProduct" />
                @endforeach
            </div>
        </div>
    @endif

    {{-- Share Modal --}}
    <div class="share-modal" id="shareModal">
        <div class="share-modal-content">
            <button class="share-modal-close" id="shareModalClose">
                <i data-lucide="x" width="24" height="24"></i>
            </button>
            <h3>Share this product</h3>
            <div class="share-options">
                <a href="#" class="share-option" id="shareWhatsapp">
                    <span class="share-icon"><i data-lucide="message-circle"></i></span>
                    WhatsApp
                </a>
                <a href="#" class="share-option" id="shareTelegram">
                    <span class="share-icon"><i data-lucide="send"></i></span>
                    Telegram
                </a>
                <a href="#" class="share-option" id="shareFacebook">
                    <span class="share-icon"><i data-lucide="facebook"></i></span>
                    Facebook
                </a>
                <button class="share-option" id="copyLink">
                    <span class="share-icon"><i data-lucide="link"></i></span>
                    Copy Link
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Product data
            const productId = {{ $product->id }};
            const maxQuantity = {{ min($product->quantity, 99) }};
            const isOutOfStock = {{ $product->isOutOfStock() ? 'true' : 'false' }};

            // Elements
            const mainImage = document.getElementById('mainProductImage');
            const thumbnails = document.querySelectorAll('.thumbnail');
            const imgPrev = document.getElementById('imgPrev');
            const imgNext = document.getElementById('imgNext');
            const qtyInput = document.getElementById('qtyInput');
            const qtyMinus = document.getElementById('qtyMinus');
            const qtyPlus = document.getElementById('qtyPlus');
            const addToCartBtn = document.getElementById('addToCartBtn');
            const buyNowBtn = document.getElementById('buyNowBtn');

            // =============================================
            // IMAGE GALLERY
            // =============================================
            let currentImageIndex = 0;
            const imageList = Array.from(thumbnails).map(t => t.dataset.img);

            function updateMainImage(index) {
                if (imageList.length === 0) return;
                currentImageIndex = index;
                mainImage.src = imageList[index];
                thumbnails.forEach((t, i) => {
                    t.classList.toggle('active', i === index);
                });
            }

            thumbnails.forEach((thumb, index) => {
                thumb.addEventListener('click', () => updateMainImage(index));
            });

            if (imgPrev) {
                imgPrev.addEventListener('click', () => {
                    const newIndex = (currentImageIndex - 1 + imageList.length) % imageList.length;
                    updateMainImage(newIndex);
                });
            }

            if (imgNext) {
                imgNext.addEventListener('click', () => {
                    const newIndex = (currentImageIndex + 1) % imageList.length;
                    updateMainImage(newIndex);
                });
            }

            // Touch swipe for mobile
            let touchStartX = 0;
            if (mainImage) {
                mainImage.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                }, {
                    passive: true
                });

                mainImage.addEventListener('touchend', (e) => {
                    const touchEndX = e.changedTouches[0].screenX;
                    const diff = touchStartX - touchEndX;
                    if (Math.abs(diff) > 50) {
                        if (diff > 0 && imgNext) {
                            imgNext.click();
                        } else if (imgPrev) {
                            imgPrev.click();
                        }
                    }
                }, {
                    passive: true
                });
            }

            // =============================================
            // QUANTITY SELECTOR
            // =============================================
            function getQuantity() {
                return parseInt(qtyInput?.value) || 1;
            }

            function setQuantity(val) {
                const newVal = Math.max(1, Math.min(val, maxQuantity));
                if (qtyInput) {
                    qtyInput.value = newVal;
                }
                updateQuantityButtons();
                return newVal;
            }

            function updateQuantityButtons() {
                const val = getQuantity();
                if (qtyMinus) qtyMinus.disabled = val <= 1;
                if (qtyPlus) qtyPlus.disabled = val >= maxQuantity;
            }

            if (qtyMinus) {
                qtyMinus.addEventListener('click', () => {
                    setQuantity(getQuantity() - 1);
                });
            }

            if (qtyPlus) {
                qtyPlus.addEventListener('click', () => {
                    setQuantity(getQuantity() + 1);
                });
            }

            if (qtyInput) {
                qtyInput.addEventListener('input', () => {
                    // Allow typing but validate on blur
                });

                qtyInput.addEventListener('blur', () => {
                    setQuantity(getQuantity());
                });

                qtyInput.addEventListener('keypress', (e) => {
                    if (!/[0-9]/.test(e.key)) {
                        e.preventDefault();
                    }
                });

                // Handle enter key
                qtyInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        setQuantity(getQuantity());
                        qtyInput.blur();
                    }
                });
            }

            // Initialize button states
            updateQuantityButtons();

            // =============================================
            // ADD TO CART - Custom handler for product page
            // =============================================
            if (addToCartBtn && !isOutOfStock) {
                addToCartBtn.addEventListener('click', async (e) => {
                    e.preventDefault();
                    e.stopPropagation();

                    const quantity = getQuantity();

                    if (!window.cartManager) {
                        console.error('CartManager not initialized');
                        return;
                    }

                    // Disable button and show loading
                    addToCartBtn.disabled = true;
                    const originalHtml = addToCartBtn.innerHTML;
                    addToCartBtn.innerHTML = '<span class="btn-spinner"></span> Adding...';
                    addToCartBtn.classList.add('is-loading');

                    try {
                        const result = await window.cartManager.addItem(productId, quantity, {
                            showNotification: true,
                            buttonElement: null // We handle the button state ourselves
                        });

                        if (result && result.success) {
                            // Show success state
                            addToCartBtn.innerHTML =
                                '<i data-lucide="check" width="20" height="20"></i> <span>Added to cart</span>';
                            addToCartBtn.classList.remove('is-loading');
                            addToCartBtn.classList.add('is-in-cart');

                            if (window.lucide) {
                                lucide.createIcons();
                            }

                            // Reset after 2 seconds
                            setTimeout(() => {
                                addToCartBtn.innerHTML = originalHtml;
                                addToCartBtn.classList.remove('is-in-cart');
                                addToCartBtn.disabled = false;
                                if (window.lucide) {
                                    lucide.createIcons();
                                }
                            }, 2000);
                        } else {
                            // Reset on error
                            addToCartBtn.innerHTML = originalHtml;
                            addToCartBtn.classList.remove('is-loading');
                            addToCartBtn.disabled = false;
                            if (window.lucide) {
                                lucide.createIcons();
                            }
                        }
                    } catch (error) {
                        console.error('Add to cart error:', error);
                        addToCartBtn.innerHTML = originalHtml;
                        addToCartBtn.classList.remove('is-loading');
                        addToCartBtn.disabled = false;
                        if (window.lucide) {
                            lucide.createIcons();
                        }
                    }
                });
            }

            // =============================================
            // BUY NOW - Add to cart and redirect
            // =============================================
            if (buyNowBtn && !isOutOfStock) {
                buyNowBtn.addEventListener('click', async (e) => {
                    e.preventDefault();

                    const quantity = getQuantity();

                    // Show loading on button
                    const originalText = buyNowBtn.textContent;
                    buyNowBtn.textContent = 'Processing...';
                    buyNowBtn.style.pointerEvents = 'none';

                    if (window.cartManager) {
                        try {
                            const result = await window.cartManager.addItem(productId, quantity, {
                                showNotification: false
                            });

                            if (result && result.success) {
                                // Redirect to checkout
                                window.location.href = '{{ route("user.dashboard.checkout.index") }}';
                            } else {
                                // Reset button
                                buyNowBtn.textContent = originalText;
                                buyNowBtn.style.pointerEvents = 'auto';
                            }
                        } catch (error) {
                            console.error('Buy now error:', error);
                            buyNowBtn.textContent = originalText;
                            buyNowBtn.style.pointerEvents = 'auto';
                        }
                    } else {
                        window.location.href = '#';
                    }
                });
            }

            // =============================================
            // DESCRIPTION TABS
            // =============================================
            const descTabs = document.querySelectorAll('.desc-tab');
            const descPanels = document.querySelectorAll('.desc-panel');

            descTabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const targetTab = tab.dataset.tab;
                    if (!targetTab) return;

                    // Update tabs
                    descTabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');

                    // Update panels
                    descPanels.forEach(p => p.classList.remove('active'));
                    const targetPanel = document.getElementById(targetTab);
                    if (targetPanel) {
                        targetPanel.classList.add('active');
                    }

                    // Reinitialize icons in the new panel
                    if (window.lucide) {
                        lucide.createIcons();
                    }
                });
            });

            // =============================================
            // SHARE FUNCTIONALITY
            // =============================================
            const shareBtn = document.getElementById('shareBtn');
            const shareModal = document.getElementById('shareModal');
            const shareModalClose = document.getElementById('shareModalClose');
            const productUrl = window.location.href;
            const productTitle = @json($product->name);

            function openShareModal() {
                if (shareModal) {
                    shareModal.classList.add('active');
                    if (window.lucide) {
                        lucide.createIcons();
                    }
                }
            }

            function closeShareModal() {
                if (shareModal) {
                    shareModal.classList.remove('active');
                }
            }

            if (shareBtn) {
                shareBtn.addEventListener('click', async () => {
                    // Try native share API first (mobile)
                    if (navigator.share) {
                        try {
                            await navigator.share({
                                title: productTitle,
                                url: productUrl
                            });
                            return;
                        } catch (err) {
                            if (err.name === 'AbortError') return;
                        }
                    }
                    // Fallback to modal
                    openShareModal();
                });
            }

            if (shareModalClose) {
                shareModalClose.addEventListener('click', closeShareModal);
            }

            if (shareModal) {
                shareModal.addEventListener('click', (e) => {
                    if (e.target === shareModal) {
                        closeShareModal();
                    }
                });
            }

            // Share options
            document.getElementById('shareWhatsapp')?.addEventListener('click', (e) => {
                e.preventDefault();
                window.open(`https://wa.me/?text=${encodeURIComponent(productTitle + ' - ' + productUrl)}`,
                    '_blank');
                closeShareModal();
            });

            document.getElementById('shareTelegram')?.addEventListener('click', (e) => {
                e.preventDefault();
                window.open(
                    `https://t.me/share/url?url=${encodeURIComponent(productUrl)}&text=${encodeURIComponent(productTitle)}`,
                    '_blank');
                closeShareModal();
            });

            document.getElementById('shareFacebook')?.addEventListener('click', (e) => {
                e.preventDefault();
                window.open(
                    `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(productUrl)}`,
                    '_blank');
                closeShareModal();
            });

            document.getElementById('copyLink')?.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(productUrl);
                    const btn = document.getElementById('copyLink');
                    const originalHtml = btn.innerHTML;
                    btn.innerHTML =
                        '<span class="share-icon"><i data-lucide="check"></i></span> Copied!';
                    if (window.lucide) {
                        lucide.createIcons();
                    }
                    setTimeout(() => {
                        btn.innerHTML = originalHtml;
                        if (window.lucide) {
                            lucide.createIcons();
                        }
                    }, 2000);
                } catch (err) {
                    console.error('Failed to copy:', err);
                    // Fallback for older browsers
                    const input = document.createElement('input');
                    input.value = productUrl;
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    document.body.removeChild(input);
                }
            });

            // =============================================
            // SMOOTH SCROLL TO REVIEWS
            // =============================================
            document.querySelectorAll('a[href="#reviews"]').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const reviewsSection = document.getElementById('reviews');
                    if (reviewsSection) {
                        reviewsSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // =============================================
            // INITIALIZE ICONS
            // =============================================
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
@endpush

@push('styles')
    <style>
        /* Stock Status */
        .stock-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 16px;
        }

        .stock-status.in-stock {
            background: #ecfdf5;
            color: #059669;
        }

        .stock-status.low-stock {
            background: #fef3c7;
            color: #d97706;
        }

        .stock-status.out-of-stock {
            background: #fef2f2;
            color: #dc2626;
        }

        /* Price & Discount */
        .discount-badge {
            background: #dc2626;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }

        /* Prescription */
        .prescription-tag {
            background: #fef3c7 !important;
            color: #d97706 !important;
            border-color: #fcd34d !important;
        }

        .prescription-note {
            font-size: 12px;
            color: #d97706;
            margin-top: 8px;
            font-style: italic;
        }

        /* Reviews */
        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            color: #059669;
            margin-top: 4px;
        }

        .no-reviews {
            text-align: center;
            padding: 48px 20px;
            color: #9ca3af;
        }

        .no-reviews i {
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .review-photos {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .review-photo {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .review-photo:hover {
            transform: scale(1.05);
        }

        /* Description Dynamic Content */
        .desc-html-content {
            line-height: 1.7;
        }

        .desc-html-content h1,
        .desc-html-content h2,
        .desc-html-content h3,
        .desc-html-content h4 {
            margin-top: 24px;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .desc-html-content p {
            margin-bottom: 16px;
        }

        .desc-html-content ul,
        .desc-html-content ol {
            margin-bottom: 16px;
            padding-left: 24px;
        }

        .desc-html-content li {
            margin-bottom: 8px;
        }

        .desc-html-content table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .desc-html-content th,
        .desc-html-content td {
            padding: 12px;
            border: 1px solid #e5e7eb;
            text-align: left;
        }

        .desc-html-content th {
            background: #f9fafb;
            font-weight: 600;
        }

        .desc-html-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 16px 0;
        }

        /* Product Detail Rows */
        .product-detail-row {
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .product-detail-row:last-child {
            border-bottom: none;
        }

        .product-detail-row strong {
            color: #374151;
        }

        /* Warning Box */
        .warning-box {
            display: flex;
            gap: 12px;
            padding: 16px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            margin: 16px 0;
        }

        .warning-box i {
            color: #dc2626;
            flex-shrink: 0;
        }

        /* Share Modal */
        .share-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .share-modal.active {
            display: flex;
        }

        .share-modal-content {
            background: white;
            border-radius: 16px;
            padding: 24px;
            max-width: 360px;
            width: 100%;
            position: relative;
        }

        .share-modal-close {
            position: absolute;
            top: 12px;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
        }

        .share-modal h3 {
            margin: 0 0 20px;
            font-size: 18px;
            font-weight: 600;
        }

        .share-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .share-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            background: #f3f4f6;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            color: #374151;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .share-option:hover {
            background: #e5e7eb;
        }

        .share-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
        }

        /* Button States */
        .btn-add-cart.disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .btn-add-cart.is-loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-add-cart.is-in-cart {
            background: #059669;
            color: white;
        }

        .btn-spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Utilities */
        .text-warning {
            color: #d97706 !important;
        }

        .lucide-icon-review {
            width: unset !important;
            height: unset !important;
        }
    </style>
@endpush
