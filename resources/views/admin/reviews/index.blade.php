@extends('admin.layouts.app')

@section('title', 'Reviews')
@section('page-title', 'Reviews & Ratings')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-emerald-100 rounded-lg">
                    <i class="fas fa-star text-emerald-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Total</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Review::count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Pending</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Review::pending()->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Approved</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Review::approved()->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-times-circle text-red-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Rejected</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Review::rejected()->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-badge-check text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-xs text-gray-500">Verified</p>
                    <p class="text-lg font-bold text-gray-800">{{ \App\Models\Review::verifiedPurchase()->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters & Actions --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" id="filterForm">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                <div class="relative flex-1 max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search reviews..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>

                <div class="flex flex-wrap gap-2">
                    <select name="status" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 text-sm">
                        <option value="">All Status</option>
                        @foreach (\App\Models\Review::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="rating" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 text-sm">
                        <option value="">All Ratings</option>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                                {{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>

                    <select name="vendor" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 text-sm">
                        <option value="">All Vendors</option>
                        @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id }}" {{ request('vendor') == $vendor->id ? 'selected' : '' }}>
                                {{ $vendor->business_name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="verified" onchange="document.getElementById('filterForm').submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 text-sm">
                        <option value="">All Reviews</option>
                        <option value="yes" {{ request('verified') === 'yes' ? 'selected' : '' }}>Verified Purchase
                        </option>
                        <option value="no" {{ request('verified') === 'no' ? 'selected' : '' }}>Not Verified</option>
                    </select>

                    @if (request()->hasAny(['search', 'status', 'rating', 'vendor', 'product', 'verified']))
                        <a href="{{ route('admin.reviews.index') }}" class="px-3 py-2 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times mr-1"></i> Clear
                        </a>
                    @endif
                </div>

                <a href="{{ route('admin.reviews.create') }}"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition whitespace-nowrap">
                    <i class="fas fa-plus mr-2"></i> Add Review
                </a>
            </div>
        </form>
    </div>

    {{-- Bulk Actions --}}
    @if ($reviews->count() > 0)
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6" id="bulkActions" style="display: none;">
            <form method="POST" action="{{ route('admin.reviews.bulk-action') }}" id="bulkForm">
                @csrf
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600"><span id="selectedCount">0</span> selected</span>
                    <button type="submit" name="action" value="approve"
                        class="px-3 py-1.5 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">
                        <i class="fas fa-check mr-1"></i> Approve
                    </button>
                    <button type="submit" name="action" value="reject"
                        class="px-3 py-1.5 bg-yellow-600 text-white text-sm rounded-lg hover:bg-yellow-700">
                        <i class="fas fa-times mr-1"></i> Reject
                    </button>
                    <button type="submit" name="action" value="delete"
                        class="px-3 py-1.5 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700"
                        onclick="return confirm('Are you sure you want to delete selected reviews?')">
                        <i class="fas fa-trash mr-1"></i> Delete
                    </button>
                </div>
                <div id="selectedIds"></div>
            </form>
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left">
                            <input type="checkbox" id="selectAll"
                                class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reviewer
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Content
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4">
                                <input type="checkbox"
                                    class="review-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                    value="{{ $review->id }}">
                            </td>
                            <td class="px-4 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $review->reviewer_name }}</p>
                                    @if ($review->is_verified_purchase)
                                        <span class="inline-flex items-center text-xs text-green-600">
                                            <i class="fas fa-badge-check mr-1"></i> Verified
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    @if ($review->product->thumbnail_url)
                                        <img src="{{ $review->product->thumbnail_url }}" alt=""
                                            class="w-10 h-10 rounded-lg object-cover">
                                    @else
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-pills text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ Str::limit($review->product->name, 25) }}</p>
                                        <p class="text-xs text-gray-500">{{ $review->product->vendor->business_name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fas fa-star text-sm {{ $i <= $review->product_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                    <span
                                        class="ml-2 text-sm font-medium text-gray-700">{{ $review->product_rating }}</span>
                                </div>
                                @if ($review->photos->count() > 0)
                                    <span class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-image mr-1"></i> {{ $review->photos->count() }} photo(s)
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 max-w-xs">
                                @if ($review->comment)
                                    <p class="text-sm text-gray-600 truncate">{{ Str::limit($review->comment, 50) }}</p>
                                @else
                                    <span class="text-sm text-gray-400 italic">No comment</span>
                                @endif
                                @if ($review->advantages || $review->disadvantages)
                                    <div class="flex gap-2 mt-1">
                                        @if ($review->advantages)
                                            <span class="text-xs text-green-600"><i class="fas fa-plus-circle"></i></span>
                                        @endif
                                        @if ($review->disadvantages)
                                            <span class="text-xs text-red-600"><i class="fas fa-minus-circle"></i></span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                {!! $review->status_badge !!}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $review->created_at->format('M d, Y') }}
                                <br>
                                <span class="text-xs">{{ $review->created_at->format('H:i') }}</span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end space-x-1">
                                    @if ($review->isPending())
                                        <form action="{{ route('admin.reviews.approve', $review) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition"
                                                title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <button type="button" onclick="openRejectModal({{ $review->id }})"
                                            class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition"
                                            title="Reject">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                    <a href="{{ route('admin.reviews.show', $review) }}"
                                        class="p-2 text-gray-400 hover:text-emerald-600 transition" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.reviews.edit', $review) }}"
                                        class="p-2 text-gray-400 hover:text-blue-600 transition" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Are you sure you want to delete this review?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition"
                                            title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-star text-gray-300 text-5xl mb-4"></i>
                                    <p class="text-gray-500 text-lg">No reviews found</p>
                                    <p class="text-gray-400 text-sm">Reviews will appear here when customers submit them
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reviews->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

    {{-- Reject Modal --}}
    <div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Reject Review</h3>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reason (optional)</label>
                        <textarea name="rejection_reason" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                            placeholder="Enter reason for rejection..."></textarea>
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            Reject Review
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Bulk selection
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.review-checkbox');
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');
        const selectedIds = document.getElementById('selectedIds');

        selectAll?.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateBulkActions();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkActions);
        });

        function updateBulkActions() {
            const selected = document.querySelectorAll('.review-checkbox:checked');
            const count = selected.length;

            selectedCount.textContent = count;
            bulkActions.style.display = count > 0 ? 'block' : 'none';

            // Update hidden inputs
            selectedIds.innerHTML = '';
            selected.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'review_ids[]';
                input.value = cb.value;
                selectedIds.appendChild(input);
            });
        }

        // Reject modal
        function openRejectModal(reviewId) {
            document.getElementById('rejectForm').action = `/admin/reviews/${reviewId}/reject`;
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }

        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) closeRejectModal();
        });
    </script>
@endpush
