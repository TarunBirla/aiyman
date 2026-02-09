@extends('admin.layouts.app')

@section('title', 'Edit Review')
@section('page-title', 'Edit Review')

@section('content')

    <div class="max-w-4xl">
        <form action="{{ route('admin.reviews.update', $review) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Edit Review #{{ $review->id }}</h2>
                </div>

                <div class="p-6 space-y-6">
                    {{-- Product Selection --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Product <span class="text-red-500">*</span>
                        </label>
                        <select name="product_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id', $review->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} ({{ $product->vendor->business_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Reviewer --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Registered User</label>
                            <select name="user_id" id="userSelect"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                <option value="">Select user (or enter guest info)</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('user_id', $review->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->full_name }} ({{ $user->phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="guestFields">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Or Guest Name</label>
                            <input type="text" name="guest_name" value="{{ old('guest_name', $review->guest_name) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Guest Email</label>
                        <input type="email" name="guest_email" value="{{ old('guest_email', $review->guest_email) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>

                    {{-- Ratings --}}
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-md font-medium text-gray-900 mb-4">Ratings</h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach (['product_rating' => 'Product Rating', 'service_rating' => 'Service Rating', 'delivery_rating' => 'Delivery Rating'] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ $label }}
                                        @if ($field === 'product_rating')
                                            <span class="text-red-500">*</span>
                                            <span class="text-xs text-gray-500">(Public)</span>
                                        @else
                                            <span class="text-xs text-gray-500">(Internal)</span>
                                        @endif
                                    </label>
                                    <div class="flex items-center gap-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button"
                                                onclick="setRating('{{ $field }}', {{ $i }})"
                                                class="star-btn text-2xl {{ $i <= old($field, $review->$field) ? 'text-yellow-400' : 'text-gray-300' }} hover:text-yellow-400 transition"
                                                data-rating="{{ $field }}" data-value="{{ $i }}">
                                                <i class="fas fa-star"></i>
                                            </button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="{{ $field }}" id="{{ $field }}"
                                        value="{{ old($field, $review->$field) }}"
                                        {{ $field === 'product_rating' ? 'required' : '' }}>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-md font-medium text-gray-900 mb-4">Review Content</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-green-600"><i class="fas fa-plus-circle mr-1"></i></span> Advantages
                                </label>
                                <textarea name="advantages" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('advantages', $review->advantages) }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-red-600"><i class="fas fa-minus-circle mr-1"></i></span> Disadvantages
                                </label>
                                <textarea name="disadvantages" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('disadvantages', $review->disadvantages) }}</textarea>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                            <textarea name="comment" rows="4"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('comment', $review->comment) }}</textarea>
                        </div>
                    </div>

                    {{-- Existing Photos --}}
                    @if ($review->photos->count() > 0)
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-md font-medium text-gray-900 mb-4">Current Photos</h3>
                            <div class="grid grid-cols-6 gap-4">
                                @foreach ($review->photos as $photo)
                                    <div class="relative aspect-square">
                                        <img src="{{ $photo->url }}" alt=""
                                            class="w-full h-full object-cover rounded-lg">
                                        <label
                                            class="absolute top-1 right-1 bg-red-500 text-white p-1 rounded cursor-pointer hover:bg-red-600">
                                            <input type="checkbox" name="remove_photos[]" value="{{ $photo->id }}"
                                                class="hidden">
                                            <i class="fas fa-times text-xs"></i>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Click X to mark photos for removal</p>
                        </div>
                    @endif

                    {{-- Add New Photos --}}
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-md font-medium text-gray-900 mb-4">
                            Add Photos ({{ $review->getRemainingPhotoSlots() }} slots remaining)
                        </h3>

                        @if ($review->canAddMorePhotos())
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6">
                                <input type="file" name="photos[]" multiple accept="image/*" id="photoInput"
                                    class="hidden" max="{{ $review->getRemainingPhotoSlots() }}">
                                <div class="text-center">
                                    <button type="button" onclick="document.getElementById('photoInput').click()"
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                        Select Photos
                                    </button>
                                </div>
                            </div>
                            <div id="photoPreview" class="grid grid-cols-6 gap-4 mt-4"></div>
                        @else
                            <p class="text-gray-500">Maximum photos reached. Remove existing photos to add new ones.</p>
                        @endif
                    </div>

                    {{-- Admin Notes --}}
                    <div class="border-t border-gray-200 pt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Internal)</label>
                        <textarea name="admin_notes" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('admin_notes', $review->admin_notes) }}</textarea>
                    </div>

                    {{-- Status --}}
                    <div class="border-t border-gray-200 pt-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" id="statusSelect" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    @foreach (\App\Models\Review::STATUSES as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('status', $review->status) === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="rejectionReasonField"
                                style="{{ old('status', $review->status) === 'rejected' ? '' : 'display: none;' }}">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason</label>
                                <textarea name="rejection_reason" rows="2"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('rejection_reason', $review->rejection_reason) }}</textarea>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_verified_purchase" value="1"
                                    {{ old('is_verified_purchase', $review->is_verified_purchase) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                <span class="ml-2 text-sm text-gray-700">
                                    <i class="fas fa-badge-check text-green-500 mr-1"></i> Verified Purchase
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.reviews.show', $review) }}"
                    class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                    Update Review
                </button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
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

        // Show/hide rejection reason
        document.getElementById('statusSelect').addEventListener('change', function() {
            document.getElementById('rejectionReasonField').style.display =
                this.value === 'rejected' ? 'block' : 'none';
        });

        // Photo preview
        document.getElementById('photoInput')?.addEventListener('change', function(e) {
            const preview = document.getElementById('photoPreview');
            preview.innerHTML = '';

            Array.from(e.target.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative aspect-square';
                    div.innerHTML =
                        `<img src="${e.target.result}" class="w-full h-full object-cover rounded-lg">`;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
@endpush
