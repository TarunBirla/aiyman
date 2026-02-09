@extends('admin.layouts.app')

@section('title', $product->name)
@section('page-title', 'Product Details')

@section('content')

    {{-- Breadcrumb & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-emerald-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Products
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.products.edit', $product) }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
            <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="px-4 py-2 {{ $product->status === 'active' ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }} text-white rounded-lg transition text-sm">
                    <i class="fas {{ $product->status === 'active' ? 'fa-eye-slash' : 'fa-check-circle' }} mr-2"></i>
                    {{ $product->status === 'active' ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete this product?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                    <i class="fas fa-trash mr-2"></i> Delete
                </button>
            </form>
        </div>
    </div>

    {{-- Alert Banners --}}
    @if ($product->isExpired())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                <div>
                    <p class="font-bold">Product Expired</p>
                    <p class="text-sm">This product expired on {{ $product->expiry_date->format('F d, Y') }}. Consider
                        removing it from active listings.</p>
                </div>
            </div>
        </div>
    @elseif($product->isExpiringSoon())
        <div class="bg-orange-100 border-l-4 border-orange-500 text-orange-700 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-clock text-2xl mr-3"></i>
                <div>
                    <p class="font-bold">Expiring Soon</p>
                    <p class="text-sm">This product will expire on {{ $product->expiry_date->format('F d, Y') }}
                        ({{ $product->expiry_date->diffForHumans() }}).</p>
                </div>
            </div>
        </div>
    @endif

    @if ($product->isOutOfStock())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-box-open text-2xl mr-3"></i>
                <div>
                    <p class="font-bold">Out of Stock</p>
                    <p class="text-sm">This product has no available inventory.</p>
                </div>
            </div>
        </div>
    @elseif($product->isLowStock())
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-2xl mr-3"></i>
                <div>
                    <p class="font-bold">Low Stock Warning</p>
                    <p class="text-sm">Only {{ $product->quantity }} units remaining (threshold:
                        {{ $product->low_stock_threshold }}).</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Images Gallery --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Product Images</h3>

                @if ($product->images->count() > 0)
                    <div class="grid grid-cols-4 gap-4">
                        @foreach ($product->images as $image)
                            <div class="relative group">
                                <img src="{{ $image->url }}" alt="{{ $product->name }}"
                                    class="w-full h-32 object-cover rounded-lg cursor-pointer hover:opacity-90 transition
                                           {{ $image->is_thumbnail ? 'ring-2 ring-emerald-500' : '' }}"
                                    onclick="openImageModal('{{ $image->url }}')">
                                @if ($image->is_thumbnail)
                                    <span
                                        class="absolute top-2 left-2 bg-emerald-500 text-white text-xs px-2 py-0.5 rounded">
                                        Thumbnail
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-image text-gray-300 text-4xl mb-2"></i>
                        <p class="text-gray-500">No images uploaded</p>
                    </div>
                @endif
            </div>

            {{-- Basic Information --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h3>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Product Name</p>
                        <p class="font-medium text-gray-900">{{ $product->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">SKU</p>
                        <p class="font-mono text-gray-900">{{ $product->sku }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Category</p>
                        <p class="text-gray-900">
                            @if ($product->category)
                                <a href="{{ route('admin.categories.edit', $product->category) }}"
                                    class="text-emerald-600 hover:underline">
                                    {{ $product->category->full_path }}
                                </a>
                            @else
                                <span class="text-gray-400">Uncategorized</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Vendor</p>
                        <p class="text-gray-900">
                            <a href="{{ route('admin.vendors.show', $product->vendor) }}"
                                class="text-emerald-600 hover:underline">
                                {{ $product->vendor->business_name }}
                            </a>
                        </p>
                    </div>
                    @if ($product->short_description)
                        <div class="col-span-2">
                            <p class="text-sm text-gray-500">Short Description</p>
                            <p class="text-gray-900">{{ $product->short_description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Medicine Details --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Medicine Details</h3>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Dosage</p>
                        <p class="font-medium text-gray-900">{{ $product->dosage ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Form</p>
                        <p class="text-gray-900">
                            {{ $product->dosage_form ? \App\Models\Product::DOSAGE_FORMS[$product->dosage_form] : '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Manufacturer</p>
                        <p class="text-gray-900">{{ $product->manufacturer ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Brand</p>
                        <p class="text-gray-900">{{ $product->brand ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Prescription Required</p>
                        <p class="text-gray-900">
                            @if ($product->requires_prescription)
                                <span class="inline-flex items-center text-red-600">
                                    <i class="fas fa-prescription mr-1"></i> Yes
                                </span>
                            @else
                                <span class="text-green-600">No (OTC)</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Expiry Date</p>
                        <p class="text-gray-900">
                            @if ($product->expiry_date)
                                <span
                                    class="{{ $product->isExpired() ? 'text-red-600' : ($product->isExpiringSoon() ? 'text-orange-600' : '') }}">
                                    {{ $product->expiry_date->format('F d, Y') }}
                                </span>
                            @else
                                -
                            @endif
                        </p>
                    </div>
                </div>

                @if ($product->ingredients)
                    <div class="mt-6 pt-6 border-t">
                        <p class="text-sm text-gray-500 mb-2">Ingredients</p>
                        <p class="text-gray-900">{{ $product->ingredients }}</p>
                    </div>
                @endif

                @if ($product->warnings)
                    <div class="mt-4 p-4 bg-red-50 rounded-lg">
                        <p class="text-sm font-medium text-red-800 mb-1"><i class="fas fa-exclamation-triangle mr-1"></i>
                            Warnings</p>
                        <p class="text-sm text-red-700">{{ $product->warnings }}</p>
                    </div>
                @endif

                @if ($product->storage_instructions)
                    <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                        <p class="text-sm font-medium text-blue-800 mb-1"><i class="fas fa-thermometer-half mr-1"></i>
                            Storage Instructions</p>
                        <p class="text-sm text-blue-700">{{ $product->storage_instructions }}</p>
                    </div>
                @endif
            </div>

            {{-- Product Descriptions --}}
            @if ($product->descriptions->count() > 0)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Product Descriptions</h3>

                    {{-- Tabs --}}
                    <div class="border-b border-gray-200 mb-4">
                        <nav class="flex space-x-4" id="descriptionTabs">
                            @foreach ($product->descriptions as $index => $description)
                                <button type="button" onclick="showDescriptionTab({{ $index }})"
                                    class="description-tab px-4 py-2 text-sm font-medium border-b-2 transition
                                           {{ $index === 0 ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
                                    data-index="{{ $index }}">
                                    {{ $description->title }}
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    {{-- Tab Content --}}
                    <div id="descriptionContent">
                        @foreach ($product->descriptions as $index => $description)
                            <div class="description-content prose max-w-none {{ $index === 0 ? '' : 'hidden' }}"
                                data-index="{{ $index }}">
                                {!! $description->content !!}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Right Column --}}
        <div class="space-y-6">

            {{-- Status Card --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Status</h3>
                    @php
                        $statusColors = [
                            'active' => 'bg-green-100 text-green-800',
                            'inactive' => 'bg-gray-100 text-gray-800',
                            'draft' => 'bg-blue-100 text-blue-800',
                            'pending' => 'bg-yellow-100 text-yellow-800',
                        ];
                    @endphp
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$product->status] }}">
                        {{ \App\Models\Product::STATUSES[$product->status] }}
                    </span>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Featured</span>
                        <span>
                            @if ($product->is_featured)
                                <i class="fas fa-star text-yellow-500"></i> Yes
                            @else
                                <span class="text-gray-400">No</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Created</span>
                        <span class="text-gray-900">{{ $product->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Last Updated</span>
                        <span class="text-gray-900">{{ $product->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>

            {{-- Pricing Card --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pricing</h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Regular Price</p>
                        <p class="text-2xl font-bold text-gray-900">UZS {{ number_format($product->price, 2) }}</p>
                    </div>

                    @if ($product->sale_price)
                        <div class="p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-700 mb-1">Sale Price</p>
                            <p class="text-2xl font-bold text-green-600">UZS {{ number_format($product->sale_price, 2) }}
                            </p>

                            @if ($product->isOnSale())
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-200 text-green-800 mt-2">
                                    {{ $product->discount_percentage }}% OFF - Active Now
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-200 text-gray-800 mt-2">
                                    Sale Inactive
                                </span>
                            @endif

                            @if ($product->sale_starts_at || $product->sale_ends_at)
                                <div class="mt-3 text-xs text-green-700">
                                    @if ($product->sale_starts_at)
                                        <p>Starts: {{ $product->sale_starts_at->format('M d, Y H:i') }}</p>
                                    @endif
                                    @if ($product->sale_ends_at)
                                        <p>Ends: {{ $product->sale_ends_at->format('M d, Y H:i') }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Inventory Card --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Inventory</h3>

                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Quantity</span>
                        <span
                            class="text-2xl font-bold {{ $product->isOutOfStock() ? 'text-red-600' : ($product->isLowStock() ? 'text-yellow-600' : 'text-gray-900') }}">
                            {{ $product->quantity }}
                        </span>
                    </div>

                    {{-- Stock Status Visual --}}
                    <div>
                        @php
                            $stockPercentage =
                                $product->low_stock_threshold > 0
                                    ? min(100, ($product->quantity / ($product->low_stock_threshold * 3)) * 100)
                                    : 100;
                            $stockColor = $product->isOutOfStock()
                                ? 'bg-red-500'
                                : ($product->isLowStock()
                                    ? 'bg-yellow-500'
                                    : 'bg-green-500');
                        @endphp
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="{{ $stockColor }} h-2 rounded-full transition-all"
                                style="width: {{ $stockPercentage }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Low stock threshold: {{ $product->low_stock_threshold }}</p>
                    </div>

                    <div class="pt-4 border-t">
                        <p class="text-sm text-gray-500 mb-1">Stock Status</p>
                        @if ($product->isOutOfStock())
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i> Out of Stock
                            </span>
                        @elseif($product->isLowStock())
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Low Stock
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i> In Stock
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>

                <div class="space-y-2">
                    <a href="{{ route('admin.products.edit', $product) }}"
                        class="w-full flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                        <i class="fas fa-edit mr-2"></i> Edit Product
                    </a>
                    <button type="button" onclick="duplicateProduct()"
                        class="w-full flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                        <i class="fas fa-copy mr-2"></i> Duplicate Product
                    </button>
                    <a href="{{ route('admin.vendors.show', $product->vendor) }}"
                        class="w-full flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                        <i class="fas fa-store mr-2"></i> View Vendor
                    </a>
                </div>
            </div>

            {{-- Activity / Meta --}}
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-500 mb-2">Product Slug</p>
                <code
                    class="text-xs text-gray-700 bg-white px-2 py-1 rounded block overflow-x-auto">{{ $product->slug }}</code>
            </div>
        </div>
    </div>

    {{-- Image Modal --}}
    <div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-75"
        onclick="closeImageModal()">
        <div class="max-w-4xl max-h-[90vh] p-4">
            <img id="modalImage" src="" alt="Product Image"
                class="max-w-full max-h-[85vh] object-contain rounded-lg">
        </div>
        <button class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300">
            <i class="fas fa-times"></i>
        </button>
    </div>

@endsection

@push('scripts')
    <script>
        // Description Tabs
        function showDescriptionTab(index) {
            // Update tab buttons
            document.querySelectorAll('.description-tab').forEach(tab => {
                if (parseInt(tab.dataset.index) === index) {
                    tab.classList.add('border-emerald-500', 'text-emerald-600');
                    tab.classList.remove('border-transparent', 'text-gray-500');
                } else {
                    tab.classList.remove('border-emerald-500', 'text-emerald-600');
                    tab.classList.add('border-transparent', 'text-gray-500');
                }
            });

            // Update content
            document.querySelectorAll('.description-content').forEach(content => {
                if (parseInt(content.dataset.index) === index) {
                    content.classList.remove('hidden');
                } else {
                    content.classList.add('hidden');
                }
            });
        }

        // Image Modal
        function openImageModal(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').classList.remove('hidden');
            document.getElementById('imageModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.getElementById('imageModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });

        // Duplicate Product (redirect to create with data)
        function duplicateProduct() {
            if (confirm('Create a duplicate of this product?')) {
                // In a real app, you'd either:
                // 1. Redirect to create page with query params
                // 2. Make an AJAX call to duplicate the product
                window.location.href = '{{ route('admin.products.create') }}?duplicate={{ $product->id }}';
            }
        }
    </script>
@endpush
