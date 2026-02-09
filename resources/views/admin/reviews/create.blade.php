@extends('admin.layouts.app')

@section('title', 'Add Review')
@section('page-title', 'Add Review')

@section('content')

    <div class="max-w-4xl">
        <form action="{{ route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Review Information</h2>
                    <p class="text-sm text-gray-500">Create a review on behalf of a customer</p>
                </div>

                <div class="p-6 space-y-6">
                    {{-- Product Selection --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Product <span class="text-red-500">*</span>
                        </label>
                        <select name="product_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 @error('product_id') border-red-500 @enderror">
                            <option value="">Select a product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} ({{ $product->vendor->business_name }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Reviewer --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Registered User
                            </label>
                            <select name="user_id" id="userSelect"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                <option value="">Select user (or enter guest info)</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->full_name }} ({{ $user->phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="guestFields">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Or Guest Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="guest_name" value="{{ old('guest_name') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 @error('guest_name') border-red-500 @enderror"
                                placeholder="Enter guest name">
                            @error('guest_name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Guest Email (optional)</label>
                        <input type="email" name="guest_email" value="{{ old('guest_email') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                            placeholder="guest@example.com">
                    </div>

                    {{-- Ratings --}}
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-md font-medium text-gray-900 mb-4">Ratings</h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {{-- Product Rating --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Product Rating <span class="text-red-500">*</span>
                                    <span class="text-xs text-gray-500">(Public)</span>
                                </label>
                                <div class="flex items-center gap-1" id="productRating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" onclick="setRating('product_rating', {{ $i }})"
                                            class="star-btn text-2xl text-gray-300 hover:text-yellow-400 transition"
                                            data-rating="product_rating" data-value="{{ $i }}">
                                            <i class="fas fa-star"></i>
                                        </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="product_rating" id="product_rating"
                                    value="{{ old('product_rating', '') }}" required>
                                @error('product_rating')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Service Rating --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Service Rating
                                    <span class="text-xs text-gray-500">(Internal)</span>
                                </label>
                                <div class="flex items-center gap-1" id="serviceRating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" onclick="setRating('service_rating', {{ $i }})"
                                            class="star-btn text-2xl text-gray-300 hover:text-yellow-400 transition"
                                            data-rating="service_rating" data-value="{{ $i }}">
                                            <i class="fas fa-star"></i>
                                        </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="service_rating" id="service_rating"
                                    value="{{ old('service_rating', '') }}">
                            </div>

                            {{-- Delivery Rating --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Delivery Rating
                                    <span class="text-xs text-gray-500">(Internal)</span>
                                </label>
                                <div class="flex items-center gap-1" id="deliveryRating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" onclick="setRating('delivery_rating', {{ $i }})"
                                            class="star-btn text-2xl text-gray-300 hover:text-yellow-400 transition"
                                            data-rating="delivery_rating" data-value="{{ $i }}">
                                            <i class="fas fa-star"></i>
                                        </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="delivery_rating" id="delivery_rating"
                                    value="{{ old('delivery_rating', '') }}">
                            </div>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-md font-medium text-gray-900 mb-4">Review Content</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-green-600"><i class="fas fa-plus-circle mr-1"></i></span>
                                    Advantages
                                    <span class="text-xs text-gray-500">(Public)</span>
                                </label>
                                <textarea name="advantages" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                    placeholder="What did the customer like?">{{ old('advantages') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-red-600"><i class="fas fa-minus-circle mr-1"></i></span>
                                    Disadvantages
                                    <span class="text-xs text-gray-500">(Public)</span>
                                </label>
                                <textarea name="disadvantages" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                    placeholder="What could be improved?">{{ old('disadvantages') }}</textarea>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Comment
                                <span class="text-xs text-gray-500">(Public)</span>
                            </label>
                            <textarea name="comment" rows="4"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                placeholder="Overall review comment...">{{ old('comment') }}</textarea>
                        </div>
                    </div>

                    {{-- Photos --}}
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-md font-medium text-gray-900 mb-4">Photos (Max
                            {{ \App\Models\Review::MAX_PHOTOS }})</h3>

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
                            <input type="file" name="photos[]" multiple accept="image/*" id="photoInput"
                                class="hidden" max="{{ \App\Models\Review::MAX_PHOTOS }}">
                            <div class="text-center">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                <p class="text-gray-600">Click to upload or drag and drop</p>
                                <p class="text-sm text-gray-400">PNG, JPG, WEBP up to 5MB each</p>
                                <button type="button" onclick="document.getElementById('photoInput').click()"
                                    class="mt-3 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                    Select Photos
                                </button>
                            </div>
                        </div>
                        <div id="photoPreview" class="grid grid-cols-6 gap-4 mt-4"></div>
                    </div>

                    {{-- Admin Notes --}}
                    <div class="border-t border-gray-200 pt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Admin Notes
                            <span class="text-xs text-gray-500">(Internal only)</span>
                        </label>
                        <textarea name="admin_notes" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                            placeholder="Internal notes about this review...">{{ old('admin_notes') }}</textarea>
                    </div>

                    {{-- Status & Options --}}
                    <div class="border-t border-gray-200 pt-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="approved"
                                        {{ old('status', 'approved') === 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status') === 'rejected' ? 'selected' : '' }}>Rejected
                                    </option>
                                </select>
                            </div>

                            <div class="flex items-center">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_verified_purchase" value="1"
                                        {{ old('is_verified_purchase') ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                    <span class="ml-2 text-sm text-gray-700">
                                        <i class="fas fa-badge-check text-green-500 mr-1"></i>
                                        Mark as Verified Purchase
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.reviews.index') }}"
                    class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                    Create Review
                </button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        // Star rating selection
        function setRating(fieldName, value) {
            document.getElementById(fieldName).value = value;

            const buttons = document.querySelectorAll(`[data-rating="${fieldName}"]`);
            buttons.forEach((btn, index) => {
                if (index < value) {
                    btn.classList.remove('text-gray-300');
                    btn.classList.add('text-yellow-400');
                } else {
                    btn.classList.remove('text-yellow-400');
                    btn.classList.add('text-gray-300');
                }
            });
        }

        // Initialize ratings from old values
        document.addEventListener('DOMContentLoaded', function() {
            ['product_rating', 'service_rating', 'delivery_rating'].forEach(field => {
                const value = document.getElementById(field).value;
                if (value) setRating(field, parseInt(value));
            });
        });

        // Photo preview
        document.getElementById('photoInput').addEventListener('change', function(e) {
            const preview = document.getElementById('photoPreview');
            preview.innerHTML = '';

            const files = Array.from(e.target.files).slice(0, {{ \App\Models\Review::MAX_PHOTOS }});

            files.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative aspect-square';
                    div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover rounded-lg">
                    <span class="absolute top-1 right-1 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">${index + 1}</span>
                `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        });

        // Toggle guest fields based on user selection
        document.getElementById('userSelect').addEventListener('change', function() {
            const guestFields = document.getElementById('guestFields');
            guestFields.style.opacity = this.value ? '0.5' : '1';
        });
    </script>
@endpush
