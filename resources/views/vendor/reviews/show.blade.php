@extends('vendor.layouts.app')

@section('title', 'Review Details')
@section('page-title', 'Review Details')

@section('content')

    <div class="max-w-4xl">
        {{-- Back Button --}}
        <div class="mb-6">
            <a href="{{ route('vendor.reviews.index') }}" class="inline-flex items-center text-gray-500 hover:text-gray-700">
                <i class="fas fa-arrow-left mr-2"></i> Back to Reviews
            </a>
        </div>

        {{-- Alert Messages --}}
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center text-green-800">
                <i class="fas fa-check-circle mr-3 text-green-500"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-center text-red-800">
                <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            {{-- Header --}}
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-lg font-semibold text-gray-900">{{ $review->reviewer_name }}</span>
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
                        <p class="text-sm text-gray-500">{{ $review->created_at->format('F d, Y \a\t H:i') }}</p>
                        @if ($review->order)
                            <p class="text-sm text-gray-500 mt-1">
                                Order: <a href="{{ route('vendor.orders.show', $review->order) }}"
                                    class="text-emerald-600 hover:underline">
                                    {{ $review->order->order_number }}
                                </a>
                            </p>
                        @endif
                    </div>
                    <div class="text-right">
                        <div class="flex items-center gap-1 mb-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <i
                                    class="fas fa-star text-xl {{ $i <= $review->product_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>
                        <p class="text-2xl font-bold text-gray-900">{{ $review->product_rating }}/5</p>
                    </div>
                </div>
            </div>

            {{-- Product --}}
            <div class="p-6 bg-gray-50 border-b border-gray-200">
                <div class="flex items-center">
                    @if ($review->product->thumbnail_url)
                        <img src="{{ $review->product->thumbnail_url }}" alt=""
                            class="w-16 h-16 rounded-lg object-cover">
                    @else
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-pills text-gray-400"></i>
                        </div>
                    @endif
                    <div class="ml-4">
                        <h3 class="font-medium text-gray-900">{{ $review->product->name }}</h3>
                        <p class="text-sm text-gray-500">SKU: {{ $review->product->sku }}</p>
                        <p class="text-sm text-emerald-600">{{ number_format($review->product->current_price) }} UZS</p>
                    </div>
                    <a href="{{ route('vendor.products.edit', $review->product) }}"
                        class="ml-auto text-sm text-gray-500 hover:text-emerald-600">
                        <i class="fas fa-external-link-alt mr-1"></i> View Product
                    </a>
                </div>
            </div>

            {{-- Review Content --}}
            <div class="p-6 space-y-6">
                @if ($review->advantages)
                    <div>
                        <h4 class="flex items-center text-sm font-semibold text-green-700 mb-2">
                            <i class="fas fa-plus-circle mr-2"></i> Advantages
                        </h4>
                        <p class="text-gray-700 bg-green-50 p-4 rounded-lg">{{ $review->advantages }}</p>
                    </div>
                @endif

                @if ($review->disadvantages)
                    <div>
                        <h4 class="flex items-center text-sm font-semibold text-red-700 mb-2">
                            <i class="fas fa-minus-circle mr-2"></i> Disadvantages
                        </h4>
                        <p class="text-gray-700 bg-red-50 p-4 rounded-lg">{{ $review->disadvantages }}</p>
                    </div>
                @endif

                @if ($review->comment)
                    <div>
                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Comment</h4>
                        <p class="text-gray-700">{{ $review->comment }}</p>
                    </div>
                @endif

                @if (!$review->advantages && !$review->disadvantages && !$review->comment)
                    <p class="text-gray-400 italic text-center py-4">No written feedback provided</p>
                @endif
            </div>

            {{-- Photos --}}
            @if ($review->photos->count() > 0)
                <div class="p-6 border-t border-gray-200">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4">
                        <i class="fas fa-image mr-2"></i> Photos ({{ $review->photos->count() }})
                    </h4>
                    <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
                        @foreach ($review->photos as $photo)
                            <a href="{{ $photo->url }}" target="_blank" class="aspect-square">
                                <img src="{{ $photo->url }}" alt=""
                                    class="w-full h-full object-cover rounded-lg hover:opacity-80 transition">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Review Metadata --}}
            <div class="p-6 border-t border-gray-200 bg-gray-50">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Review Information</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Submitted</p>
                        <p class="font-medium">{{ $review->created_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-medium text-green-600">Approved</p>
                    </div>
                    @if ($review->helpful_yes || $review->helpful_no)
                        <div>
                            <p class="text-gray-500">Helpful Votes</p>
                            <p class="font-medium">
                                <span class="text-green-600">{{ $review->helpful_yes ?? 0 }} yes</span> /
                                <span class="text-red-600">{{ $review->helpful_no ?? 0 }} no</span>
                            </p>
                        </div>
                    @endif
                    @if ($review->is_anonymous)
                        <div>
                            <p class="text-gray-500">Display</p>
                            <p class="font-medium text-gray-600">Anonymous</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Vendor Response Section --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mt-6">
            <div class="p-6 border-b border-gray-200 bg-emerald-50">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-reply text-emerald-600 mr-2"></i>Your Response
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Respond professionally to show customers you value their feedback.
                </p>
            </div>

            @if ($review->vendor_response)
                {{-- Existing Response --}}
                <div class="p-6">
                    <div class="bg-emerald-50 rounded-xl p-6 border border-emerald-100">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-store text-white"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ auth('vendor')->user()->business_name }}</p>
                                    <p class="text-xs text-gray-500">
                                        Responded {{ $review->vendor_responded_at?->diffForHumans() ?? 'recently' }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-xs text-emerald-600 bg-emerald-100 px-2 py-1 rounded-full">
                                <i class="fas fa-check-circle mr-1"></i> Published
                            </span>
                        </div>
                        <p class="text-gray-700 whitespace-pre-line">{{ $review->vendor_response }}</p>
                    </div>

                    {{-- Edit/Delete Buttons --}}
                    <div class="mt-4 flex items-center gap-3">
                        <button type="button"
                            onclick="document.getElementById('editResponseSection').classList.toggle('hidden')"
                            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                            <i class="fas fa-edit mr-2"></i> Edit Response
                        </button>
                        <form action="{{ route('vendor.reviews.deleteResponse', $review) }}" method="POST" class="inline"
                            onsubmit="return confirm('Are you sure you want to delete your response? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 text-red-600 text-sm font-medium rounded-lg hover:bg-red-50 transition">
                                <i class="fas fa-trash mr-2"></i> Delete Response
                            </button>
                        </form>
                    </div>

                    {{-- Edit Form (Hidden by default) --}}
                    <div id="editResponseSection" class="hidden mt-6 pt-6 border-t border-gray-200">
                        <h4 class="font-medium text-gray-800 mb-4">Edit Your Response</h4>
                        <form action="{{ route('vendor.reviews.updateResponse', $review) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <textarea name="vendor_response" rows="5" required minlength="10" maxlength="2000"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 resize-none @error('vendor_response') border-red-500 @enderror"
                                    placeholder="Write your response...">{{ old('vendor_response', $review->vendor_response) }}</textarea>
                                @error('vendor_response')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">
                                    <span id="editCharCount">{{ strlen($review->vendor_response) }}</span>/2000 characters
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="submit"
                                    class="inline-flex items-center px-6 py-2.5 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 transition">
                                    <i class="fas fa-save mr-2"></i> Update Response
                                </button>
                                <button type="button"
                                    onclick="document.getElementById('editResponseSection').classList.add('hidden')"
                                    class="px-4 py-2.5 text-gray-600 hover:text-gray-800 transition">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                {{-- New Response Form --}}
                <div class="p-6">
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-lightbulb text-amber-500 mt-0.5 mr-3"></i>
                            <div class="text-sm text-amber-800">
                                <p class="font-medium mb-1">Tips for a great response:</p>
                                <ul class="list-disc list-inside space-y-1 text-amber-700">
                                    <li>Thank the customer for their feedback</li>
                                    <li>Address specific points they mentioned</li>
                                    <li>Be professional and courteous</li>
                                    <li>Offer solutions if they had issues</li>
                                    <li>Keep it concise but helpful</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('vendor.reviews.respond', $review) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="vendor_response" class="block text-sm font-medium text-gray-700 mb-2">
                                Your Response <span class="text-red-500">*</span>
                            </label>
                            <textarea name="vendor_response" id="vendor_response" rows="6" required minlength="10" maxlength="2000"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 resize-none @error('vendor_response') border-red-500 @enderror"
                                placeholder="Thank you for your review! We appreciate your feedback...">{{ old('vendor_response') }}</textarea>
                            @error('vendor_response')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">
                                <span id="charCount">0</span>/2000 characters (minimum 10)
                            </p>
                        </div>

                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-eye mr-1"></i> Your response will be publicly visible
                            </p>
                            <button type="submit"
                                class="inline-flex items-center px-6 py-2.5 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 transition">
                                <i class="fas fa-paper-plane mr-2"></i> Post Response
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>

        {{-- Response Templates (Optional quick responses) --}}
        @if (!$review->vendor_response)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden mt-6">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Quick Response Templates</h3>
                    <p class="text-sm text-gray-500 mt-1">Click to use as a starting point</p>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button type="button" onclick="useTemplate('positive')"
                        class="p-4 text-left border border-gray-200 rounded-xl hover:border-emerald-300 hover:bg-emerald-50 transition">
                        <p class="font-medium text-gray-800 mb-1">
                            <i class="fas fa-smile text-green-500 mr-2"></i>Positive Review
                        </p>
                        <p class="text-sm text-gray-500">Thank the customer for their kind words</p>
                    </button>
                    <button type="button" onclick="useTemplate('constructive')"
                        class="p-4 text-left border border-gray-200 rounded-xl hover:border-emerald-300 hover:bg-emerald-50 transition">
                        <p class="font-medium text-gray-800 mb-1">
                            <i class="fas fa-comment-alt text-blue-500 mr-2"></i>Constructive Feedback
                        </p>
                        <p class="text-sm text-gray-500">Acknowledge feedback and offer improvement</p>
                    </button>
                    <button type="button" onclick="useTemplate('issue')"
                        class="p-4 text-left border border-gray-200 rounded-xl hover:border-emerald-300 hover:bg-emerald-50 transition">
                        <p class="font-medium text-gray-800 mb-1">
                            <i class="fas fa-tools text-orange-500 mr-2"></i>Issue Resolution
                        </p>
                        <p class="text-sm text-gray-500">Apologize and offer to help resolve</p>
                    </button>
                    <button type="button" onclick="useTemplate('quality')"
                        class="p-4 text-left border border-gray-200 rounded-xl hover:border-emerald-300 hover:bg-emerald-50 transition">
                        <p class="font-medium text-gray-800 mb-1">
                            <i class="fas fa-medal text-purple-500 mr-2"></i>Quality Assurance
                        </p>
                        <p class="text-sm text-gray-500">Highlight product quality commitment</p>
                    </button>
                </div>
            </div>
        @endif
    </div>

@endsection

@push('scripts')
    <script>
        // Character counter for new response
        const textarea = document.getElementById('vendor_response');
        const charCount = document.getElementById('charCount');

        if (textarea && charCount) {
            textarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });
            // Initialize
            charCount.textContent = textarea.value.length;
        }

        // Character counter for edit response
        const editTextarea = document.querySelector('#editResponseSection textarea');
        const editCharCount = document.getElementById('editCharCount');

        if (editTextarea && editCharCount) {
            editTextarea.addEventListener('input', function() {
                editCharCount.textContent = this.value.length;
            });
        }

        // Response templates
        const templates = {
            positive: `Thank you so much for your wonderful review! We're thrilled to hear that you had a great experience with our product. Your feedback means a lot to us and motivates our team to continue providing quality products. We look forward to serving you again!`,
            constructive: `Thank you for taking the time to share your feedback. We really appreciate your honest review and the constructive suggestions you've provided. We're always looking for ways to improve, and your input helps us do just that. Please don't hesitate to reach out if you have any other suggestions or concerns.`,
            issue: `We sincerely apologize for any inconvenience you experienced. Your satisfaction is our top priority, and we take your feedback very seriously. We would love the opportunity to make this right. Please contact our customer support team, and we'll do our best to resolve this issue promptly. Thank you for bringing this to our attention.`,
            quality: `Thank you for your review! We take great pride in the quality of our products and are committed to maintaining the highest standards. All our products undergo rigorous quality checks before reaching our customers. We're glad to hear about your experience and appreciate your trust in us!`
        };

        function useTemplate(type) {
            const textarea = document.getElementById('vendor_response');
            if (textarea && templates[type]) {
                textarea.value = templates[type];
                textarea.focus();
                document.getElementById('charCount').textContent = textarea.value.length;
                // Scroll to textarea
                textarea.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }
    </script>
@endpush
