@extends('admin.layouts.app')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')

    <div class="max-w-6xl">

        {{-- Breadcrumb --}}
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('admin.products.index') }}" class="text-emerald-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Products
            </a>
            <a href="{{ route('admin.products.show', $product) }}" class="text-gray-600 hover:text-gray-800">
                <i class="fas fa-eye mr-1"></i> View Product
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left Column (2/3) --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Main Product Form --}}
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="productForm">
                    @csrf
                    @method('PUT')

                    {{-- Basic Information --}}
                    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                           @error('name') border-red-500 @enderror"
                                    placeholder="e.g., Paracetamol 500mg Tablets">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
                                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50"
                                        readonly>
                                    <p class="text-xs text-gray-500 mt-1">SKU cannot be changed</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                    <select name="category_id"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                            @foreach($category->children as $child)
                                                <option value="{{ $child->id }}" {{ old('category_id', $product->category_id) == $child->id ? 'selected' : '' }}>
                                                    &nbsp;&nbsp;└ {{ $child->name }}
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                                <textarea name="short_description" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Brief summary (shown in product listings)">{{ old('short_description', $product->short_description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Medicine Details --}}
                    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Medicine Details</h3>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dosage</label>
                                <input type="text" name="dosage" value="{{ old('dosage', $product->dosage) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="e.g., 500mg, 10ml">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dosage Form</label>
                                <select name="dosage_form"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    <option value="">Select Form</option>
                                    @foreach(\App\Models\Product::DOSAGE_FORMS as $key => $label)
                                        <option value="{{ $key }}" {{ old('dosage_form', $product->dosage_form) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Manufacturer</label>
                                <input type="text" name="manufacturer" value="{{ old('manufacturer', $product->manufacturer) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                                <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Ingredients</label>
                                <textarea name="ingredients" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Active ingredients and their quantities">{{ old('ingredients', $product->ingredients) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Warnings</label>
                                <textarea name="warnings" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Side effects, contraindications...">{{ old('warnings', $product->warnings) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Storage Instructions</label>
                                <textarea name="storage_instructions" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Store in cool, dry place...">{{ old('storage_instructions', $product->storage_instructions) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Dynamic Descriptions --}}
                    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Product Descriptions</h3>
                            <button type="button" onclick="addDescriptionSection()"
                                class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm hover:bg-emerald-200 transition">
                                <i class="fas fa-plus mr-1"></i> Add Section
                            </button>
                        </div>

                        <div id="descriptionsContainer" class="space-y-4">
                            @forelse($product->descriptions as $index => $description)
                                <div class="description-section border rounded-lg p-4" data-index="{{ $index }}">
                                    <input type="hidden" name="descriptions[{{ $index }}][id]" value="{{ $description->id }}">
                                    <div class="flex items-center justify-between mb-3">
                                        <input type="text" name="descriptions[{{ $index }}][title]" value="{{ old("descriptions.{$index}.title", $description->title) }}"
                                            class="flex-1 px-3 py-1 border border-gray-300 rounded-lg text-sm font-medium focus:ring-2 focus:ring-emerald-500"
                                            placeholder="Section Title">
                                        <button type="button" onclick="removeDescriptionSection(this)" class="ml-2 text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <textarea name="descriptions[{{ $index }}][content]" rows="6"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 richtext"
                                        placeholder="Enter content...">{{ old("descriptions.{$index}.content", $description->content) }}</textarea>
                                </div>
                            @empty
                                <div class="description-section border rounded-lg p-4" data-index="0">
                                    <div class="flex items-center justify-between mb-3">
                                        <input type="text" name="descriptions[0][title]" value="Description"
                                            class="flex-1 px-3 py-1 border border-gray-300 rounded-lg text-sm font-medium focus:ring-2 focus:ring-emerald-500"
                                            placeholder="Section Title">
                                        <button type="button" onclick="removeDescriptionSection(this)" class="ml-2 text-red-500 hover:text-red-700 hidden">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <textarea name="descriptions[0][content]" rows="6"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 richtext"
                                        placeholder="Enter detailed description..."></textarea>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Hidden submit trigger for sidebar button --}}
                    <button type="submit" id="hiddenSubmit" class="hidden"></button>
                </form>
                {{-- END Main Product Form --}}

                {{-- Product Images - SEPARATE FROM MAIN FORM --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Product Images</h3>

                    @if($product->images->count() > 0)
                        <div class="mb-6">
                            <p class="text-sm text-gray-600 mb-3">Current Images (drag to reorder)</p>
                            <div id="existingImages" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                @foreach($product->images as $image)
                                    <div class="relative group" data-id="{{ $image->id }}">
                                        <img src="{{ $image->url }}" alt="{{ $product->name }}"
                                            class="w-full h-28 object-cover rounded-lg cursor-move {{ $image->is_thumbnail ? 'ring-2 ring-emerald-500' : '' }}">
                                        
                                        {{-- Overlay Actions - Using AJAX instead of forms --}}
                                        <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition rounded-lg flex items-center justify-center gap-2">
                                            @if(!$image->is_thumbnail)
                                                <button type="button" 
                                                    onclick="setThumbnail({{ $image->id }})"
                                                    class="p-2 bg-white rounded-lg text-emerald-600 hover:bg-emerald-50 transition" 
                                                    title="Set as thumbnail">
                                                    <i class="fas fa-star"></i>
                                                </button>
                                            @endif
                                            <button type="button" 
                                                onclick="deleteImage({{ $image->id }})"
                                                class="p-2 bg-white rounded-lg text-red-600 hover:bg-red-50 transition" 
                                                title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        {{-- Thumbnail Badge --}}
                                        @if($image->is_thumbnail)
                                            <span class="absolute top-2 left-2 bg-emerald-500 text-white text-xs px-2 py-0.5 rounded">
                                                Thumbnail
                                            </span>
                                        @endif

                                        {{-- Drag Handle --}}
                                        <div class="absolute top-2 right-2 p-1 bg-white rounded opacity-0 group-hover:opacity-100 transition cursor-move">
                                            <i class="fas fa-grip-vertical text-gray-400"></i>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Upload New Images - SEPARATE FORM --}}
                    <div>
                        <p class="text-sm text-gray-600 mb-3">Add More Images</p>
                        <form action="{{ route('admin.products.images.upload', $product) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                            @csrf
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6" id="dropZone">
                                <div class="text-center">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600 text-sm mb-2">Drag and drop images here or</p>
                                    <label class="inline-block px-4 py-2 bg-emerald-600 text-white rounded-lg cursor-pointer hover:bg-emerald-700 transition text-sm">
                                        <i class="fas fa-folder-open mr-2"></i> Browse Files
                                        <input type="file" name="images[]" multiple accept="image/*" class="hidden" id="newImageInput">
                                    </label>
                                </div>
                            </div>
                            <div id="newImagePreview" class="grid grid-cols-4 gap-4 mt-4 hidden"></div>
                            <div id="uploadActions" class="mt-4 hidden">
                                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition text-sm">
                                    <i class="fas fa-upload mr-2"></i> Upload Images
                                </button>
                                <button type="button" onclick="clearNewImages()" class="px-4 py-2 text-gray-600 hover:text-gray-800 text-sm">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Right Column (1/3) --}}
            <div class="space-y-6">

                {{-- Product Info Card --}}
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl shadow-sm p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-emerald-100 text-sm">Product ID</span>
                        <span class="font-mono">#{{ $product->id }}</span>
                    </div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-emerald-100 text-sm">Created</span>
                        <span>{{ $product->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-emerald-100 text-sm">Last Updated</span>
                        <span>{{ $product->updated_at->diffForHumans() }}</span>
                    </div>
                </div>

                {{-- Vendor & Status - These inputs need to be in the main form --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Publish</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vendor *</label>
                            <select form="productForm" name="vendor_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="">Select Vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" {{ old('vendor_id', $product->vendor_id) == $vendor->id ? 'selected' : '' }}>
                                        {{ $vendor->business_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select form="productForm" name="status" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @foreach(\App\Models\Product::STATUSES as $key => $label)
                                    <option value="{{ $key }}" {{ $product->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center justify-between py-2 border-t">
                            <span class="text-sm text-gray-700">Featured Product</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" form="productForm" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between py-2 border-t">
                            <span class="text-sm text-gray-700">Requires Prescription</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" form="productForm" name="requires_prescription" value="1" {{ old('requires_prescription', $product->requires_prescription) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Pricing</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Regular Price (UZS) *</label>
                            <input type="number" form="productForm" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sale Price (UZS)</label>
                            <input type="number" form="productForm" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" step="0.01" min="0"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div class="grid grid-cols-1 gap-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Sale Starts</label>
                                <input type="datetime-local" form="productForm" name="sale_starts_at" 
                                    value="{{ old('sale_starts_at', $product->sale_starts_at?->format('Y-m-d\TH:i')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Sale Ends</label>
                                <input type="datetime-local" form="productForm" name="sale_ends_at" 
                                    value="{{ old('sale_ends_at', $product->sale_ends_at?->format('Y-m-d\TH:i')) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                        </div>

                        @if($product->isOnSale())
                            <div class="p-3 bg-green-50 rounded-lg">
                                <p class="text-sm text-green-800">
                                    <i class="fas fa-tag mr-1"></i>
                                    Currently on sale: <strong>{{ $product->discount_percentage }}% off</strong>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Inventory --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Inventory</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                            <input type="number" form="productForm" name="quantity" value="{{ old('quantity', $product->quantity) }}" min="0" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            
                            {{-- Stock Status Indicator --}}
                            @if($product->isOutOfStock())
                                <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i> Out of stock</p>
                            @elseif($product->isLowStock())
                                <p class="text-yellow-600 text-sm mt-1"><i class="fas fa-exclamation-triangle mr-1"></i> Low stock warning</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Low Stock Alert</label>
                            <input type="number" form="productForm" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" min="0"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                            <input type="date" form="productForm" name="expiry_date" value="{{ old('expiry_date', $product->expiry_date?->format('Y-m-d')) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            
                            {{-- Expiry Status Indicator --}}
                            @if($product->isExpired())
                                <p class="text-red-600 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i> This product has expired!</p>
                            @elseif($product->isExpiringSoon())
                                <p class="text-orange-600 text-sm mt-1"><i class="fas fa-clock mr-1"></i> Expiring soon ({{ $product->expiry_date->diffForHumans() }})</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.products.index') }}"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-center">
                        Cancel
                    </a>
                    <button type="button" onclick="document.getElementById('productForm').submit()"
                        class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        <i class="fas fa-save mr-2"></i> Update
                    </button>
                </div>

                {{-- Danger Zone - SEPARATE FORM --}}
                <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-red-800 mb-2">Danger Zone</h3>
                    <p class="text-sm text-red-600 mb-4">Once deleted, this product cannot be recovered.</p>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" id="deleteForm"
                        onsubmit="return confirm('Are you sure you want to permanently delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-trash mr-2"></i> Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    // Initialize TinyMCE
    tinymce.init({
        selector: '.richtext',
        height: 200,
        menubar: false,
        plugins: 'lists link image table code',
        toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link image table | code',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }',
        branding: false,
    });

    // AJAX: Set Thumbnail
    function setThumbnail(imageId) {
        fetch(`{{ url('admin/products/' . $product->id . '/images') }}/${imageId}/thumbnail`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to set thumbnail');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    // AJAX: Delete Image
    function deleteImage(imageId) {
        if (!confirm('Delete this image?')) return;
        
        fetch(`{{ url('admin/products/' . $product->id . '/images') }}/${imageId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to delete image');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }

    // Sortable for existing images
    const existingImagesContainer = document.getElementById('existingImages');
    if (existingImagesContainer) {
        new Sortable(existingImagesContainer, {
            animation: 150,
            ghostClass: 'opacity-50',
            onEnd: function(evt) {
                const imageIds = Array.from(existingImagesContainer.children).map(el => el.dataset.id);
                
                fetch('{{ route("admin.products.images.reorder", $product) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ images: imageIds })
                });
            }
        });
    }

    // New image upload preview
    let newImages = [];
    const newImageInput = document.getElementById('newImageInput');
    const newImagePreview = document.getElementById('newImagePreview');
    const uploadActions = document.getElementById('uploadActions');
    const dropZone = document.getElementById('dropZone');

    newImageInput.addEventListener('change', function(e) {
        handleNewFiles(e.target.files);
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-emerald-500', 'bg-emerald-50');
    });
    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-emerald-500', 'bg-emerald-50');
    });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-emerald-500', 'bg-emerald-50');
        handleNewFiles(e.dataTransfer.files);
    });

    function handleNewFiles(files) {
        for (let file of files) {
            if (file.type.startsWith('image/')) {
                newImages.push(file);
            }
        }
        updateNewImagePreview();
    }

    function updateNewImagePreview() {
        if (newImages.length === 0) {
            newImagePreview.classList.add('hidden');
            uploadActions.classList.add('hidden');
            return;
        }

        newImagePreview.classList.remove('hidden');
        uploadActions.classList.remove('hidden');
        newImagePreview.innerHTML = '';

        newImages.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative group';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-20 object-cover rounded-lg">
                    <button type="button" onclick="removeNewImage(${index})" 
                        class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded opacity-0 group-hover:opacity-100 transition">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                `;
                newImagePreview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });

        // Update file input
        const dataTransfer = new DataTransfer();
        newImages.forEach(file => dataTransfer.items.add(file));
        newImageInput.files = dataTransfer.files;
    }

    function removeNewImage(index) {
        newImages.splice(index, 1);
        updateNewImagePreview();
    }

    function clearNewImages() {
        newImages = [];
        updateNewImagePreview();
    }

    // Dynamic Descriptions
    let descriptionCount = {{ $product->descriptions->count() ?: 1 }};

    function addDescriptionSection() {
        const container = document.getElementById('descriptionsContainer');
        const index = descriptionCount++;
        
        const div = document.createElement('div');
        div.className = 'description-section border rounded-lg p-4';
        div.dataset.index = index;
        div.innerHTML = `
            <div class="flex items-center justify-between mb-3">
                <input type="text" name="descriptions[${index}][title]" 
                    class="flex-1 px-3 py-1 border border-gray-300 rounded-lg text-sm font-medium focus:ring-2 focus:ring-emerald-500"
                    placeholder="Section Title (e.g., Instructions, Side Effects)">
                <button type="button" onclick="removeDescriptionSection(this)" class="ml-2 text-red-500 hover:text-red-700">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <textarea name="descriptions[${index}][content]" rows="6" id="desc_${index}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                placeholder="Enter content..."></textarea>
        `;
        container.appendChild(div);

        // Initialize TinyMCE for new textarea
        tinymce.init({
            selector: `#desc_${index}`,
            height: 200,
            menubar: false,
            plugins: 'lists link image table code',
            toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link image table | code',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }',
            branding: false,
        });
    }

    function removeDescriptionSection(button) {
        const section = button.closest('.description-section');
        const textarea = section.querySelector('textarea');
        const editorId = textarea.id;
        
        if (tinymce.get(editorId)) {
            tinymce.get(editorId).remove();
        }
        section.remove();
    }

    // Sync TinyMCE before submit
    document.getElementById('productForm').addEventListener('submit', function() {
        tinymce.triggerSave();
    });
</script>
@endpush