@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <div class="review-page">
        <!-- Breadcrumb -->
        <div class="detail-breadcrumb">
            <a href="{{ route('user.dashboard.orders.show', $orderItem->order) }}">
                <i data-lucide="arrow-left" width="18" height="18"></i>
                Back to Order #{{ $orderItem->order->order_number }}
            </a>
        </div>

        @if (session('error'))
            <div class="alert alert-error">
                <i data-lucide="alert-circle" width="18" height="18"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="review-container">
            <!-- Product Info -->
            <div class="review-product-card">
                <div class="review-product-image">
                    <img src="{{ $orderItem->product?->thumbnail_url ?? ($orderItem->product_image ?? asset('assets/images/placeholder-product.png')) }}"
                        alt="">
                </div>
                <div class="review-product-info">
                    <span class="review-label">You're reviewing</span>
                    <h2 class="review-product-name">{{ $orderItem->product_name }}</h2>
                    <p class="review-product-meta">Purchased on {{ $orderItem->order->placed_at->format('M d, Y') }}</p>
                </div>
            </div>

            <!-- Review Form -->
            <form action="{{ route('user.dashboard.orders.item.review.submit', $orderItem) }}" method="POST"
                enctype="multipart/form-data" class="review-form">
                @csrf

                <!-- Product Rating (Required) -->
                <div class="form-section">
                    <h3 class="form-section-title">Product Rating *</h3>
                    <p class="form-hint">How would you rate this product?</p>
                    <div class="star-rating-group">
                        <div class="star-rating-input" data-target="productRating">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" class="star-btn" data-rating="{{ $i }}"
                                    onclick="setRating('productRating', {{ $i }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                        viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                        </polygon>
                                    </svg>
                                </button>
                            @endfor
                        </div>
                        <span class="rating-text" id="productRatingText">Click to rate</span>
                    </div>
                    <input type="hidden" name="product_rating" id="productRating" value="{{ old('product_rating', 0) }}"
                        required>
                    @error('product_rating')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Service Rating (Optional) -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i data-lucide="headphones" width="18" height="18"></i>
                        Service Rating
                        <span class="optional-tag">Optional</span>
                    </h3>
                    <p class="form-hint">How was the seller's service?</p>
                    <div class="star-rating-group">
                        <div class="star-rating-input" data-target="serviceRating">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" class="star-btn" data-rating="{{ $i }}"
                                    onclick="setRating('serviceRating', {{ $i }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                                        viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                        </polygon>
                                    </svg>
                                </button>
                            @endfor
                        </div>
                        <span class="rating-text" id="serviceRatingText">Not rated</span>
                    </div>
                    <input type="hidden" name="service_rating" id="serviceRating" value="{{ old('service_rating', '') }}">
                </div>

                <!-- Delivery Rating (Optional) -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i data-lucide="truck" width="18" height="18"></i>
                        Delivery Rating
                        <span class="optional-tag">Optional</span>
                    </h3>
                    <p class="form-hint">How was the delivery experience?</p>
                    <div class="star-rating-group">
                        <div class="star-rating-input" data-target="deliveryRating">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" class="star-btn" data-rating="{{ $i }}"
                                    onclick="setRating('deliveryRating', {{ $i }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                                        viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                        </polygon>
                                    </svg>
                                </button>
                            @endfor
                        </div>
                        <span class="rating-text" id="deliveryRatingText">Not rated</span>
                    </div>
                    <input type="hidden" name="delivery_rating" id="deliveryRating"
                        value="{{ old('delivery_rating', '') }}">
                </div>

                <!-- Advantages -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i data-lucide="thumbs-up" width="18" height="18"></i>
                        What did you like?
                        <span class="optional-tag">Optional</span>
                    </h3>
                    <textarea name="advantages" class="form-textarea" rows="3"
                        placeholder="Share what you liked about this product...">{{ old('advantages') }}</textarea>
                </div>

                <!-- Disadvantages -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <i data-lucide="thumbs-down" width="18" height="18"></i>
                        What could be improved?
                        <span class="optional-tag">Optional</span>
                    </h3>
                    <textarea name="disadvantages" class="form-textarea" rows="3" placeholder="Share what could be better...">{{ old('disadvantages') }}</textarea>
                </div>

                <!-- Comment -->
                <div class="form-section">
                    <h3 class="form-section-title">Your Review <span class="optional-tag">Optional</span></h3>
                    <textarea name="comment" class="form-textarea" rows="4"
                        placeholder="Share your overall experience with this product...">{{ old('comment') }}</textarea>
                </div>

                <!-- Photos -->
                <div class="form-section">
                    <h3 class="form-section-title">Add Photos <span class="optional-tag">Optional</span></h3>
                    <p class="form-hint">Upload up to 6 photos of the product</p>

                    <div class="photo-upload-container">
                        <input type="file" name="photos[]" id="photoInput" multiple accept="image/*"
                            class="hidden-input" onchange="handlePhotoUpload(this)">
                        <label for="photoInput" class="photo-upload-trigger">
                            <i data-lucide="camera" width="24" height="24"></i>
                            <span>Click to upload</span>
                        </label>
                        <div class="photo-previews" id="photoPreviews"></div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="form-actions">
                    <a href="{{ route('user.dashboard.orders.show', $orderItem->order) }}"
                        class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <i data-lucide="send" width="18" height="18"></i>
                        Submit Review
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('dashboard-scripts')
    <script>
        const ratingTexts = ['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];

        function setRating(inputId, rating) {
            const input = document.getElementById(inputId);
            const textEl = document.getElementById(inputId + 'Text');
            const container = document.querySelector(`[data-target="${inputId}"]`);

            // Toggle off if clicking same rating
            if (parseInt(input.value) === rating) {
                input.value = '';
                textEl.textContent = inputId === 'productRating' ? 'Click to rate' : 'Not rated';
                container.querySelectorAll('.star-btn').forEach(btn => btn.classList.remove('active'));
                return;
            }

            input.value = rating;
            textEl.textContent = ratingTexts[rating];

            container.querySelectorAll('.star-btn').forEach((btn, index) => {
                btn.classList.toggle('active', index < rating);
            });
        }

        function handlePhotoUpload(input) {
            const previews = document.getElementById('photoPreviews');
            previews.innerHTML = '';

            if (input.files.length > 6) {
                alert('Maximum 6 photos allowed');
                input.value = '';
                return;
            }

            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'photo-preview-item';
                    div.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    previews.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }

        // Initialize ratings if old values exist
        document.addEventListener('DOMContentLoaded', function() {
            ['productRating', 'serviceRating', 'deliveryRating'].forEach(id => {
                const oldValue = parseInt(document.getElementById(id).value);
                if (oldValue > 0) {
                    setRating(id, oldValue);
                }
            });
            lucide.createIcons();
        });
    </script>
@endpush
